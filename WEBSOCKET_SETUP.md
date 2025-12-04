# WebSocket Setup Guide - Laravel Reverb

## ✅ What Has Been Implemented

1. **Laravel Reverb** - Self-hosted WebSocket server installed
2. **Pusher PHP Server** - Broadcasting driver installed
3. **MessageSent Event** - Created and configured to broadcast messages
4. **Controllers Updated** - Both Agent and Admin controllers broadcast events
5. **Frontend Integration** - Laravel Echo and Pusher JS added to chat views
6. **Channel Authorization** - Private channels configured for secure messaging

## 📋 Configuration Steps

### 1. Environment Variables

Add these to your `.env` file:

```env
# Broadcasting
BROADCAST_CONNECTION=reverb

# Reverb Configuration
REVERB_APP_ID=your-app-id
REVERB_APP_KEY=your-app-key
REVERB_APP_SECRET=your-app-secret
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http
```

### 2. Generate Reverb Keys

Run this command to generate the keys:

```bash
php artisan reverb:install
```

This will:
- Generate `REVERB_APP_ID`, `REVERB_APP_KEY`, and `REVERB_APP_SECRET`
- Add them to your `.env` file automatically

### 3. Start the Reverb Server

In a **separate terminal window**, run:

```bash
php artisan reverb:start
```

**Important:** Keep this running while you use the chat feature!

The server will run on `http://localhost:8080` by default.

### 4. Update Frontend Configuration

The chat views are already configured, but make sure your `.env` values match:
- `REVERB_HOST` - Should be your domain (e.g., `localhost` or `127.0.0.1` for local)
- `REVERB_PORT` - Default is `8080`
- `REVERB_SCHEME` - Use `http` for local development, `https` for production

## 🔧 How It Works

### Architecture

```
User sends message
    ↓
Controller creates Message
    ↓
MessageSent event is broadcast
    ↓
Reverb WebSocket server receives event
    ↓
Broadcasts to connected clients on private channel
    ↓
Laravel Echo (frontend) receives event
    ↓
Message appears instantly in chat
```

### Channel Structure

- **Channel Name Format:** `private-chat.{user1_id}.{user2_id}`
- **Authorization:** Users can only listen to channels where they are participants
- **Event Name:** `message.sent`

### Security

- Private channels require authentication
- Channel authorization ensures users can only access their own conversations
- CSRF protection for broadcasting authentication

## 🚀 Usage

1. **Start Reverb Server:**
   ```bash
   php artisan reverb:start
   ```

2. **Start Laravel Application:**
   ```bash
   php artisan serve
   ```

3. **Open Chat:**
   - Agent: Navigate to Chat menu
   - Admin: Click notifications → Select agent

4. **Send Messages:**
   - Messages appear instantly for both users
   - No page refresh needed!

## 🐛 Troubleshooting

### Messages not appearing in real-time?

1. **Check Reverb Server:**
   - Make sure `php artisan reverb:start` is running
   - Check for errors in the Reverb terminal

2. **Check Browser Console:**
   - Open Developer Tools (F12)
   - Look for WebSocket connection errors
   - Check if Echo is connecting to Reverb

3. **Check Environment Variables:**
   - Verify all `REVERB_*` variables are set in `.env`
   - Make sure `BROADCAST_CONNECTION=reverb`

4. **Check Channel Authorization:**
   - Verify `/broadcasting/auth` route is accessible
   - Check if user is authenticated

### WebSocket Connection Failed?

- **Local Development:** Use `REVERB_SCHEME=http` and `REVERB_PORT=8080`
- **Production:** Use `REVERB_SCHEME=https` and `REVERB_PORT=443`
- **Firewall:** Make sure port 8080 (or your configured port) is open

## 📝 Production Deployment

For production, you'll need to:

1. **Use Process Manager (Supervisor):**
   - Keep Reverb server running automatically
   - Auto-restart on crashes

2. **Update Environment:**
   - Set `REVERB_SCHEME=https`
   - Use your production domain for `REVERB_HOST`
   - Use secure port (443 or custom)

3. **Nginx/Apache Configuration:**
   - Proxy WebSocket connections to Reverb server
   - Configure SSL certificates

## ✨ Features

- ✅ Real-time message delivery
- ✅ No page refresh needed
- ✅ Secure private channels
- ✅ Self-hosted (no external services)
- ✅ Works with Laravel 12
- ✅ Automatic message display
- ✅ Auto-scroll to new messages

