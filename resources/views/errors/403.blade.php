@extends('layouts.app')

@section('title', 'Доступ запрещён')

@section('content')
    <section class="text-page" aria-labelledby="page-heading">
        <h1 id="page-heading">Доступ запрещён</h1>
        @if ($exception->getPrevious() instanceof \Illuminate\Auth\Access\AuthorizationException)
            <p>{{ $exception->getMessage() }}</p>
        @else
            <p>У вас недостаточно прав для этого действия.</p>
        @endif
        <a href="{{ route('articles.index') }}">К списку статей</a>
    </section>
@endsection
