# Boilerplate CRM with Meta Integrations

Laravel application with contacts, leads, clients, WhatsApp Business Platform
messaging and Facebook Lead Ads synchronization.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
```

Jobs run asynchronously on the database queue. Start a worker and the scheduler:

```bash
php artisan queue:work
php artisan schedule:work
```

Assign the `administrator` role to a user to access the admin modules:

```bash
php artisan tinker
>>> App\User::first()->assignRole('administrator');
```

Run the test suite with `vendor/bin/phpunit`.

## Meta integrations (WhatsApp & Facebook Lead Ads)

1. Create an app at [Meta for Developers](https://developers.facebook.com/apps)
   with the WhatsApp Business Platform and, optionally, a Facebook Page with
   lead forms.
2. Add your credentials to `.env`:

   ```
   META_APP_ID=...
   META_APP_SECRET=...
   META_GRAPH_VERSION=v21.0
   META_WHATSAPP_VERIFY_TOKEN=some-random-string
   META_LEAD_ADS_VERIFY_TOKEN=some-other-random-string
   ```

3. Configure the webhooks in your Meta app with these public URLs:
   - WhatsApp: `https://your-domain.com/api/webhooks/meta/whatsapp`
   - Lead Ads: `https://your-domain.com/api/webhooks/meta/lead-ads`

   Use the verify tokens above for the handshake. The lead ads webhook also
   validates the `X-Hub-Signature-256` signature when `META_APP_SECRET` is set.
   Required permissions: `whatsapp_business_messaging`, `leads_retrieval`,
   `pages_manage_metadata`.
4. Open **Admin → Meta Connections** and add a connection per platform with your
   Page ID / WABA ID / Phone Number ID and an access token (stored encrypted).
   Expiring tokens are refreshed automatically by a scheduled job.
5. Facebook leads are imported automatically via webhook; the hourly
   `meta:sync-leads` command is the fallback synchronization. Failed deliveries
   can be reviewed and retried under **Admin → Failed Jobs**.

WhatsApp conversations are managed under **Admin → WhatsApp**: incoming
messages are matched to contacts by phone number, and outgoing text, media and
template messages can be linked to leads.
