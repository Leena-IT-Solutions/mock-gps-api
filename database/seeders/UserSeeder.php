<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AppSetting::current();

        User::updateOrCreate(
            ['email' => 'sandeep198558@gmail.com'],
            [
                'name' => 'Sandeep Rathod',
                'mobile' => '9664588677',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'admin',
                'subscription_status' => 'active',
                'trial_ends_at' => now()->addDays(3),
                'subscription_ends_at' => now()->addDays(365),
            ]
        );

        User::updateOrCreate(
            ['email' => 'leenaadam28@gmail.com'],
            [
                'name' => 'Leena Adam',
                'mobile' => '9769409405',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'admin',
                'subscription_status' => 'active',
                'trial_ends_at' => now()->addDays(3),
                'subscription_ends_at' => now()->addDays(365),
            ]
        );
    }
}
