<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function adminUser(): User
    {
        return User::factory()->admin()->create();
    }

    protected function regularUser(): User
    {
        return User::factory()->create();
    }
}
