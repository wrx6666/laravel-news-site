<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Article $article): RedirectResponse
    {
        $comment = $article->comments()->make($this->validateComment($request));
        $comment->author()->associate($request->user());
        $comment->save();

        return to_route('articles.show', $article)->with('status', 'Комментарий ожидает модерации.');
    }

    public function edit(Article $article, Comment $comment): View
    {
        return view('articles.comments.edit', ['article' => $article, 'comment' => $comment]);
    }

    public function update(Request $request, Article $article, Comment $comment): RedirectResponse
    {
        $comment->update($this->validateComment($request));

        return to_route('articles.show', $article)->with('status', 'Комментарий изменён.');
    }

    public function destroy(Article $article, Comment $comment): RedirectResponse
    {
        $comment->delete();

        return to_route('articles.show', $article)->with('status', 'Комментарий удалён.');
    }

    private function validateComment(Request $request): array
    {
        return $request->validate([
            'body' => ['bail', 'required', 'string', 'max:2000'],
        ], [
            'body.required' => 'Введите текст комментария.',
            'body.string' => 'Введите текст комментария.',
            'body.max' => 'Комментарий должен содержать не более :max символов.',
        ]);
    }
}
