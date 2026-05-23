<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_books(): void
    {
        $this->get(route('admin.books.index'))
            ->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_admin_books(): void
    {
        $this->actingAs($this->regularUser())
            ->get(route('admin.books.index'))
            ->assertForbidden();
    }

    public function test_regular_user_cannot_access_admin_categories(): void
    {
        $this->actingAs($this->regularUser())
            ->get(route('admin.categories.index'))
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_books(): void
    {
        $this->actingAs($this->adminUser())
            ->get(route('admin.books.index'))
            ->assertOk();
    }

    public function test_admin_can_access_admin_categories(): void
    {
        $this->actingAs($this->adminUser())
            ->get(route('admin.categories.index'))
            ->assertOk();
    }
}
