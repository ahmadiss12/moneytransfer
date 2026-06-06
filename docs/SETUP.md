# Setup Guide

## Requirements

- PHP 8.2 or newer
- Composer
- SQLite for quick local testing, or MySQL for a production-like database

No Node.js setup is required for normal review. The app uses committed CSS and JavaScript files in `public/css` and `public/js`.

## Quick Start

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Visit `http://localhost:8000`.

## Database Options

SQLite is the fastest local path:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Create the file before migrating:

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

For MySQL, update `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.

## Useful Commands

```bash
php artisan migrate:fresh --seed
php artisan route:list
php artisan test
composer validate --strict
```

## Optional Integrations

- Twilio WhatsApp OTP: configure `TWILIO_SID`, `TWILIO_AUTH_TOKEN`, `TWILIO_WHATSAPP_FROM`, and optionally `TWILIO_OTP_RECEIVER`.
- Laravel Reverb chat: set `BROADCAST_CONNECTION=reverb` and configure the `REVERB_*` variables.
- Google/GitHub OAuth: configure the matching client IDs, secrets, and redirect URIs.
- Google Maps: configure `GOOGLE_MAPS_API_KEY`.
- Gemini chatbot: configure `GEMINI_API_KEY`.

## Troubleshooting

If tests warn about a missing `.env`, copy `.env.example` to `.env` and run `php artisan key:generate`.

If migrations fail on an existing database, run `php artisan migrate:fresh --seed` only if you are comfortable deleting local data.
