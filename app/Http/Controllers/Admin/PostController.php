<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\PostPublication;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('admin.posts.index', [
            'posts' => Post::query()->latest('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post]);
    }

    public function store(Request $request): RedirectResponse
    {
        $post = Post::create($this->validateContent($request));

        return to_route('admin.posts.edit', $post)->with('status', 'Черновик создан.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', ['post' => $post]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $post->update($this->validateContent($request));

        return to_route('admin.posts.edit', $post)->with('status', 'Изменения сохранены.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return to_route('admin.posts.index')->with('status', 'Запись удалена.');
    }

    public function publish(Post $post, PostPublication $publication): RedirectResponse
    {
        $publication->publish($post->id);

        return $this->editWithStatus($post, 'Запись опубликована.');
    }

    public function unpublish(Post $post, PostPublication $publication): RedirectResponse
    {
        $publication->unpublish($post->id);

        return $this->editWithStatus($post, 'Запись скрыта из ленты.');
    }

    public function schedule(Request $request, Post $post, PostPublication $publication): RedirectResponse
    {
        $validated = $request->validate([
            'scheduled_at' => 'required|date_format:Y-m-d\TH:i|after:now',
        ], [
            'scheduled_at.required' => 'Укажите дату и время публикации.',
            'scheduled_at.date_format' => 'Укажите корректные дату и время.',
            'scheduled_at.after' => 'Укажите время в будущем.',
        ]);

        $scheduledAt = CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $validated['scheduled_at']);

        if (! $publication->schedule($post->id, $scheduledAt)) {
            return to_route('admin.posts.edit', $post)
                ->withErrors(['scheduled_at' => 'Снимите запись с публикации, чтобы запланировать её заново.']);
        }

        return $this->editWithStatus($post, 'Публикация запланирована.');
    }

    public function cancelSchedule(Post $post, PostPublication $publication): RedirectResponse
    {
        if (! $publication->cancelSchedule($post->id)) {
            return $this->editWithStatus($post, 'У записи больше нет запланированной публикации.');
        }

        return $this->editWithStatus($post, 'Публикация отменена. Запись сохранена как черновик.');
    }

    private function validateContent(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:160',
            'body' => 'required|string|max:30000',
        ]);
    }

    private function editWithStatus(Post $post, string $message): RedirectResponse
    {
        return to_route('admin.posts.edit', $post)->with('status', $message);
    }
}
