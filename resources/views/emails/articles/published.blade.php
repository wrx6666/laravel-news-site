<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Новая статья</title>
</head>
<body>
    <h1>Новая статья на сайте «{{ config('app.name') }}»</h1>
    <h2>{{ $article->title }}</h2>
    <p>Дата публикации {{ $article->published_at->format('d.m.Y H:i') }}</p>
    <p>{{ \Illuminate\Support\Str::limit($article->body, 240) }}</p>
    <p><a href="{{ route('articles.show', $article) }}">Открыть статью</a></p>
</body>
</html>
