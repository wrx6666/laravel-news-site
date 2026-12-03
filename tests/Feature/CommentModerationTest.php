<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_reader_comment_starts_pending_and_only_a_moderator_can_review_it(): void
    {
        $article = Article::factory()->create();
        $this->get(route('moderation.comments.index'))->assertRedirect(route('login'));
        $this->get(route('articles.show', $article))->assertOk()->assertDontSee('Модерация комментариев');

        $this->signInWithRole(Role::READER);
        $this->post(route('articles.comments.store', $article), [
            'body' => 'Комментарий на проверку',
            'moderation_status' => Comment::APPROVED,
        ])->assertRedirect(route('articles.show', $article))
            ->assertSessionHas('status', 'Комментарий ожидает модерации.');

        $pending = $article->comments()->sole();
        $this->get(route('articles.show', $article))->assertOk()->assertDontSee($pending->body);
        $this->get(route('moderation.comments.index'))->assertForbidden();
        $this->patchJson(route('moderation.comments.approve', $pending))
            ->assertForbidden()->assertJsonPath('message', 'Проверять комментарии может только модератор.');
        $this->patchJson(route('moderation.comments.reject', $pending))->assertForbidden();
        $this->assertSame(Comment::PENDING, $pending->fresh()->moderation_status);
    }

    public function test_queue_and_article_follow_the_first_moderation_decision(): void
    {
        $article = Article::factory()->create();
        $toApprove = $article->comments()->create(['body' => 'Будет одобрен']);
        $toReject = $article->comments()->create(['body' => 'Будет отклонён']);
        $this->signInWithRole(Role::MODERATOR);
        $queue = route('moderation.comments.index');

        $this->get($queue)->assertOk()->assertSee($toApprove->body)->assertSee($toReject->body);
        $this->get(route('articles.show', $article))->assertOk()
            ->assertSee('Модерация комментариев')->assertDontSee($toApprove->body)->assertDontSee($toReject->body);

        $this->patch(route('moderation.comments.approve', $toApprove))->assertRedirect($queue);
        $this->patch(route('moderation.comments.reject', $toReject))->assertRedirect($queue);
        $this->patch(route('moderation.comments.approve', $toReject))->assertRedirect($queue)
            ->assertSessionHas('status', 'Комментарий уже рассмотрен.');

        $this->assertSame(Comment::APPROVED, $toApprove->fresh()->moderation_status);
        $this->assertSame(Comment::REJECTED, $toReject->fresh()->moderation_status);
        $this->get($queue)->assertOk()->assertSee('Нет комментариев, ожидающих модерации.')
            ->assertDontSee($toApprove->body)->assertDontSee($toReject->body);
        $this->get(route('articles.show', $article))->assertOk()
            ->assertSee($toApprove->body)->assertDontSee($toReject->body);
    }

    private function signInWithRole(string $code): void
    {
        $role = Role::query()->create(['code' => $code, 'name' => $code]);
        $this->actingAs($role->users()->save(User::factory()->make()), 'web');
    }
}
