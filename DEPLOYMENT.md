# Staging Deployment Guide

The compiled admin frontend assets are committed under `public/backend/`, so no
npm build step is required. The web server document root must point to `public/`.

## Requirements
- PHP 8.2+ with Composer
- MySQL/MariaDB database
- A process manager for the queue worker (Supervisor, systemd, etc.)
- Cron for Laravel's scheduler

## Steps

1. Deploy the code from `master`:
   ```bash
   git clone https://github.com/BOLYAC/boilerplate.git /var/www/boilerplate
   # or, on an existing install:
   cd /var/www/boilerplate && git pull origin master
   ```

2. Install dependencies:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

3. Configure the environment:
   ```bash
   cp .env.example .env
   ```
   Edit `.env`: set `APP_URL` to the staging URL, database credentials,
   `QUEUE_CONNECTION=database`, mail settings, and the `META_*` values.
   Never commit `.env`.

4. Generate the app key and run migrations:
   ```bash
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   ```
   `db:seed` creates the permissions and the `administrator` role (idempotent).

5. Cache configuration:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

6. Point the web server document root at `public/` (PHP 8.2+ FPM).

7. Start the queue worker (example with Supervisor):
   ```
   php artisan queue:work --sleep=3 --tries=3 --daemon
   ```
   and the scheduler via cron:
   ```
   * * * * * cd /var/www/boilerplate && php artisan schedule:run >> /dev/null 2>&1
   ```

8. Grant admin access:
   ```bash
   php artisan tinker --execute="App\\User::first()?->assignRole('administrator');"
   ```

9. Configure Meta webhooks in Meta for Developers (public HTTPS URLs):
   - WhatsApp: `https://staging.example.com/api/webhooks/meta/whatsapp`
   - Lead Ads: `https://staging.example.com/api/webhooks/meta/lead-ads`

   Use the verify tokens from `.env`. Required app permissions:
   `whatsapp_business_messaging`, `leads_retrieval`, `pages_manage_metadata`.

10. Verify the deployment:
    - `/login` renders and login works
    - Admin → Meta Connections: add a WhatsApp and a Lead Ads connection
    - Send a test WhatsApp message from a conversation
    - Submit a test Facebook lead ad and confirm it appears under Leads
    - Check Admin → Failed Jobs for failures

## Notes
- Access tokens are stored encrypted in `meta_connections`; `.env` holds app secrets.
- Back up the database before running migrations.
