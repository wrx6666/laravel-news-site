<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_always_assigns_reader_permissions(): void
    {
        $existingUser = User::factory()->create();
        $this->seed(RoleSeeder::class);
        $this->assertSame(Role::READER, $existingUser->fresh()->role->code);
        $moderator = Role::query()->where('code', Role::MODERATOR)->firstOrFail();
        $article = Article::factory()->create();

        $this->get(route('articles.show', $article))->assertOk()->assertDontSee('Создать новость');
        $this->postJson(route('articles.comments.store', $article), ['body' => 'Текст'])->assertUnauthorized();

        $this->post(route('signin.registration'), [
            'name' => 'Читатель',
            'email' => 'reader@example.com',
            'password' => 'ReaderPassword123',
            'role_id' => $moderator->getKey(),
        ])->assertRedirect(route('login'));

        $reader = User::query()->where('email', 'reader@example.com')->firstOrFail();
        $this->assertSame(Role::READER, $reader->role->code);

        $this->actingAs($reader, 'web');
        $this->get(route('articles.create'))->assertForbidden()->assertSee('Создавать новости может только модератор.');
        $this->putJson(route('articles.update', $article))->assertForbidden()
            ->assertJsonPath('message', 'Редактировать новости может только модератор.');
        $this->post(route('articles.comments.store', $article), ['body' => 'Комментарий читателя'])
            ->assertRedirect(route('articles.show', $article));

        $comment = $article->comments()->sole();
        $this->assertTrue($comment->author->is($reader));
        $this->deleteJson(route('articles.comments.destroy', [$article, $comment]))->assertForbidden()
            ->assertJsonPath('message', 'Удалять комментарии может только модератор.');
    }

    public function test_comment_gate_explains_the_required_role(): void
    {
        $article = Article::factory()->create();
        $this->actingAs(User::factory()->create(), 'web');

        $this->postJson(route('articles.comments.store', $article), ['body' => 'Текст'])->assertForbidden()
            ->assertJsonPath('message', 'Для добавления комментария нужна роль читателя или модератора.');
    }

    public function test_moderators_can_manage_comments_only_under_their_actual_article(): void
    {
        $this->seed(RoleSeeder::class);
        $moderatorRole = Role::query()->where('code', Role::MODERATOR)->firstOrFail();
        $moderator = $moderatorRole->users()->save(User::factory()->make());
        [$article, $otherArticle] = Article::factory()->count(2)->create();

        $this->actingAs($moderator, 'web');
        $this->get(route('articles.create'))->assertOk()->assertSee('Создать новость');
        $this->post(route('articles.comments.store', $article), ['body' => 'Исходный комментарий'])
            ->assertRedirect(route('articles.show', $article));
        $comment = $article->comments()->sole();

        $this->deleteJson(route('articles.comments.destroy', [$otherArticle, $comment]))->assertNotFound();
        $this->put(route('articles.comments.update', [$article, $comment]), ['body' => 'Изменённый комментарий'])
            ->assertRedirect(route('articles.show', $article));
        $this->patch(route('moderation.comments.approve', $comment))->assertRedirect(route('moderation.comments.index'));
        $this->get(route('articles.show', $article))->assertSee('Изменённый комментарий');
        $this->delete(route('articles.comments.destroy', [$article, $comment]))
            ->assertRedirect(route('articles.show', $article));
        $this->assertModelMissing($comment);
    }
}
