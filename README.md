# RAFFZ CAR 2.0 Admin Panel

An admin panel and REST API for the RAFFZ CAR 2.0 car rental service. Admins manage data through Filament, while client apps use the API.

## Features

- User, car, and booking management through the admin panel
- API registration and authentication with Laravel Sanctum
- Bookings with an optional driver and uploads of ID card (KTP) and driving license (SIM)
- Booking statuses: `pending`, `confirmed`, `paid`, and `cancelled`
- Total price computed on the server, and bookings limited to the number of units per date
- Admin panel restricted to accounts with the `admin` role
- ID card and driving license photos kept in private storage, viewable only by admins

## API Endpoints

| Method | Endpoint | Description | Token |
|---|---|---|---|
| POST | `/api/register` | Register | No |
| POST | `/api/login` | Log in | No |
| GET | `/api/cars` | Car list | No |
| POST | `/api/logout` | Log out | Yes |
| GET | `/api/profile` | User profile | Yes |
| POST | `/api/bookings` | Create a booking | Yes |
| GET | `/api/bookings/user` | Bookings of the current user | Yes |
| POST | `/api/bookings/{id}/cancel` | Cancel a pending booking | Yes |

## Tech Stack

- Laravel 11
- PHP 8.2
- Filament 3.3
- Laravel Sanctum

## Getting Started

Prerequisites: PHP 8.2 or later, Composer, and Node.js.

```bash
git clone https://github.com/rifkihariyanto25/raffzcar-admin-panel.git
cd raffzcar-admin-panel
composer install
npm install
```

Copy `.env.example` to `.env`, fill in the database connection, then continue with the commands below.

```bash
php artisan key:generate
php artisan migrate
php artisan storage:link
npm run build
php artisan serve
```

Create an account with `php artisan make:filament-user`, give it the admin role, then open `http://localhost:8000/admin`.

```bash
php artisan tinker --execute="App\Models\User::where('email', 'you@example.com')->update(['role' => 'admin']);"
```

If you have bookings from an earlier version, move their ID card and license photos out of the public folder right after updating:

```bash
php artisan dokumen:privatkan
```

Run the tests with `php artisan test tests/Feature/ApiTest.php`.

## License

Copyright (c) 2025 RAFFZ Project. All rights reserved. See [LICENSE](LICENSE). Contact: [Rifki Aditya Hariyanto](https://github.com/rifkihariyanto25).
