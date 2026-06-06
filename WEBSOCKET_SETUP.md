# WebSocket Setup

MoneyTransfer uses Laravel Reverb for real-time chat between agents and admins.

## Environment

Add these values to `.env`:

```env
BROADCAST_CONNECTION=reverb

REVERB_APP_ID=local-app-id
REVERB_APP_KEY=local-app-key
REVERB_APP_SECRET=local-app-secret
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http
```

You can also run Laravel's installer:

```bash
php artisan reverb:install
```

## Run Locally

Start the Laravel app:

```bash
php artisan serve
```

Start Reverb in another terminal:

```bash
php artisan reverb:start
```

Then open the agent or admin chat screens. Messages are broadcast over private chat channels.

## Production Notes

- Run Reverb under a process manager such as Supervisor.
- Use `REVERB_SCHEME=https` behind TLS.
- Proxy WebSocket traffic through your web server if needed.
- Keep private channel authorization enabled through Laravel's broadcast routes.
