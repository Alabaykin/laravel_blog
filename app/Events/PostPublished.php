<?php

namespace App\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

final readonly class PostPublished implements ShouldDispatchAfterCommit
{
    public function __construct(public int $postId, public string $source) {}
}
