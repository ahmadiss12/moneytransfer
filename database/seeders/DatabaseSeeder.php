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
                'whatsapp_verified' => true,
                'profile_completed' => true,
            ]
        );

        if (!$admin->wasRecentlyCreated) {
            $admin->update([
                'whatsapp_verified' => true,
                'profile_completed' => true,
            ]);
        }

        // Agent User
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
                'whatsapp_verified' => true,
                'profile_completed' => true,
                'balance' => 5000.00,
                'balance_lbp' => 0.00,
            ]
        );

        if (!$agentUser->wasRecentlyCreated) {
            $agentUser->update([
                'password' => Hash::make('password'),
                'role' => 'agent',
                'whatsapp_verified' => true,
                'profile_completed' => true,
                'balance' => 5000.00,
                'balance_lbp' => 0.00,
            ]);
        }

        Agent::firstOrCreate(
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

        // Client User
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
                'whatsapp_verified' => true,
                'profile_completed' => true,
                'balance' => 2000.00,
                'balance_lbp' => 0.00,
            ]
        );

        if (!$regularUser->wasRecentlyCreated) {
            $regularUser->update([
                'password' => Hash::make('password'),
                'role' => 'user',
                'whatsapp_verified' => true,
                'profile_completed' => true,
                'balance' => 2000.00,
                'balance_lbp' => 0.00,
            ]);
        }

        // NEW TEST CLIENT
        $testUser = User::firstOrCreate(
            ['email' => 'testuser@example.com'],
            [
                'first_name' => 'Test',
                'last_name' => 'User',
                'gender' => 'male',
                'email' => 'testuser@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '+9613123459',
                'dob' => '1995-07-07',
                'city' => 'Beirut',
                'country' => 'Lebanon',
                'id_type' => 'national_id',
                'id_number' => 'TEST123456',
                'id_front_path' => 'dummy/path/test_id_front.jpg',
                'id_back_path' => null,
                'selfie_path' => 'dummy/path/test_selfie.jpg',
                'status' => 'active',
                'email_verified_at' => now(),
                'whatsapp_verified' => true,
                'profile_completed' => true,
                'balance' => 1000.00,
                'balance_lbp' => 0.00,
            ]
        );

        if (!$testUser->wasRecentlyCreated) {
            $testUser->update([
                'password' => Hash::make('password'),
                'role' => 'user',
                'whatsapp_verified' => true,
                'profile_completed' => true,
                'balance' => 1000.00,
                'balance_lbp' => 0.00,
            ]);
        }

        // Seed exchange rates
        $this->call(ExchangeRateSeeder::class);

        $this->command->info('Users seeded successfully!');
        $this->command->info('Admin User: admin@example.com / password');
        $this->command->info('Agent User: agent@example.com / password');
        $this->command->info('Client User: client@example.com / password');
        $this->command->info('Test User: testuser@example.com / password');
    }
}
