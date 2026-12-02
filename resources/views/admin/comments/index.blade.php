@extends('layout', ['pageTitle' => 'Модерация — Управление блогом'])

@section('content')
    @include('admin.nav')
    <div class="page-heading">
        <h1>Модерация <span class="count">{{ $comments->total() }}</span></h1>
    </div>

    @forelse ($comments as $comment)
        <article class="panel moderation">
            <header>
                <strong>{{ $comment->author }}</strong>
                <time datetime="{{ $comment->created_at->toAtomString() }}">{{ $comment->created_at->translatedFormat('j F Y, H:i') }}</time>
            </header>
            <a class="moderation-post" href="{{ route('admin.posts.edit', $comment->post) }}">{{ $comment->post->title }}</a>
            <p class="prose">{{ $comment->body }}</p>
            <div class="actions">
                <form method="post" action="{{ route('admin.comments.approve', $comment) }}">
                    @csrf
                    <button class="button" type="submit">Одобрить</button>
                </form>
                <form method="post" action="{{ route('admin.comments.reject', $comment) }}">
                    @csrf
                    <button class="button secondary" type="submit">Отклонить</button>
                </form>
            </div>
        </article>
    @empty
        <div class="empty"><h2>Нет комментариев на проверке</h2></div>
    @endforelse
    <x-pagination :pages="$comments"/>
@endsection
