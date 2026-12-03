@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
    <section class="article-content" aria-labelledby="page-heading">
        <h1 id="page-heading">Модерация комментариев</h1>

        @if (session('status'))
            <p class="status-message" role="status">{{ session('status') }}</p>
        @endif

        @forelse ($comments as $comment)
            <article class="article-comment">
                <h2><a href="{{ route('articles.show', $comment->article) }}">{{ $comment->article->title }}</a></h2>
                @include('articles.comments.content')

                <div class="comment-actions">
                    <form method="post" action="{{ route('moderation.comments.approve', $comment) }}">
                        @csrf
                        @method('PATCH')
                        <button class="form-submit" type="submit">Одобрить</button>
                    </form>
                    <form method="post" action="{{ route('moderation.comments.reject', $comment) }}">
                        @csrf
                        @method('PATCH')
                        <button class="delete-action" type="submit">Отклонить</button>
                    </form>
                </div>
            </article>
        @empty
            <p>Нет комментариев, ожидающих модерации.</p>
        @endforelse

        {{ $comments->links('articles.pagination', ['label' => 'Страницы очереди модерации']) }}
    </section>
@endsection
