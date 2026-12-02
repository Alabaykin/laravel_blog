@extends('layout')

@section('content')
    <div class="feed-heading">
        <h1>Последние записи</h1>
    </div>

    @if ($posts->isEmpty())
        <div class="empty">
            <h2>Пока нет публикаций</h2>
            @can('manage-blog')
                <a class="button" href="{{ route('admin.posts.create') }}">Создать запись</a>
            @endcan
        </div>
    @else
        <div class="feed">
            @foreach ($posts as $post)
                <article class="post-card">
                    <time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->published_at->translatedFormat('j F Y') }}</time>
                    <h2><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
                    <p>{{ Str::limit(Str::squish($post->body), 180) }}</p>
                </article>
            @endforeach
        </div>
    @endif

    <x-pagination :pages="$posts"/>
@endsection
