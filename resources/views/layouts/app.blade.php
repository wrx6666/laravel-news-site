<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container header-content">
            <a class="wordmark" href="{{ route('home') }}">{{ config('app.name') }}</a>

            <nav class="site-nav" aria-label="Основное меню">
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Главная</a>
                <a href="{{ route('articles.index') }}" @if(request()->routeIs('articles.index')) aria-current="page" @endif>Статьи</a>
                @can('create', \App\Models\Article::class)
                    <a href="{{ route('articles.create') }}" @if(request()->routeIs('articles.create')) aria-current="page" @endif>Создать новость</a>
                @endcan
                @can('moderate', \App\Models\Comment::class)
                    <a href="{{ route('moderation.comments.index') }}" @if(request()->routeIs('moderation.comments.index')) aria-current="page" @endif>Модерация комментариев</a>
                @endcan
                <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>О нас</a>
                <a href="{{ route('contacts') }}" @if(request()->routeIs('contacts')) aria-current="page" @endif>Контакты</a>
                @auth('web')
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="nav-action" type="submit">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('signin') }}" @if(request()->routeIs('signin')) aria-current="page" @endif>Регистрация</a>
                    <a href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Вход</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container site-main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-content">
            <div><span>ФИО</span> {{ config('site.author') }}</div>
            <div><span>Группа</span> {{ config('site.group') }}</div>
        </div>
    </footer>
</body>
</html>
