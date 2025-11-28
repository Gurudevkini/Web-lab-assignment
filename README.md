# Local Development Guide for "Simple Registration"

This small project includes:
- `index.html` — a form that POSTS to `display.php`
- `display.php` — shows submitted `name` and `email` (now escaped to prevent XSS)
- `run_display.php` — a small CLI helper that simulates POST for testing

## How to get a localhost link and test this locally

### Option A — Run with PHP built-in server (recommended)
1. Install PHP for Windows:
   - With Chocolatey (recommended):
     ```powershell
     choco install php
     ```
   - Or download/installer from https://windows.php.net and follow the installer.

2. Start server from the project folder (PowerShell):

```powershell
Set-Location 'E:\web 2'
php -S localhost:8000
```

3. Open the form in your browser:
- http://localhost:8000/index.html

Submit the form and `display.php` will show your input.

Test with PowerShell (POST w/out browser):

```powershell
Invoke-RestMethod -Uri 'http://localhost:8000/display.php' -Method Post -Body @{ name='Jane Doe'; email='jane@example.com' }
```

Or with curl:

```powershell
curl -X POST -d "name=Jane%20Doe&email=jane@example.com" http://localhost:8000/display.php
```

### Option B — Use Docker (if installed)
1. Run this to start a PHP Apache container mapping port 8000 to 80 and the folder to /var/www/html:

```powershell
docker run -d -p 8000:80 -v "E:\web 2:/var/www/html" --name phpdev php:8.2-apache
```

2. Visit: http://localhost:8000/index.html

3. Stop container when done:

```powershell
docker stop phpdev; docker rm phpdev
```

### Option C — Quick CLI test (no server)
If PHP is installed you can run:

```powershell
php run_display.php
```

This will output the HTML that `display.php` would render for a mock name/email.

---

## Tips & Troubleshooting
- If `php` is not recognized, install PHP using Chocolatey or the official installer.
- If spaces in the path cause issues with Docker volume mounting, use a path without spaces or map a subfolder without spaces.
- To validate email server-side, add `filter_var($email, FILTER_VALIDATE_EMAIL)` to `display.php`.

If you want, I can add a short `docker-compose.yml` that exposes the app with a stable port, or add server-side validation in `display.php` — tell me what you prefer.