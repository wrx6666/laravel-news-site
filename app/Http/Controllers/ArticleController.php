<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Mail\ArticlePublished;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mime\Exception\RfcComplianceException;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::query()
            ->latest('published_at')
            ->orderByDesc('id')
            ->paginate(6);

        return view('articles.index', ['articles' => $articles]);
    }

    public function create(): View
    {
        return view('articles.create', ['article' => new Article(['published_at' => now()])]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $article = Article::create($request->validated());
        $recipient = config('mail.moderator_address') ?: config('site.moderator.email');
        $status = 'Статья создана.';

        try {
            Mail::to($recipient)->send(new ArticlePublished($article));
        } catch (TransportExceptionInterface | RfcComplianceException $exception) {
            report($exception);
            $status = 'Статья создана. Не удалось отправить письмо модератору.';
        }

        return to_route('articles.show', $article)->with('status', $status);
    }

    public function show(Article $article): View
    {
        $comments = $article->comments()
            ->where('moderation_status', Comment::APPROVED)
            ->with('author')
            ->oldest('id')
            ->get();

        return view('articles.show', ['article' => $article, 'comments' => $comments]);
    }

    public function edit(Article $article): View
    {
        return view('articles.edit', ['article' => $article]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $article->update($request->validated());

        return to_route('articles.show', $article)->with('status', 'Изменения сохранены.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return to_route('articles.index')->with('status', 'Статья удалена.');
    }
}
