<section class="article-comments" aria-labelledby="comments-heading">
    <h2 id="comments-heading">Комментарии</h2>

    @forelse ($comments as $comment)
        <div class="article-comment">
            <p class="article-date">
                <strong>{{ $comment->author?->name ?? 'Удалённый пользователь' }}</strong>
                <time datetime="{{ $comment->created_at->toAtomString() }}">{{ $comment->created_at->format('d.m.Y H:i') }}</time>
            </p>
            <p class="article-text">{{ $comment->body }}</p>

            @canany(['update', 'delete'], $comment)
                <div class="comment-actions">
                    @can('update', $comment)
                        <a href="{{ route('articles.comments.edit', [$article, $comment]) }}">Редактировать комментарий</a>
                    @endcan
                    @can('delete', $comment)
                        <form method="post" action="{{ route('articles.comments.destroy', [$article, $comment]) }}"
                            onsubmit="return confirm('Удалить этот комментарий?')">
                            @csrf
                            @method('DELETE')
                            <button class="delete-action" type="submit">Удалить комментарий</button>
                        </form>
                    @endcan
                </div>
            @endcanany
        </div>
    @empty
        <p>Комментариев пока нет.</p>
    @endforelse

    @can('comment-on-article', $article)
        <form class="article-form" method="post" action="{{ route('articles.comments.store', $article) }}">
            @include('articles.comments.fields', ['body' => null])
            <button type="submit" class="form-submit">Добавить комментарий</button>
        </form>
    @else
        @guest('web')
            <p><a href="{{ route('login') }}">Войдите</a>, чтобы оставить комментарий.</p>
        @endguest
    @endcan
</section>
