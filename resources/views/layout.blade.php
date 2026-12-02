<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle ?? 'Блог' }}</title>
    <link rel="stylesheet" href="{{ asset('blog.css') }}">
</head>
<body>
    <a class="skip" href="#main">К содержанию</a>
    <header class="site-header">
        <div class="shell header-inner">
            <a class="brand" href="{{ route('posts.index') }}">Блог<span aria-hidden="true">.</span></a>
            <nav class="site-nav" aria-label="Основная навигация">
                @can('manage-blog')
                    <a href="{{ route('admin.posts.index') }}" @if(request()->routeIs('admin.*')) aria-current="true" @endif>Управление</a>
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button class="text-button" type="submit">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Войти</a>
                @endcan
            </nav>
        </div>
    </header>

    <main class="shell main" id="main">
        @if (session('status'))
            <div class="notice" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="notice notice-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
