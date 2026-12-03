<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;
use Throwable;

class AuthController extends Controller
{
    private const SESSION_TOKEN = 'sanctum_token_id';

    private const PASSWORD_FORMAT = 'regex:/\A[^\x00]{1,72}\z/';

    public function create(): View
    {
        return view('auth.signin');
    }

    public function registration(Request $request): RedirectResponse
    {
        $this->normalizeEmail($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['bail', 'required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['bail', 'required', 'string', 'min:8', self::PASSWORD_FORMAT],
        ], [
            'required' => 'Заполните поле «:attribute».',
            'string' => 'Введите текст в поле «:attribute».',
            'email' => 'Введите корректный адрес электронной почты.',
            'email.unique' => 'Пользователь с таким адресом уже зарегистрирован.',
            'password.min' => 'Пароль должен содержать не менее :min символов.',
            'password.regex' => 'Введите пароль длиной до 72 байт без нулевых символов.',
            'max' => 'В поле «:attribute» должно быть не более :max символов.',
        ], [
            'name' => 'Имя',
            'email' => 'Электронная почта',
            'password' => 'Пароль',
        ]);

        try {
            Role::query()->where('code', Role::READER)->firstOrFail()->users()->create($validated);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'email' => 'Пользователь с таким адресом уже зарегистрирован.',
            ]);
        }

        return to_route('login')->with('status', 'Аккаунт создан. Войдите, чтобы продолжить.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $this->normalizeEmail($request);

        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', self::PASSWORD_FORMAT],
        ], [
            'email.email' => 'Введите корректный адрес электронной почты.',
            'required' => 'Заполните поле «:attribute».',
            'string' => 'Введите текст в поле «:attribute».',
            'max' => 'В поле «:attribute» должно быть не более :max символов.',
            'password.regex' => 'Введите пароль длиной до 72 байт без нулевых символов.',
        ], [
            'email' => 'Электронная почта',
            'password' => 'Пароль',
        ]);

        $guard = Auth::guard('web');

        if (! $guard->attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Неверный адрес электронной почты или пароль.',
            ]);
        }

        try {
            $token = $guard->user()->createToken('web-session', [], now()->addDay());
        } catch (Throwable $exception) {
            $this->endSession($request);

            throw $exception;
        }

        $request->session()->regenerate();
        $request->session()->put(self::SESSION_TOKEN, $token->accessToken->getKey());

        return to_route('home');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();
        $accessToken = $user->currentAccessToken();
        $tokenId = $accessToken instanceof PersonalAccessToken
            ? $accessToken->getKey()
            : $request->session()->get(self::SESSION_TOKEN);

        if ($tokenId !== null) {
            $user->tokens()->whereKey($tokenId)->delete();
        }

        $this->endSession($request);

        return to_route('home');
    }

    private function normalizeEmail(Request $request): void
    {
        $email = $request->input('email');

        if (is_string($email)) {
            $request->merge(['email' => Str::lower($email)]);
        }
    }

    private function endSession(Request $request): void
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
