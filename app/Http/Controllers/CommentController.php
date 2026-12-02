<?php

namespace App\Http\Controllers;

use App\Enums\PostStatus;
use App\Events\CommentSubmitted;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->status === PostStatus::Published, 404);

        $validated = $request->validate([
            'author' => 'required|string|max:80',
            'body' => 'required|string|max:2000',
        ]);

        DB::transaction(function () use ($post, $validated): void {
            $publishedPost = Post::published()->lockForUpdate()->findOrFail($post->id);
            $comment = $publishedPost->comments()->create($validated);

            event(new CommentSubmitted($comment->id, $publishedPost->id));
        }, attempts: 3);

        return to_route('posts.show', $post)->with('status', 'Комментарий отправлен на модерацию.');
    }
}
