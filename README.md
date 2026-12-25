# THE WALL ESPORTS — FFWS INDIA 2027

[![Deploy to Render](https://render.com/images/deploy-to-render-button.svg)](https://render.com/deploy?repo=https://github.com/Pritam2005D/the-wall-esports-ffws-2027)

Production-style BCSL504 full-stack project built with HTML5, CSS3, JavaScript, jQuery, AJAX, JSON, CSV, PHP and MySQL.

## Local setup (XAMPP)

1. Place this folder inside `htdocs`.
2. Start Apache and MySQL.
3. Import `database.sql` in phpMyAdmin.
4. Verify database credentials in `config/db.php`.
5. Open `http://localhost/eSports web lab/index.php`.

See [DEPLOYMENT.md](DEPLOYMENT.md) for local and public hosting instructions.

For a quick built-in PHP server:

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8085 -t "C:\Users\kunda\Documents\eSports web lab"
```

## SQLite setup (VS Code extension)

The ready-to-use database is `esports.sqlite`. Open it in the VS Code SQLite Explorer.
The PHP connection in `config/db.php` automatically uses this file when it exists.

To rebuild it, import `database.sqlite.sql` using the installed SQLite extension or:

```powershell
Get-Content database.sqlite.sql -Raw | & "$env:USERPROFILE\.vscode\extensions\alexcvzz.vscode-sqlite-0.14.1\bin\sqlite-v3.26.0-win32-x86.exe" esports.sqlite
```

## Default admin login

- Username: `admin`
- Password: `admin123`

The password is stored with PHP `password_hash()`-compatible bcrypt in `database.sql`.

## Main files

- `index.php` — command center, tournament filter, settings, punch table and rulebook
- `register.php` — validated four-step squad registration
- `leaderboard.php` — standings, tie-breakers, search and rosters
- `calculator.php` — quick and 12-team calculators
- `admin/dashboard.php` — control room, status CRUD, match scoring and CSV import/export
- `api/*.php` — JSON and CSV endpoints
- `config/rulebook_config.json` — official scoring and settings configuration
- `database.sql` — complete schema and realistic seed data
