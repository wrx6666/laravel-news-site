<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CommentModerationController extends Controller
{
    public function index(): View
    {
        $comments = Comment::query()
            ->where('moderation_status', Comment::PENDING)
            ->with(['article', 'author'])
            ->oldest('id')
            ->paginate(15);

        return view('moderation.comments.index', ['comments' => $comments]);
    }

    public function approve(Comment $comment): RedirectResponse
    {
        return $this->moderate($comment, Comment::APPROVED, 'Комментарий одобрен.');
    }

    public function reject(Comment $comment): RedirectResponse
    {
        return $this->moderate($comment, Comment::REJECTED, 'Комментарий отклонён.');
    }

    private function moderate(Comment $comment, string $status, string $message): RedirectResponse
    {
        $updated = Comment::query()->whereKey($comment->getKey())
            ->where('moderation_status', Comment::PENDING)
            ->update(['moderation_status' => $status]);

        return to_route('moderation.comments.index')
            ->with('status', $updated ? $message : 'Комментарий уже рассмотрен.');
    }
}
