<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Agent;

echo "=== Checking Users ===\n\n";

$regularUser = User::where('email', 'test@example.com')->first();
if ($regularUser) {
    echo "✓ Regular User Found:\n";
    echo "  Email: {$regularUser->email}\n";
    echo "  Role: {$regularUser->role}\n";
    echo "  Password: password\n\n";
} else {
    echo "✗ Regular User NOT Found\n\n";
}

$agentUser = User::where('email', 'agent@example.com')->first();
if ($agentUser) {
    echo "✓ Agent User Found:\n";
    echo "  Email: {$agentUser->email}\n";
    echo "  Role: {$agentUser->role}\n";
    
    if ($agentUser->agent) {
        echo "  Agent Profile: ✓ Exists\n";
        echo "  Store Name: {$agentUser->agent->store_name}\n";
        echo "  Is Approved: " . ($agentUser->agent->is_approved ? 'Yes' : 'No') . "\n";
    } else {
        echo "  Agent Profile: ✗ Missing\n";
    }
    echo "\n";
} else {
    echo "✗ Agent User NOT Found\n\n";
}

echo "=== Login Credentials ===\n";
echo "Regular User: test@example.com / password\n";
echo "Agent User: agent@example.com / password\n";