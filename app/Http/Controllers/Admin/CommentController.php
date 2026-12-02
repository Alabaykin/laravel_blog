<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CommentStatus;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(): View
    {
        return view('admin.comments.index', [
            'comments' => Comment::query()->where('status', CommentStatus::Pending->value)
                ->with('post')->oldest('id')->paginate(20),
        ]);
    }

    public function approve(Comment $comment): RedirectResponse
    {
        return $this->moderate($comment, CommentStatus::Approved, 'Комментарий одобрен.');
    }

    public function reject(Comment $comment): RedirectResponse
    {
        return $this->moderate($comment, CommentStatus::Rejected, 'Комментарий отклонён.');
    }

    private function moderate(Comment $comment, CommentStatus $status, string $message): RedirectResponse
    {
        $updated = Comment::query()->whereKey($comment->id)
            ->where('status', CommentStatus::Pending->value)
            ->update(['status' => $status->value]);

        return to_route('admin.comments.index')->with(
            'status',
            $updated ? $message : 'Комментарий уже обработан.',
        );
    }
}
