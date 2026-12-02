<?php

namespace App\Listeners;

use App\Events\CommentSubmitted;
use Illuminate\Support\Facades\Log;

class LogCommentSubmission
{
    public function handle(CommentSubmitted $event): void
    {
        Log::info('Комментарий отправлен на модерацию', [
            'comment_id' => $event->commentId,
            'post_id' => $event->postId,
        ]);
    }
}
