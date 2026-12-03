# Parkside

Parkside lets drivers reserve parking and use a QR pass at the gate. Attendants check drivers in and out, and administrators manage lots and spaces. The app estimates the fee at checkout; it does not process payments.

## Screenshots

| Home | Parking dashboard |
| --- | --- |
| ![Parkside home page](screenshots/home.png) | ![Parkside parking dashboard](screenshots/dashboard.png) |

## Stack

Laravel 13, PHP 8.3+, Blade, SQLite, Tailwind CSS, Vite, ZXing, and QR Code.

## Run locally

Requirements: PHP 8.3+ with `pdo_sqlite` enabled, Composer, Node.js, and npm.

In PowerShell, from this project folder:

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
if (!(Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite | Out-Null }
php artisan migrate --seed
npm install
npm run build
php artisan serve --port=8003
```

Open `http://127.0.0.1:8003`. Seeded admin, attendant, and driver accounts use the default demo password `password`. These are for local testing only—change `DEMO_PASSWORD` before creating accounts for any public deployment.

Camera scanning works on `localhost`; a deployed site needs HTTPS and camera permission. Run the test suite with `php artisan test`.
