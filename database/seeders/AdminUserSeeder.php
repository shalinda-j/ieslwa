<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'admin@iesl.org';
        $user = User::where('email', $email)->first();

        if ($user && ! $user->hasRole('admin')) {
            throw new \RuntimeException(
                "Refusing to promote an existing non-admin account for {$email}. Resolve the identity collision manually."
            );
        }

        if (! $user) {
            $user = User::create([
                'name' => 'Admin',
                'email' => $email,
                'password' => Hash::make(Str::password(32)),
                'email_verified_at' => now(),
                'is_active' => true,
            ]);

            $user->assignRole('admin');
        }

        $this->command->info('Admin user seeded successfully!');
        $this->command->warn('Use the password-reset flow to establish access for a newly seeded admin.');
    }
}
