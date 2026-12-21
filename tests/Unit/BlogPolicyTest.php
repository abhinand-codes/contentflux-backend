<?php

namespace Tests\Unit;

use App\Models\Blog;
use App\Models\Role;
use App\Models\User;
use App\Policies\BlogPolicy;
use PHPUnit\Framework\TestCase;

class BlogPolicyTest extends TestCase
{
    private BlogPolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();
        $this->policy = new BlogPolicy();
    }

    private function user(string $role): User
    {
        $user = new User();
        $user->setRelation('role', new Role(['name' => $role]));

        return $user;
    }

    private function blog(string $status): Blog
    {
        return new Blog(['status' => $status]);
    }

    public function test_only_admins_can_create_update_delete_and_publish(): void
    {
        $blog = $this->blog(Blog::STATUS_DRAFT);

        foreach (['create', 'update', 'delete', 'publish'] as $ability) {
            $args = $ability === 'create' ? [] : [$blog];
            $this->assertTrue($this->policy->$ability($this->user('admin'), ...$args), "admin should {$ability}");
            $this->assertFalse($this->policy->$ability($this->user('user'), ...$args), "reader should not {$ability}");
        }
    }

    public function test_admins_can_view_drafts_but_readers_only_see_published(): void
    {
        $draft = $this->blog(Blog::STATUS_DRAFT);
        $published = $this->blog(Blog::STATUS_PUBLISHED);

        $this->assertTrue($this->policy->view($this->user('admin'), $draft));
        $this->assertFalse($this->policy->view($this->user('user'), $draft));
        $this->assertTrue($this->policy->view($this->user('user'), $published));
    }

    public function test_everyone_can_list_blogs(): void
    {
        $this->assertTrue($this->policy->viewAny($this->user('user')));
        $this->assertTrue($this->policy->viewAny($this->user('admin')));
    }
}
