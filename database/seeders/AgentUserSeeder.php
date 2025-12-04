<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Agent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AgentUserSeeder extends Seeder
{
    /**
     * Seed agent users for testing
     */
    public function run(): void
    {
        // Create agent user
        $agentUser = User::firstOrCreate(
            ['email' => 'agent@example.com'],
            [
                'name' => 'Agent User',
                'email' => 'agent@example.com',
                'password' => Hash::make('password'),
                'role' => 'agent',
                'phone' => '+1234567890',
                'phone_verified' => true,
                'whatsapp_verified' => true, // Set WhatsApp verified for seeded agent
                'profile_completed' => true, // Set profile completed for seeded agent
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Update agent if already exists to ensure WhatsApp verified and profile completed
        if (!$agentUser->wasRecentlyCreated) {
            $agentUser->update([
                'whatsapp_verified' => true,
                'profile_completed' => true,
            ]);
        }

        // Create agent profile if it doesn't exist
        if (!$agentUser->agent) {
            Agent::create([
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
            ]);
        }

        $this->command->info('Agent user created:');
        $this->command->info('Email: agent@example.com');
        $this->command->info('Password: password');
    }
}

