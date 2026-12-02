<?php

namespace App\Services;

use App\Enums\PostStatus;
use App\Events\PostPublished;
use App\Models\Post;
use Carbon\CarbonInterface;

class PostPublication
{
    public function publish(int $postId, ?CarbonInterface $dueBy = null): bool
    {
        $post = Post::query()->whereKey($postId);

        if ($dueBy === null) {
            $post->where('status', '!=', PostStatus::Published->value);
        } else {
            $post->where('status', PostStatus::Scheduled->value)
                ->where('scheduled_at', '<=', $dueBy);
        }

        $updated = $post->update([
            'status' => PostStatus::Published->value,
            'published_at' => now(),
            'scheduled_at' => null,
        ]);

        if ($updated === 0) {
            return false;
        }

        event(new PostPublished($postId, $dueBy === null ? 'manual' : 'scheduler'));

        return true;
    }

    public function schedule(int $postId, CarbonInterface $scheduledAt): bool
    {
        return Post::query()->whereKey($postId)
            ->where('status', '!=', PostStatus::Published->value)
            ->update([
                'status' => PostStatus::Scheduled->value,
                'scheduled_at' => $scheduledAt,
                'published_at' => null,
            ]) > 0;
    }

    public function unpublish(int $postId): bool
    {
        return Post::query()->whereKey($postId)
            ->where('status', PostStatus::Published->value)
            ->update([
                'status' => PostStatus::Unpublished->value,
                'scheduled_at' => null,
                'published_at' => null,
            ]) > 0;
    }

    public function cancelSchedule(int $postId): bool
    {
        return Post::query()->whereKey($postId)
            ->where('status', PostStatus::Scheduled->value)
            ->update([
                'status' => PostStatus::Draft->value,
                'scheduled_at' => null,
            ]) > 0;
    }
}
