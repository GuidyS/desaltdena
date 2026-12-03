# Deploy frontend and PHP backend on Vercel

This repository uses Vercel Services: Vite serves the site, and the existing PHP Dockerfile runs the API at `/index.php`. TiDB Cloud Starter stores application data and PHP sessions. Keep `VITE_API_BASE_URL` unset so the browser calls the API on the same origin.

## One-time setup

1. Create a TiDB Cloud Starter instance in your own TiDB Cloud account. Create a database for this app (for example `sodium_tracking`).
2. Import [`backend/init.sql`](../backend/init.sql) into that database. Do this before enabling public registration; it creates the `sessions` table as well as the application tables. Importing the file again is safe because the table statements use `IF NOT EXISTS`.
3. In Vercel, connect the **TiDB Cloud** Marketplace integration to the `desaltddena` project and select the Starter instance. Enable the integration for both Preview and Production. Confirm that the project has `TIDB_HOST`, `TIDB_PORT`, `TIDB_USER`, `TIDB_PASSWORD`, and `TIDB_DATABASE`. Keep their values secret. The PHP connection enables TLS with certificate verification when `TIDB_HOST` is present.
4. Set the Vercel project's Framework Preset to **Services** and its Root Directory to the repository root. The root [`vercel.json`](../vercel.json) routes `/index.php` to the PHP container and all other paths to Vite.
5. Deploy the branch first. Check `/index.php?page=health`, then register a test user, refresh the page, log out, and log back in. Only merge to `main` after those checks succeed.

The local Docker setup continues to use `DB_*` variables and MySQL. TiDB integration variables take precedence on Vercel.

Google sign-in requires separate Google OAuth credentials and backend configuration. Password reset is currently disabled because the previous endpoint let anyone who knew an email address replace that account's password without verification.
