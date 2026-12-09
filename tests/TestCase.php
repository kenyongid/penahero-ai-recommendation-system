<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function asAdmin(): static
    {
        $admin = User::factory()->create(['is_admin' => true]);

        return $this->actingAs($admin)->withSession([
            'admin_password_fingerprint' => hash('sha256', $admin->getAuthPassword()),
        ]);
    }
}
