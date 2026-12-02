@extends('layout', ['pageTitle' => $post->title . ' — Блог'])

@section('content')
    <div class="reading">
        <a class="back" href="{{ route('posts.index') }}">← Все записи</a>
        <article class="article">
            <header>
                <time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->published_at->translatedFormat('j F Y, H:i') }}</time>
                <h1>{{ $post->title }}</h1>
            </header>
            <div class="prose">{{ $post->body }}</div>
        </article>

        <section class="discussion" aria-labelledby="discussion-heading">
            <h2 id="discussion-heading">Комментарии <span class="count">{{ $comments->total() }}</span></h2>
            @forelse ($comments as $comment)
                <article class="comment">
                    <header><strong>{{ $comment->author }}</strong><time datetime="{{ $comment->created_at->toAtomString() }}">{{ $comment->created_at->translatedFormat('j F Y, H:i') }}</time></header>
                    <p class="prose">{{ $comment->body }}</p>
                </article>
            @empty
                <p class="muted">Комментариев пока нет.</p>
            @endforelse
            <x-pagination :pages="$comments"/>

            <form class="panel fields" method="post" action="{{ route('comments.store', $post) }}">
                @csrf
                <div>
                    <h3>Оставить комментарий</h3>
                    <p class="hint">Комментарий появится после одобрения.</p>
                </div>
                <label for="author">Имя
                    <input id="author" name="author" value="{{ old('author') }}" autocomplete="name" maxlength="80" required>
                </label>
                <label for="body">Комментарий
                    <textarea id="body" name="body" rows="4" maxlength="2000" required>{{ old('body') }}</textarea>
                </label>
                <div><button class="button" type="submit">Отправить</button></div>
            </form>
        </section>
    </div>
@endsection
