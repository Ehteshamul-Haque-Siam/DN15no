# Residents' Forum Registration Portal

Membership registration and payment verification for the Dhanmondi 15 No. Government Staff Quarters Ex-Residents Forum.

## Features

**For applicants**
- Registration form with English and Bangla name fields, and an optional photo
- Payment by bKash, bank transfer or cash
- Status tracking

**For administrators**
- Dashboard with pending, verified and registered lists
- Payment verification and approval, individually or in bulk
- Automatic bKash verification every 5 minutes
- CSV export and print view
- Editable SMS templates and SMS logs
- Bank, user and site settings, with admin and moderator roles
- Daily database backup (MySQL)

## Built with

Laravel 12, Blade, Tailwind CSS, Alpine.js, Vite

## Getting started

Requires PHP 8.4.1 or later, Composer and Node.js.

```bash
git clone https://github.com/Ehteshamul-Haque-Siam/DN15no.git
cd DN15no
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

The seeder creates local test accounts (see `database/seeders/DatabaseSeeder.php`). Change their passwords before any deployment.

## Configuration

- **SMS:** off by default (messages are only logged). Set `SMS_ENABLED=true` and the `SMS_*` gateway values to send.
- **bKash:** add credentials in the admin panel, under bKash settings.
- **Scheduled jobs:** run `php artisan schedule:work` locally, or call `php artisan schedule:run` from cron every minute.
