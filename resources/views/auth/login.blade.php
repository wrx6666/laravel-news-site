@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <section class="signin" aria-labelledby="page-heading">
        <h1 id="page-heading">Вход</h1>

        @if (session('status'))
            <p class="status-message" role="status">{{ session('status') }}</p>
        @endif

        @php($oldEmail = old('email'))

        <form class="signin-form" method="post" action="{{ route('login.authenticate') }}">
            @csrf

            <div class="form-field">
                <label for="email">Электронная почта</label>
                <input id="email" name="email" type="email" autocomplete="username" maxlength="255"
                    value="{{ is_string($oldEmail) ? $oldEmail : '' }}" required
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <p class="field-error" id="email-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="password">Пароль</label>
                <input id="password" name="password" type="password" autocomplete="current-password"
                    maxlength="72" required
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password')
                    <p class="field-error" id="password-error">{{ $message }}</p>
                @enderror
            </div>

            <button class="form-submit" type="submit">Войти</button>
        </form>

        <p class="auth-switch">Ещё нет аккаунта? <a href="{{ route('signin') }}">Зарегистрироваться</a></p>
    </section>
@endsection
