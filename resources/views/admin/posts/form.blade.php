@php
    $heading = $post->exists ? 'Редактировать запись' : 'Новая запись';
@endphp

@extends('layout', ['pageTitle' => $heading . ' — Блог'])

@section('content')
    @include('admin.nav')
    <div class="page-heading">
        <h1>{{ $heading }}</h1>
        @if ($post->exists)
            <span class="badge badge-{{ $post->status->value }}">{{ $post->status->label() }}</span>
        @endif
    </div>

    <div class="editor {{ $post->exists ? 'editor-split' : '' }}">
        <form class="panel fields" method="post" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
            @csrf
            @if ($post->exists)
                @method('put')
            @endif
            <label for="title">Заголовок
                <input id="title" name="title" value="{{ old('title', $post->title) }}" maxlength="160" required>
            </label>
            <label for="body">Текст записи
                <textarea id="body" name="body" rows="13" maxlength="30000" required>{{ old('body', $post->body) }}</textarea>
            </label>
            <div><button class="button" type="submit">{{ $post->exists ? 'Сохранить изменения' : 'Создать черновик' }}</button></div>
        </form>
        @if ($post->exists)
            <aside class="panel fields publication" aria-label="Управление публикацией">
                <h2>Публикация</h2>
                @if ($post->status === \App\Enums\PostStatus::Published)
                    <a href="{{ route('posts.show', $post) }}">Открыть в блоге ↗</a>
                    <form method="post" action="{{ route('admin.posts.unpublish', $post) }}">
                        @csrf
                        <button class="button secondary" type="submit">Снять с публикации</button>
                    </form>
                @else
                    <form method="post" action="{{ route('admin.posts.publish', $post) }}">
                        @csrf
                        <button class="button" type="submit">Опубликовать сейчас</button>
                    </form>
                    <form class="fields compact" method="post" action="{{ route('admin.posts.schedule', $post) }}">
                        @csrf
                        <label for="scheduled_at">Дата и время
                            <input id="scheduled_at" type="datetime-local" name="scheduled_at" aria-describedby="timezone" value="{{ old('scheduled_at', $post->scheduled_at?->format('Y-m-d\TH:i')) }}" required>
                        </label>
                        <p class="hint" id="timezone">Часовой пояс {{ config('app.timezone') }}</p>
                        <div><button class="button secondary" type="submit">{{ $post->scheduled_at ? 'Изменить время' : 'Запланировать' }}</button></div>
                    </form>
                    @if ($post->status === \App\Enums\PostStatus::Scheduled)
                        <form method="post" action="{{ route('admin.posts.schedule.cancel', $post) }}">
                            @csrf
                            @method('delete')
                            <button class="text-button" type="submit">Отменить расписание</button>
                        </form>
                    @endif
                @endif
                <details class="delete">
                    <summary>Удалить запись</summary>
                    <p class="hint">Запись и её комментарии будут удалены.</p>
                    <form method="post" action="{{ route('admin.posts.destroy', $post) }}">
                        @csrf
                        @method('delete')
                        <button class="button danger" type="submit">Удалить окончательно</button>
                    </form>
                </details>
            </aside>
        @endif
    </div>
@endsection
