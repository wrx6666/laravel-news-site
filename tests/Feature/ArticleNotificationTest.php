<?php

namespace Tests\Feature;

use App\Mail\ArticlePublished;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\PendingMail;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use Mockery;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class ArticleNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_article_sends_one_notification_to_the_moderator(): void
    {
        Mail::fake();
        config(['mail.moderator_address' => 'moderation@example.com']);
        $this->signInAsModerator();

        $this->postJson(route('articles.store'), ['title' => ''])->assertUnprocessable();
        Mail::assertNothingSent();

        $articleData = $this->articleData();
        $response = $this->post(route('articles.store'), $articleData);
        $article = Article::query()->sole();
        $response->assertRedirect(route('articles.show', $article));

        Mail::assertSent(ArticlePublished::class, fn (ArticlePublished $mail) =>
            $mail->hasTo('moderation@example.com') && $mail->article->is($article)
        );

        $mail = new ArticlePublished($article);
        $mail->assertSeeInHtml('Тестовая статья &lt;пример&gt;', escape: false);
        $mail->assertSeeInHtml(route('articles.show', $article));

        $articleData['title'] = 'Обновлённая статья';
        $this->put(route('articles.update', $article), $articleData)
            ->assertRedirect(route('articles.show', $article));
        Mail::assertSentCount(1);
    }

    public function test_a_transport_failure_preserves_the_article_and_reports_the_error(): void
    {
        Exceptions::fake();
        config(['mail.moderator_address' => null, 'site.moderator.email' => 'moderator@example.com']);
        $this->signInAsModerator();

        $pending = Mockery::mock(PendingMail::class);
        $pending->shouldReceive('send')->once()->with(Mockery::type(ArticlePublished::class))
            ->andThrow(new TransportException('Test SMTP outage'));
        Mail::shouldReceive('to')->once()->with('moderator@example.com')->andReturn($pending);

        $response = $this->post(route('articles.store'), $this->articleData());

        $response->assertRedirect(route('articles.show', Article::query()->sole()))
            ->assertSessionHas('status', 'Статья создана. Не удалось отправить письмо модератору.');
        Exceptions::assertReported(TransportException::class);
    }

    private function signInAsModerator(): void
    {
        $role = Role::query()->create(['code' => Role::MODERATOR, 'name' => 'Модератор']);
        $this->actingAs($role->users()->save(User::factory()->make()), 'web');
    }

    private function articleData(): array
    {
        return [
            'title' => 'Тестовая статья <пример>',
            'body' => 'Содержимое контрольной статьи.',
            'published_at' => '2026-12-03T19:00',
        ];
    }
}
