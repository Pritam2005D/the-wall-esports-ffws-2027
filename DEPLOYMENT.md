# Deployment Guide

## Easiest public link: Railway

1. Create a GitHub repository and upload this project folder.
2. Open Railway, choose **Deploy from GitHub repo**, and select the repository.
3. Railway detects `Dockerfile` and `railway.json` automatically.
4. Open **Variables** and set `PORT=8080` if Railway does not provide it automatically.
5. Deploy and open the generated `*.railway.app` link.

The included `esports.sqlite` database is the easiest demo setup. Use it while presenting or testing.

## Render alternative

1. Push the project to GitHub.
2. Create a new Render **Web Service** from the repository.
3. Select **Docker** as the runtime.
4. Deploy using `render.yaml` or the Dockerfile.
5. Open the generated `*.onrender.com` link.

## Option 1: Local XAMPP deployment

1. Start Apache in XAMPP.
2. Copy this project folder into `C:\xampp\htdocs\eSports web lab`.
3. Open `http://localhost/eSports%20web%20lab/index.php`.
4. Use `admin` / `admin123` for the Control Room.

The project uses `esports.sqlite` automatically on the local machine. No MySQL setup is required for local SQLite use.

## Option 2: Hostinger, InfinityFree or another PHP/MySQL host

1. Upload all project folders and files through File Manager or FTP.
2. Create a MySQL database and user in hosting control panel.
3. Import `database.sql`.
4. Set these server environment variables, or replace the defaults in `config/db.php`:

```text
DB_HOST=database-host
DB_NAME=database-name
DB_USER=database-user
DB_PASS=database-password
```

5. Upload to `public_html` or a subfolder.
6. Open:

```text
https://your-domain/index.php
https://your-domain/admin/login.php
```

## SQLite hosting alternative

Upload `esports.sqlite` and ensure the project folder is writable. `config/db.php` will select SQLite automatically whenever that file exists.

Before public deployment, change the default admin password through PHP:

```php
password_hash("your-new-password", PASSWORD_BCRYPT)
```

Update the `password_hash` value in the `admins` table.
