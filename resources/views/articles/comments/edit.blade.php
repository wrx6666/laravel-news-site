@extends('layouts.app')

@section('title', 'Редактирование комментария')

@section('content')
    <section class="article-editor" aria-labelledby="page-heading">
        <a class="back-link" href="{{ route('articles.show', $article) }}#comments-heading">К комментариям</a>
        <h1 id="page-heading">Редактирование комментария</h1>

        <form class="article-form" method="post" action="{{ route('articles.comments.update', [$article, $comment]) }}">
            @method('PUT')
            @include('articles.comments.fields', ['body' => $comment->body])
            <button class="form-submit" type="submit">Сохранить изменения</button>
        </form>
    </section>
@endsection
