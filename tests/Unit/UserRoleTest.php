<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_user_is_not_admin(): void
    {
        $user = User::factory()->create();

        $this->assertFalse($user->isAdmin());
        $this->assertFalse($user->can('manage-library'));
    }

    public function test_admin_user_can_manage_library(): void
    {
        $admin = $this->adminUser();

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($admin->can('manage-library'));
    }
}
