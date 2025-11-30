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
        $admin = User::create([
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
        ]);

        // Create Agent Account
        $agentUser = User::create([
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
        ]);

        // Create Agent Profile
        Agent::create([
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
            'owner_id_back_path' => 'dummy/path/agent_id_back.jpg',
        ]);

        // Create Client/User Account
        User::create([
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
        ]);
    }
}
