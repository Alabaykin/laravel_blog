<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Events\CommentSubmitted;
use App\Events\PostPublished;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_a_post(): void
    {
        $this->actingAs($this->admin());
        $this->post(route('admin.posts.store'), ['title' => 'Черновик', 'body' => 'Текст'])->assertRedirect();
        $post = Post::firstOrFail();
        $url = route('posts.show', $post);
        $this->get($url)->assertNotFound();

        $this->put(route('admin.posts.update', $post), ['title' => 'Запись', 'body' => 'Новый текст'])
            ->assertRedirect();
        $this->post(route('admin.posts.publish', $post))->assertRedirect();
        $this->get($url)->assertOk()->assertSee('Новый текст');

        $this->post(route('admin.posts.unpublish', $post))->assertRedirect();
        $this->get($url)->assertNotFound();
        $this->delete(route('admin.posts.destroy', $post))->assertRedirect();
        $this->assertModelMissing($post);
    }

    public function test_scheduled_post_is_published_when_due(): void
    {
        Event::fake([PostPublished::class]);
        $this->actingAs($this->admin());
        $post = Post::create(['title' => 'По расписанию', 'body' => 'Текст']);
        $scheduledAt = now()->addMinutes(5)->startOfMinute();

        $this->post(route('admin.posts.schedule', $post), [
            'scheduled_at' => $scheduledAt->format('Y-m-d\TH:i'),
        ])->assertSessionHasNoErrors();

        $this->assertSame(0, Artisan::call('blog:publish-scheduled'));
        $this->assertSame(PostStatus::Scheduled, $post->refresh()->status);

        $this->travelTo($scheduledAt);
        $this->assertSame(0, Artisan::call('blog:publish-scheduled'));
        $this->assertSame(PostStatus::Published, $post->refresh()->status);
        Event::assertDispatchedTimes(PostPublished::class, 1);
    }

    public function test_comments_require_moderation(): void
    {
        Event::fake([CommentSubmitted::class]);
        $post = new Post(['title' => 'Запись', 'body' => 'Текст']);
        $post->status = PostStatus::Published;
        $post->published_at = now();
        $post->save();

        $url = route('posts.show', $post);
        $this->post(route('comments.store', $post), [
            'author' => 'Читатель',
            'body' => 'Комментарий на проверке',
        ])->assertRedirect($url);
        $comment = Comment::firstOrFail();
        $this->get($url)->assertDontSee($comment->body);
        Event::assertDispatched(CommentSubmitted::class);

        $rejected = $post->comments()->create(['author' => 'Читатель', 'body' => 'Отклонённый текст']);
        $this->actingAs($this->admin());
        $this->post(route('admin.comments.approve', $comment))->assertRedirect();
        $this->post(route('admin.comments.reject', $rejected))->assertRedirect();
        $this->get($url)->assertSee($comment->body)->assertDontSee($rejected->body);
    }

    public function test_admin_panel_requires_an_administrator(): void
    {
        $url = route('admin.posts.index');
        $this->get($url)->assertRedirect(route('login'));

        $admin = $this->admin();
        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect($url);
        $this->get($url)->assertOk();

        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }
}
