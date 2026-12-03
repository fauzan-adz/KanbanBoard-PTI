<?php

namespace Database\Seeders;

use App\Enums\SystemRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'username' => 'superadmin',
                'password' => 'password',
                'system_role' => SystemRole::SuperAdmin,
            ],
        );

        User::updateOrCreate(
            ['email' => 'moderator@example.com'],
            [
                'name' => 'Moderator',
                'username' => 'moderatortest1',
                'password' => 'password',
                'system_role' => SystemRole::Moderator,
            ],
        );

        User::updateOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name' => 'Staff Operasional',
                'username' => 'staff',
                'password' => 'password',
                'system_role' => SystemRole::User,
            ],
        );

        $this->call(DemoBoardSeeder::class);
    }
}
