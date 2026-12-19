<?php

namespace Database\Seeders;

use App\Models\SuperAdmin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'superadmin@iesl.lk';

        $superAdmin = SuperAdmin::where('email', $email)->first();

        if (! $superAdmin) {
            SuperAdmin::create([
                'name' => 'Super Admin',
                'email' => $email,
                // Bootstrap with an unexposed random credential. Access must be
                // established through the password-reset workflow.
                'password' => Str::password(64),
                'email_verified_at' => now(),
            ]);

            $this->command->info("Super Admin user created in super_admins table: {$email}");
            $this->command->warn('Use the password-reset flow to establish access. No credential was printed.');
        } else {
            $this->command->info("Super Admin user already exists in super_admins table: {$email}");
        }
    }
}
