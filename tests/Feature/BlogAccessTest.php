<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BlogAccessTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $reader;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $this->admin = User::factory()->create(['role_id' => Role::where('name', 'admin')->value('id')]);
        $this->reader = User::factory()->create(['role_id' => Role::where('name', 'user')->value('id')]);
    }

    private function blog(string $title, string $status = Blog::STATUS_PUBLISHED): Blog
    {
        return Blog::create(['title' => $title, 'content' => 'Body of ' . $title, 'status' => $status]);
    }

    // ---- role middleware -------------------------------------------------

    public function test_readers_cannot_reach_admin_routes(): void
    {
        Sanctum::actingAs($this->reader);

        $this->getJson('/api/admin/dashboard')->assertForbidden();
        $this->getJson('/api/admin/blogs')->assertForbidden();
        $this->postJson('/api/admin/blogs', ['title' => 'x', 'content' => 'y'])->assertForbidden();
    }

    public function test_admins_cannot_use_reader_only_routes(): void
    {
        Sanctum::actingAs($this->admin);

        $this->getJson('/api/user/unseen-blogs')->assertForbidden();
    }

    // ---- admin blog management ------------------------------------------

    public function test_admin_creates_a_draft_blog_by_default(): void
    {
        Sanctum::actingAs($this->admin);

        $this->postJson('/api/admin/blogs', ['title' => 'Hello', 'content' => 'World'])
            ->assertCreated()
            ->assertJsonPath('data.status', Blog::STATUS_DRAFT);

        $this->assertDatabaseHas('blogs', ['title' => 'Hello', 'status' => 'draft']);
    }

    public function test_blog_creation_is_validated(): void
    {
        Sanctum::actingAs($this->admin);

        $this->postJson('/api/admin/blogs', ['content' => 'no title'])
            ->assertUnprocessable()->assertJsonValidationErrors('title');
        $this->postJson('/api/admin/blogs', ['title' => 'T', 'content' => 'C', 'status' => 'archived'])
            ->assertUnprocessable()->assertJsonValidationErrors('status');
    }

    public function test_admin_can_publish_update_and_soft_delete_a_blog(): void
    {
        Sanctum::actingAs($this->admin);
        $blog = $this->blog('Draft post', Blog::STATUS_DRAFT);

        $this->patchJson("/api/admin/blogs/{$blog->id}/status", ['status' => 'published'])
            ->assertOk()->assertJsonPath('data.status', 'published');

        $this->putJson("/api/admin/blogs/{$blog->id}", ['title' => 'Renamed', 'content' => 'New body'])
            ->assertOk()->assertJsonPath('data.title', 'Renamed');

        $this->deleteJson("/api/admin/blogs/{$blog->id}")->assertOk();
        $this->assertSoftDeleted('blogs', ['id' => $blog->id]);
    }

    public function test_dashboard_reports_blog_and_view_counts(): void
    {
        $published = $this->blog('Live');
        $this->blog('Draft', Blog::STATUS_DRAFT);
        $published->viewers()->attach($this->reader->id, ['viewed_at' => now()]);

        Sanctum::actingAs($this->admin);

        $this->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonPath('data.total_blogs', 2)
            ->assertJsonPath('data.published_blogs', 1)
            ->assertJsonPath('data.draft_blogs', 1)
            ->assertJsonPath('data.total_views', 1);
    }

    // ---- reader feed -----------------------------------------------------

    public function test_reader_feed_splits_unseen_and_seen_published_blogs(): void
    {
        $unseen = $this->blog('Unseen');
        $seen = $this->blog('Seen');
        $this->blog('Hidden draft', Blog::STATUS_DRAFT);

        Sanctum::actingAs($this->reader);

        $this->postJson("/api/blogs/{$seen->id}/view")
            ->assertOk()->assertJsonPath('data.viewed', true);

        $this->getJson('/api/user/unseen-blogs')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $unseen->id);

        $this->getJson('/api/user/seen-blogs')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $seen->id);
    }

    public function test_marking_a_blog_viewed_twice_is_idempotent(): void
    {
        $blog = $this->blog('Once');
        Sanctum::actingAs($this->reader);

        $this->postJson("/api/blogs/{$blog->id}/view")->assertOk();
        $this->postJson("/api/blogs/{$blog->id}/view")->assertOk();

        $this->assertDatabaseCount('blog_user_views', 1);
    }

    public function test_readers_cannot_open_draft_blogs_but_get_published_ones(): void
    {
        $draft = $this->blog('Secret', Blog::STATUS_DRAFT);
        $live = $this->blog('Public');
        Sanctum::actingAs($this->reader);

        $this->getJson("/api/blogs/{$draft->id}")->assertForbidden();
        $this->getJson("/api/blogs/{$live->id}")->assertOk()->assertJsonPath('data.title', 'Public');
    }

    public function test_feed_is_paginated(): void
    {
        foreach (range(1, 5) as $i) {
            $this->blog("Post {$i}");
        }
        Sanctum::actingAs($this->reader);

        $this->getJson('/api/user/unseen-blogs?per_page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.total', 5)
            ->assertJsonPath('meta.last_page', 3);
    }
}
