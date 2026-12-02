# LGU Medina Digital Hub (PHP + MySQL)

Rebuild of https://munisipalidadsamedina.base44.app with an admin panel.

## Pages
Home, About, Citizens Charter (searchable), News (+ detail, search, pagination), Events (upcoming/past),
Tourism (filters), IHEALYOU (health booking + tracking by reference code), Public Dashboard (charts), Feedback.

## Admin (/admin)
CRUD for news, events, tourism, charter services, officials, announcements (scrolling ticker),
IHEALYOU programs, appointments (status), feedback (status), users, and site settings.

## Install (XAMPP / any PHP 8+ host)
1. Copy this folder into htdocs (e.g. `htdocs/medina-lgu`).
2. Import `schema.sql` in phpMyAdmin (creates DB `medina_lgu` with SAMPLE data).
3. Edit DB credentials in `includes/config.php`.
4. Make sure `uploads/` is writable.
5. Open `/medina-lgu/admin/login.php` - the first visit asks you to create the admin account.
6. Replace every "SAMPLE" record with real content.

## Security built in
Prepared statements, CSRF tokens, bcrypt passwords, session regeneration, login throttling,
honeypot spam trap, upload MIME validation, script execution blocked in /uploads.
