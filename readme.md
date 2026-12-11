# Website Koperasi Nawasena

## Cloudflare Turnstile

The login page requires Cloudflare Turnstile. Configure these environment
variables in the PHP web server environment; do not commit their values:

- `CLOUDFLARE_TURNSTILE_SITE_KEY`
- `CLOUDFLARE_TURNSTILE_SECRET_KEY`

Add the deployed hostname to the Turnstile widget configuration and ensure the
PHP cURL extension is enabled for server-side token verification.

## Production configuration

Set `CI_ENV=production` in the production PHP environment. Configure the
database connection using these environment variables; production does not
fall back to the local database defaults:

- `DB_HOST`
- `DB_USERNAME`
- `DB_PASSWORD`
- `DB_DATABASE`

The local development environment retains its existing database defaults.
