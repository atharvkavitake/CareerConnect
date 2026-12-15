<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LocalSuperAdminSeeder extends Seeder
{
    /**
     * Explicit local-only seeder to provision a Super Admin development account.
     * Run manually: php artisan db:seed --class=LocalSuperAdminSeeder
     */
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            $this->command?->warn('LocalSuperAdminSeeder only runs in local or testing environments.');

            return;
        }

        $this->call(RoleSeeder::class);

        $email = env('DEV_ADMIN_EMAIL');
        $password = env('DEV_ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->error('Set DEV_ADMIN_EMAIL and DEV_ADMIN_PASSWORD in your local .env before running LocalSuperAdminSeeder.');

            return;
        }

        $adminRole = Role::where('slug', 'super_admin')->firstOrFail();

        $admin = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('DEV_ADMIN_NAME', 'Platform Super Admin'),
                'password' => Hash::make($password),
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $admin->role()->associate($adminRole);
        $admin->save();

        $this->command?->info("Local Super Admin provisioned for {$email}.");
    }
}
