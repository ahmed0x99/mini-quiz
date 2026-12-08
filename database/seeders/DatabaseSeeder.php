<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\ExamSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        ExamSetting::firstOrCreate([], ['duration_minutes' => 5, 'is_enabled' => true]);

        $username = env('INITIAL_ADMIN_USERNAME');
        $password = env('INITIAL_ADMIN_PASSWORD');
        if ($username && $password) {
            User::firstOrCreate(['username' => $username], [
                'name' => env('INITIAL_ADMIN_NAME', 'مدير النظام'),
                'email' => $username.'@local.invalid',
                'password' => $password,
                'role' => UserRole::Admin,
                'is_active' => true,
                'must_change_password' => true,
            ]);
        }
    }
}
