<?php

namespace App\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

final readonly class CommentSubmitted implements ShouldDispatchAfterCommit
{
    public function __construct(public int $commentId, public int $postId) {}
}
