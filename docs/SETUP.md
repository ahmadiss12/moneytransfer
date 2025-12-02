# Team Setup (No Node Needed)

## Quick Start

Follow these steps to get the project running. **You do NOT need Node.js, npm, or any build tools.**

### 1. Clone/Pull the Repository

```bash
git pull
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Setup Environment

Copy the `.env.example` file to `.env` (if not already done):

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Run Migrations

```bash
php artisan migrate --seed
```

### 5. Start the Server

```bash
php artisan serve
```

That's it! The application should now be running at `http://localhost:8000`.

## ⚠️ Important Notes

### Do NOT Run These Commands

- ❌ `npm install`
- ❌ `npm run build`
- ❌ `npm run dev`
- ❌ Any Vite-related commands

### Why?

The UI assets (CSS/JS) are **already compiled** and committed to the repository in `/public/build`. 

You don't need to build anything - just pull the code and run the Laravel server!

## Troubleshooting

### "ViteManifestNotFoundException" Error

If you see this error, it means the `/public/build` directory is missing. 

**Solution:**
1. Make sure you've pulled the latest code from Git
2. Check that `/public/build/manifest.json` exists
3. If it's missing, ask a teammate to push the latest build files

### Missing Storage Directories

The application automatically creates required storage directories on first boot. If you see storage-related errors:

1. Make sure storage directories have proper permissions (775)
2. The app will auto-create them on startup

### Database Issues

If migrations fail:

1. Check your `.env` database configuration
2. Make sure MySQL is running
3. Run `php artisan migrate:fresh` if needed (⚠️ this will delete all data)

## For Developers Who Want to Modify CSS/JS

If you need to modify the frontend assets:

1. Install Node.js and npm
2. Run `npm install`
3. Make your changes to files in `resources/css/` or `resources/js/`
4. Run `npm run build` to compile
5. **Commit the updated `/public/build` directory** so teammates get your changes

## Summary

- ✅ Just use `git pull`, `composer install`, `php artisan migrate`, and `php artisan serve`
- ❌ Never run npm commands unless you're modifying frontend code
- ✅ The compiled assets are already in the repo - no build step needed!

