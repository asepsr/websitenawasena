# Website Koperasi Nawasena

## Cloudflare Turnstile

The login page requires Cloudflare Turnstile. Configure these environment
variables in the PHP web server environment; do not commit their values:

- `CLOUDFLARE_TURNSTILE_SITE_KEY`
- `CLOUDFLARE_TURNSTILE_SECRET_KEY`

Add the deployed hostname to the Turnstile widget configuration and ensure the
PHP cURL extension is enabled for server-side token verification.
