<?php

namespace App\Console\Commands;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Services\PostPublication;
use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'blog:publish-scheduled';

    protected $description = 'Опубликовать записи, время публикации которых наступило';

    public function handle(PostPublication $publication): int
    {
        $published = 0;
        $dueBy = now();

        Post::query()
            ->where('status', PostStatus::Scheduled->value)
            ->where('scheduled_at', '<=', $dueBy)
            ->select('id')
            ->eachById(function (Post $post) use ($publication, $dueBy, &$published): void {
                if ($publication->publish($post->id, $dueBy)) {
                    $published++;
                }
            });

        $this->info("Опубликовано записей: {$published}");

        return self::SUCCESS;
    }
}
