# Bridging Borders Kigali (BBK)

A PHP + MySQL community storytelling platform for Bridging Borders Kigali, a youth-led initiative amplifying migrant and refugee youth voices in Kigali, Rwanda.

## Structure

The web server document root must be `public/`.

- `public/` contains only browser-facing PHP pages, assets, and admin routes.
- `app/` contains configuration, PDO access, models, helpers, and shared templates.
- `database/` contains the MySQL schema.
- `.env` contains local/hosting secrets and is ignored by Git.

`app/` sits outside `public/` so PHP source, configuration, database credentials, and `.env` can never be directly requested by a URL, even if the web server is misconfigured.

## Setup

1. Copy `.env.example` to `.env` and replace the database values and `APP_SECRET`.
2. Import `database/bbk_schema.sql` into MySQL.
3. Point Apache/Nginx or PHP's document root to `public/`.
4. Create the first System Admin once from the project root:

	```powershell
	php database/setup_system_admin.php admin you@example.com
	```

	Enter a password of at least 12 characters when prompted. The script stores only a `password_hash()` value. Delete or move `database/setup_system_admin.php` after it succeeds; never create a production account by hardcoding credentials in PHP.
5. Open `public/index.php` through the configured PHP host.

For local testing from the project root:

```powershell
php -S 127.0.0.1:8087 -t public
```

## Security

- Database credentials are loaded from `.env`, never hardcoded in PHP.
- `Database` uses one PDO connection with exceptions, associative fetches, and native prepared statements.
- SQL is centralized in models; user values are bound parameters and filter values are whitelisted.
- All form writes use POST, CSRF tokens, validation, and Post/Redirect/Get.
- Dynamic HTML output is escaped with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- Sessions use HttpOnly and SameSite=Lax cookies, with Secure enabled over HTTPS.
- Admin login uses `password_verify()`, session ID regeneration, and a five-failure temporary lockout.
- Admin routes check authentication before performing any action.
- Story uploads accept JPG, PNG, WEBP, MP4, WEBM, OGV, MOV, M4V, AVI, MKV, and 3GP files; MIME and extension are both checked, files are capped at 100 MB, filenames are randomized, and uploads are stored under a directory that denies PHP execution. Video stories require video uploads and photo essays require image uploads.
- `.env`, vendor directories, and logs are excluded from version control.
