<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    public function moderate(User $user): Response
    {
        return Response::deny('Проверять комментарии может только модератор.');
    }

    public function update(User $user, Comment $comment): Response
    {
        return Response::deny('Редактировать комментарии может только модератор.');
    }

    public function delete(User $user, Comment $comment): Response
    {
        return Response::deny('Удалять комментарии может только модератор.');
    }
}
