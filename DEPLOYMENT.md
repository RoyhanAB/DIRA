# Deployment Guide

Use this checklist when deploying DIRA to a production server.

## Server Requirements

- PHP 8.3 or newer
- Composer 2
- Node.js 22 or newer for asset builds
- MySQL/MariaDB/PostgreSQL or another Laravel-supported database
- PHP extensions commonly required by Laravel: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`, `zip`

## Environment

Copy `.env.example` to `.env`, then set production values:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dira
DB_USERNAME=your_user
DB_PASSWORD=your_password

FILESYSTEM_DISK=public
QUEUE_CONNECTION=database
SESSION_DRIVER=database
LOG_LEVEL=warning
SESSION_SECURE_COOKIE=true
```

Generate a key once:

```bash
php artisan key:generate
```

## Build

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize
php artisan dira:deploy-check
```

## Web Root

Point the web server document root to:

```text
public/
```

Do not expose the project root as the document root.

## Queue Worker

DIRA currently uses the database queue driver. Run a worker in production:

```bash
php artisan queue:work --tries=3 --timeout=90
```

Use Supervisor, systemd, or your hosting control panel to keep it running.

## Release Checklist

```bash
php artisan down
git pull
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
php artisan storage:link
php artisan dira:deploy-check
php artisan up
```

## Smoke Test

After deployment:

- Open `/up` and confirm the health endpoint is OK.
- Open `/health` and confirm database, storage link, and Vite manifest checks are OK.
- Login using an owner/admin account.
- Open Admin Dashboard, Monitoring, Reports, and Audit Log.
- Export PDF and Excel from Reports.
- Confirm uploaded attendance photos are visible through `/storage/...`.
