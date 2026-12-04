# Putting Accountant online (GoDaddy cPanel)

Target: `https://accountant.appamora.com` · database `app_accountant` · user `app_accountant_user`.

## 0. Build the package (on your Linux computer)

```bash
git pull
deploy/build-release.sh
```

This creates `../accountant-release-<date>-<commit>.zip` next to the project folder. It contains the app,
the PHP packages, the built website files and a `.env` with a new secret `APP_KEY`.
**Keep this zip private** — the `.env` inside it is the live site's configuration.

## 1. Database (once)

Already done if you imported `database/sql/accountant_demo.sql` in phpMyAdmin.
Then remove the demo login (phpMyAdmin → your database → SQL):

```sql
DELETE FROM users WHERE email = 'demo@example.com';
```

## 2. PHP settings (once)

cPanel → **Select PHP Version** (or **MultiPHP Manager**) for `accountant.appamora.com`:

- Version **8.3**.
- Extensions ticked: `pdo_mysql`, `mbstring`, `intl`, `zip`, `gd`, `fileinfo`, `xml`, `curl`, `openssl`, `tokenizer`, `ctype`.

## 3. Upload the app

1. cPanel → **File Manager** → open your home folder (`/home/<cpanel-user>/`, the level *above* `public_html`).
2. **Upload** the zip there, select it → **Extract**. You now have `/home/<cpanel-user>/accountant-app/`.
3. Delete the zip from the server after extracting.

## 4. Point the subdomain at the app's `public` folder

cPanel → **Domains** → `accountant.appamora.com` → **Manage** → set **Document Root** to:

```
accountant-app/public
```

(Old cPanel: **Subdomains** → pencil icon next to the document root.)

**Current live setup (Nov 2026):** the app was extracted straight into the subdomain's folder, and that folder is
the Document Root. `deploy/root.htaccess` is uploaded there as `.htaccess`: it serves only `public/`, keeps
`/.well-known/` for SSL, forces HTTPS and blocks hidden files. Keep it whenever you update the files.
If you later set the Document Root to `…/public`, that `.htaccess` is no longer needed.

Other fallback: copy everything inside `accountant-app/public/` into the subdomain's folder, replace that
folder's `index.php` with `deploy/public_html-index.php` and check the `$app` path at the top of it.

## 5. Fill in the secrets

File Manager → `accountant-app/.env` → **Edit** (enable "Show Hidden Files" in Settings if you can't see it):

- `DB_PASSWORD` — the database user's password.
- Email — GoDaddy shared hosting blocks outgoing SMTP ports, so the app sends through Brevo's HTTPS API:
  ```
  MAIL_MAILER=brevo
  BREVO_API_KEY="xkeysib-..."        # Brevo → SMTP & API → API keys, restricted: Transactional email = All
  MAIL_FROM_ADDRESS="no-reply@accountant.appamora.com"
  MAIL_FROM_NAME="Accountant by AppAmora"
  MAIL_REPLY_TO_ADDRESS="klipo90@gmail.com"
  ```
  The From domain must be authenticated in Brevo (Domains). Add Brevo's DNS records **manually** in GoDaddy:
  the automatic setup once removed the `accountant` A record. The current key expires on 2 Dec 2027.
- `ANTHROPIC_API_KEY` — optional, for AI explanations.

## 6. HTTPS

cPanel → **SSL/TLS Status** → make sure `accountant.appamora.com` has a valid certificate (run **AutoSSL** if not).
The app redirects all traffic to HTTPS by itself.

## 7. Scheduled task (month-end alerts)

cPanel → **Cron Jobs** → Common setting **Once Per Minute** → command:

```
/usr/local/bin/php /home/<cpanel-user>/accountant-app/artisan schedule:run >> /dev/null 2>&1
```

If that PHP path is wrong, try `/opt/cpanel/ea-php83/root/usr/bin/php`.

## 8. Check

- `https://accountant.appamora.com` shows the homepage.
- Register a new account → the verification email arrives → the dashboard opens.
- If you see "500 Server Error": read `accountant-app/storage/logs/laravel-<date>.log` (usually a wrong DB password or a missing PHP extension).

## Updating later

1. `git pull` and `deploy/build-release.sh` on your computer.
2. Upload and extract the new zip **in a temporary folder**, then copy everything into `accountant-app/`
   **except** `.env`, `storage/` and the root `.htaccess` (those hold the live configuration, logs and the
   folder protection).
3. If the release adds database changes, they will be listed in the release notes as SQL to run in phpMyAdmin
   (or run `php artisan migrate --force` if your plan has Terminal/SSH).
