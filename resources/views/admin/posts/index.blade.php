@extends('layout', ['pageTitle' => 'Записи — Управление блогом'])

@section('content')
    @include('admin.nav')
    <div class="page-heading">
        <h1>Записи</h1>
        <a class="button" href="{{ route('admin.posts.create') }}">Новая запись</a>
    </div>

    @if ($posts->isEmpty())
        <div class="empty"><h2>Пока нет записей</h2></div>
    @else
        <ul class="post-list">
            @foreach ($posts as $post)
                <li>
                    <div class="list-main">
                        <a href="{{ route('admin.posts.edit', $post) }}">{{ $post->title }}</a>
                        @if ($post->scheduled_at)
                            <time datetime="{{ $post->scheduled_at->toAtomString() }}">{{ $post->scheduled_at->translatedFormat('j F Y, H:i') }}</time>
                        @elseif ($post->published_at)
                            <time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->published_at->translatedFormat('j F Y, H:i') }}</time>
                        @endif
                    </div>
                    <span class="badge badge-{{ $post->status->value }}">{{ $post->status->label() }}</span>
                </li>
            @endforeach
        </ul>
    @endif
    <x-pagination :pages="$posts"/>
@endsection
