<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\User;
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
        // Create Admin Account
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'gender' => 'male',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9613123456',
                'dob' => '1980-01-01',
                'city' => 'Beirut',
                'country' => 'Lebanon',
                'id_type' => 'national_id',
                'id_number' => 'ADMIN123456',
                'id_front_path' => 'dummy/path/admin_id_front.jpg',
                'id_back_path' => 'dummy/path/admin_id_back.jpg',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // Create or update agent user
        $agentUser = User::firstOrCreate(
            ['email' => 'agent@example.com'],
            [
                'first_name' => 'Agent',
                'last_name' => 'User',
                'gender' => 'male',
                'email' => 'agent@example.com',
                'password' => Hash::make('password'),
                'role' => 'agent',
                'phone' => '+9613123457',
                'dob' => '1985-05-15',
                'city' => 'Beirut',
                'country' => 'Lebanon',
                'id_type' => 'national_id',
                'id_number' => 'AGENT123456',
                'id_front_path' => 'dummy/path/agent_id_front.jpg',
                'id_back_path' => 'dummy/path/agent_id_back.jpg',
                'selfie_path' => 'dummy/path/agent_selfie.jpg',
                'status' => 'active',
                'email_verified_at' => now(),
                'balance' => 5000.00, // Agent account balance in USD
                'balance_lbp' => 0.00,
            ]
        );

        // Update password, role, and balance if user already exists
        if ($agentUser->wasRecentlyCreated === false) {
            $agentUser->update([
                'password' => Hash::make('password'),
                'role' => 'agent',
                'balance' => 5000.00,
                'balance_lbp' => 0.00,
            ]);
        }

        // Create or update agent profile
        $agent = Agent::firstOrCreate(
            ['user_id' => $agentUser->id],
            [
                'user_id' => $agentUser->id,
                'store_name' => 'Money Transfer Store',
                'address' => '123 Main Street, Beirut',
                'latitude' => 33.8547,
                'longitude' => 35.8623,
                'working_hours_start' => '09:00:00',
                'working_hours_end' => '18:00:00',
                'commission_rate' => 2.50,
                'owner_id_type' => 'national_id',
                'owner_id_number' => 'AGENT123456',
                'owner_id_front_path' => 'dummy/path/agent_id_front.jpg',
            ]
        );

        // Create or update regular user/client
        $regularUser = User::firstOrCreate(
            ['email' => 'client@example.com'],
            [
                'first_name' => 'Client',
                'last_name' => 'User',
                'gender' => 'female',
                'email' => 'client@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '+9613123458',
                'dob' => '1990-10-20',
                'city' => 'Beirut',
                'country' => 'Lebanon',
                'id_type' => 'passport',
                'id_number' => 'PASS123456',
                'id_front_path' => 'dummy/path/client_id_front.jpg',
                'id_back_path' => null,
                'selfie_path' => 'dummy/path/client_selfie.jpg',
                'status' => 'active',
                'email_verified_at' => now(),
                'balance' => 2000.00, // Client account balance in USD
                'balance_lbp' => 0.00,
            ]
        );

        // Update password, role, and balance if user already exists
        if ($regularUser->wasRecentlyCreated === false) {
            $regularUser->update([
                'password' => Hash::make('password'),
                'role' => 'user',
                'balance' => 2000.00,
                'balance_lbp' => 0.00,
            ]);
        }

        // Seed exchange rates
        $this->call(ExchangeRateSeeder::class);
        
        $this->command->info('Users seeded successfully!');
        $this->command->info('Admin User: admin@example.com / password');
        $this->command->info('Agent User: agent@example.com / password');
        $this->command->info('Client User: client@example.com / password');
    }
}
