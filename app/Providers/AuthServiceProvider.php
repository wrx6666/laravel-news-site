<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use App\Policies\ArticlePolicy;
use App\Policies\CommentPolicy;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(Article::class, ArticlePolicy::class);
        Gate::policy(Comment::class, CommentPolicy::class);

        Gate::before(function (User $user, string $ability, array $arguments): ?bool {
            $subject = $arguments[0] ?? null;
            $isArticleOrComment = $subject instanceof Article || $subject instanceof Comment
                || in_array($subject, [Article::class, Comment::class], true);

            return $isArticleOrComment && $user->role?->code === Role::MODERATOR ? true : null;
        });

        Gate::define('comment-on-article', function (User $user): Response {
            return $user->role?->code === Role::READER
                ? Response::allow()
                : Response::deny('Для добавления комментария нужна роль читателя или модератора.');
        });
    }
}
