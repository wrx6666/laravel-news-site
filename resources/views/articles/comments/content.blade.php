<p class="article-date">
    <strong>{{ $comment->author?->name ?? 'Удалённый пользователь' }}</strong>
    <time datetime="{{ $comment->created_at->toAtomString() }}">{{ $comment->created_at->format('d.m.Y H:i') }}</time>
</p>
<p class="article-text">{{ $comment->body }}</p>
