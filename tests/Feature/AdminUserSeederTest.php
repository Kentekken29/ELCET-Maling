<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_seeder_creates_one_admin_and_updates_its_password(): void
    {
        Config::set('admin.user_password', 'initial-test-password');

        $this->seed(AdminUserSeeder::class);

        $admin = User::query()->where('email', 'admin@elearning.com')->firstOrFail();

        $this->assertSame('System Administrator', $admin->name);
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('initial-test-password', $admin->password));

        Config::set('admin.user_password', 'updated-test-password');

        $this->seed(AdminUserSeeder::class);

        $admin->refresh();

        $this->assertDatabaseCount('users', 1);
        $this->assertTrue(Hash::check('updated-test-password', $admin->password));
        $this->assertSame('admin', $admin->role);
    }
}
