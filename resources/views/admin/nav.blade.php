<nav class="admin-nav" aria-label="Управление блогом">
    <a href="{{ route('admin.posts.index') }}" @if(request()->routeIs('admin.posts.*')) aria-current="true" @endif>Записи</a>
    <a href="{{ route('admin.comments.index') }}" @if(request()->routeIs('admin.comments.*')) aria-current="true" @endif>Модерация</a>
</nav>
