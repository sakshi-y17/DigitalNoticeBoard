# College Digital Notice Board

A lightweight PHP and MySQL notice board for college departments. Students get a fast, responsive feed for announcements; authorised staff get a small dashboard for publishing, pinning, editing, and deleting notices.

## Highlights

### Student portal

- Responsive announcement feed with dark mode
- Important-notice ticker and pinned cards
- Category filters for exams, events, holidays, and general notices
- Instant on-page search plus server-side search for shared links
- Read-more controls for long notices and a focused print view
- Keyboard focus states, reduced-motion support, and mobile-friendly layouts

### Admin portal

- Session-protected dashboard with notice and pinned-notice counts
- Create, edit, pin, search, and delete notices
- Server-side validation for input length, category, and notice ID
- CSRF protection on all write actions
- Prepared SQL statements and UTF-8 database connections

## Tech stack

- PHP 8+
- MySQL or MariaDB
- Apache (for optional clean URLs)
- Vanilla JavaScript and CSS

## Run locally

### 1. Clone and place the project

Place the project in your Apache document root (for XAMPP, this is usually `C:\xampp\htdocs`):

```bash
git clone https://github.com/sakshi-y17/DigitalNoticeBoard.git digital_notice_board
```

### 2. Create the database

Start Apache and MySQL, then import [`database.sql`](database.sql) with phpMyAdmin or the MySQL client. This creates the `digital_notice_board` database, the `notices` table, and example notices.

### 3. Configure local settings

Copy the template; the resulting file is ignored by Git and must never be committed.

```powershell
Copy-Item config.example.php config.local.php
```

Generate a password hash:

```powershell
php -r "echo password_hash('choose-a-strong-password', PASSWORD_DEFAULT), PHP_EOL;"
```

Paste that value into `config.local.php` as `password_hash`, then set your database details and administrator username. The default database port is `3306`; use your own port if your MySQL installation differs.

> `config.php` intentionally contains no administrator password. The login remains disabled until a username and password hash are supplied through `config.local.php` or the `ADMIN_USERNAME` and `ADMIN_PASSWORD_HASH` environment variables.

### 4. Open the application

- Student portal: `http://localhost/digital_notice_board/`
- Administrator login: `http://localhost/digital_notice_board/admin_login.php`

The supplied `.htaccess` also enables `/admin` and `/dashboard` when Apache `mod_rewrite` is enabled. The normal `.php` URLs work without it.

## Configuration reference

`config.local.php` returns a PHP array. Start from [`config.example.php`](config.example.php):

```php
return [
    'database' => [
        'host' => 'localhost',
        'username' => 'root',
        'password' => '',
        'name' => 'digital_notice_board',
        'port' => 3306,
    ],
    'admin' => [
        'username' => 'notice_admin',
        'password_hash' => 'PASTE_A_PASSWORD_HASH_HERE',
    ],
];
```

Environment variables take the same form: `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD`, `DB_NAME`, `DB_PORT`, `ADMIN_USERNAME`, and `ADMIN_PASSWORD_HASH`.

## Project structure

```text
├── index.php              # Public notice feed
├── admin_login.php        # Administrator authentication
├── admin_dashboard.php    # Notice management and analytics
├── edit_notice.php        # Notice editing form
├── api.php                # Protected create, update, and delete actions
├── bootstrap.php          # Sessions, CSRF helpers, validation, DB connection
├── config.php             # Safe configuration loader
├── config.example.php     # Local configuration template
├── database.sql           # Schema and sample data
├── style.css              # Responsive styles and themes
└── script.js              # Search, print, read-more, and back-to-top behavior
```

## Security notes

- Keep `config.local.php` private; it is in `.gitignore`.
- Use a unique, strong admin password and store only its PHP password hash.
- Serve the production site over HTTPS and use a least-privileged database user.
- The application validates write requests on the server and requires a logged-in session plus a CSRF token.

## Contributing

Issues and pull requests are welcome. For UI changes, please check both the light and dark themes and test a narrow mobile viewport.
