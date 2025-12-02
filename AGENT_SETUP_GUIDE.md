# Agent Setup Guide

## Database Structure for Agent Users

**You DO NOT need a separate table for agent users!** Here's how it works:

### Two Tables Work Together:

1. **`users` table** - Contains ALL users (regular users, agents, admins)
   - Has a `role` column (enum: 'user', 'agent', 'admin')
   - Stores basic user info: name, email, password, phone, etc.

2. **`agents` table** - Contains agent-specific information
   - Has a `user_id` foreign key linking to `users` table
   - Stores agent business info: store_name, address, commission_rate, etc.
   - **Only users with role='agent' should have a record here**

### How to Create an Agent User:

**Option 1: Using Seeder (Recommended)**
```bash
php artisan db:seed
```
This will create:
- Regular user: `test@example.com` / `password`
- Agent user: `agent@example.com` / `password`

**Option 2: Manual Creation via Tinker**
```bash
php artisan tinker
```
Then run:
```php
$user = App\Models\User::create([
    'name' => 'Agent Name',
    'email' => 'agent@example.com',
    'password' => Hash::make('password'),
    'role' => 'agent',
    'phone' => '+1234567890',
    'phone_verified' => true,
    'is_active' => true,
    'email_verified_at' => now(),
]);

$agent = App\Models\Agent::create([
    'user_id' => $user->id,
    'store_name' => 'My Store',
    'address' => '123 Street',
    'city' => 'City',
    'country' => 'Country',
    'phone_number' => '+1234567890',
    'working_hours_start' => '09:00:00',
    'working_hours_end' => '18:00:00',
    'is_approved' => true,
    'approval_date' => now(),
    'commission_rate' => 2.50,
]);
```

## Login Credentials

After running the seeder:
- **Agent Email:** `agent@example.com`
- **Agent Password:** `password`

## Routes

All agent routes are prefixed with `/agent`:
- Dashboard: `/agent/dashboard`
- Transactions: `/agent/transactions`
- Commissions: `/agent/commissions`
- Profile: `/agent/profile`
- Store Settings: `/agent/store-settings`

## Troubleshooting

### If routes don't work:

1. **Clear route cache:**
   ```bash
   php artisan route:clear
   php artisan cache:clear
   ```

2. **Check if you're logged in as an agent:**
   - Make sure the user has `role = 'agent'` in the users table
   - Make sure the user has a record in the agents table

3. **Check middleware:**
   - All agent routes require `auth` and `role:agent` middleware
   - If you get 403 errors, check the CheckRole middleware

4. **Verify routes are registered:**
   ```bash
   php artisan route:list --name=agent
   ```

### If views don't load:

1. **Clear view cache:**
   ```bash
   php artisan view:clear
   ```

2. **Rebuild assets:**
   ```bash
   npm run build
   # or
   npm run dev
   ```

## Testing

1. Run migrations:
   ```bash
   php artisan migrate
   ```

2. Seed the database:
   ```bash
   php artisan db:seed
   ```

3. Login with agent credentials:
   - Go to `/login`
   - Email: `agent@example.com`
   - Password: `password`

4. You should be redirected to `/agent/dashboard`

