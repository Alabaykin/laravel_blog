<?php

namespace App\Listeners;

use App\Events\PostPublished;
use Illuminate\Support\Facades\Log;

class LogPostPublication
{
    public function handle(PostPublished $event): void
    {
        Log::info('Запись опубликована', [
            'post_id' => $event->postId,
            'source' => $event->source,
        ]);
    }
}
