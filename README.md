# MoneyTransfer

MoneyTransfer is a Laravel 12 web application for managing wallet transfers, cash-out requests, agent operations, admin review workflows, real-time chat, and currency exchange.

This repository is built as a portfolio-ready full-stack Laravel project. It shows practical backend work: authentication, role-based routing, KYC-style onboarding, transfer records, balances, encrypted URL identifiers, notifications, WebSocket chat, policies, seed data, and automated tests.

## Highlights

- Multi-role system for customers, agents, and admins
- Wallet-to-wallet transfers with USD and LBP balances
- Cash-out requests with LTN codes and agent completion flow
- Admin dashboards for users, agents, pending approvals, transfers, revenue, and reports
- Agent dashboards for transactions, commissions, store settings, and chat
- Encrypted URL identifiers for sensitive user and transfer records
- WhatsApp OTP verification through Twilio
- Google and GitHub OAuth login hooks
- Laravel Reverb real-time chat support
- Public agent map and geo endpoint
- Seeded demo accounts for local review
- Passing Laravel feature tests for auth, registration handoff, profile, and routing

## Tech Stack

- PHP 8.2+
- Laravel 12
- Laravel Breeze
- Laravel Reverb
- Laravel Socialite
- Twilio SDK
- SQLite for quick local setup, MySQL-friendly migrations for production
- PHPUnit 11

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open `http://localhost:8000`.

The project uses committed CSS and JavaScript in `public/css` and `public/js`, so there is no Node build step required for normal local review.

## Demo Accounts

After `php artisan migrate --seed`, use:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@example.com` | `password` |
| Agent | `agent@example.com` | `password` |
| Client | `client@example.com` | `password` |
| Test User | `testuser@example.com` | `password` |

## Verification

```bash
composer validate --strict
php artisan route:list
php artisan test
```

## Optional Services

For WhatsApp OTP, set the `TWILIO_*` variables in `.env`. During Twilio sandbox testing, set `TWILIO_OTP_RECEIVER` to route OTPs to your verified test number.

For real-time chat, set `BROADCAST_CONNECTION=reverb`, configure `REVERB_*`, then run:

```bash
php artisan reverb:start
```

For chatbot support, set `GEMINI_API_KEY`.

For the agent map, set `GOOGLE_MAPS_API_KEY`.

## Documentation

- [Setup Guide](docs/SETUP.md)
- [WebSocket Setup](WEBSOCKET_SETUP.md)
- [URL Encryption Notes](URL_ENCRYPTION_REPORT.md)

## Portfolio Notes

This is a good project to keep public. It demonstrates a broader Laravel app than a CRUD demo: roles, policies, money movement, realtime features, authentication hardening, and testable backend flows.
