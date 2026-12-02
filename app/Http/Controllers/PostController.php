<?php

namespace App\Http\Controllers;

use App\Enums\PostStatus;
use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('posts.index', [
            'posts' => Post::published()->latest('published_at')->latest('id')->paginate(9),
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->status === PostStatus::Published, 404);

        return view('posts.show', [
            'post' => $post,
            'comments' => $post->approvedComments()->latest('id')->paginate(20),
        ]);
    }
}
