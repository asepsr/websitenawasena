# Website Koperasi Nawasena

## Cloudflare Turnstile

The login page requires Cloudflare Turnstile. For a per-site configuration,
copy `application/config/production-secrets.example.php` to
`application/config/production-secrets.php` on the server, then fill in its
database and Turnstile values. The real file is ignored by Git; do not commit
or share it.

The application also supports PHP environment variables as an alternative:
`CLOUDFLARE_TURNSTILE_SITE_KEY` and `CLOUDFLARE_TURNSTILE_SECRET_KEY`.

Add the deployed hostname to the Turnstile widget configuration and ensure the
PHP cURL extension is enabled for server-side token verification.

## Production configuration

When `application/config/production-secrets.php` exists, the application
automatically uses production mode. Production does not fall back to the local
database defaults. If using environment variables instead, configure:

- `DB_HOST`
- `DB_USERNAME`
- `DB_PASSWORD`
- `DB_DATABASE`

Without the production secrets file, local development retains its existing
database defaults.
