<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Agent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create or update regular user
        $regularUser = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
                'balance' => 1000.00,
                'is_active' => true,
            ]
        );

        // Update password if user already exists (in case it was changed)
        if ($regularUser->wasRecentlyCreated === false) {
            $regularUser->update([
                'password' => Hash::make('password'),
                'role' => 'user',
            ]);
        }

        // Create or update agent user
        $agentUser = User::firstOrCreate(
            ['email' => 'agent@example.com'],
            [
                'name' => 'Agent User',
                'email' => 'agent@example.com',
                'password' => Hash::make('password'),
                'role' => 'agent',
                'phone' => '+1234567890',
                'phone_verified' => true,
                'is_active' => true,
                'balance' => 1000.00,
                'email_verified_at' => now(),
            ]
        );

        // Update password and role if user already exists
        if ($agentUser->wasRecentlyCreated === false) {
            $agentUser->update([
                'password' => Hash::make('password'),
                'role' => 'agent',
                'phone' => '+1234567890',
                'phone_verified' => true,
            ]);
        }

        // Create or update agent profile
        $agent = Agent::firstOrCreate(
            ['user_id' => $agentUser->id],
            [
                'user_id' => $agentUser->id,
                'store_name' => 'Main Street Money Transfer',
                'address' => '123 Main Street',
                'city' => 'New York',
                'country' => 'USA',
                'phone_number' => '+1234567890',
                'latitude' => 40.7128,
                'longitude' => -74.0060,
                'working_hours_start' => '09:00:00',
                'working_hours_end' => '18:00:00',
                'is_approved' => true,
                'approval_date' => now(),
                'commission_rate' => 2.50,
            ]
        );

        // Update agent info if it already existed
        if ($agent->wasRecentlyCreated === false) {
            $agent->update([
                'store_name' => 'Main Street Money Transfer',
                'address' => '123 Main Street',
                'city' => 'New York',
                'country' => 'USA',
                'phone_number' => '+1234567890',
                'latitude' => 40.7128,
                'longitude' => -74.0060,
                'working_hours_start' => '09:00:00',
                'working_hours_end' => '18:00:00',
                'is_approved' => true,
                'commission_rate' => 2.50,
            ]);
        }

        // Seed exchange rates
        $this->call(ExchangeRateSeeder::class);
        
        $this->command->info('Users seeded successfully!');
        $this->command->info('Regular User: test@example.com / password');
        $this->command->info('Agent User: agent@example.com / password');
    }
}
