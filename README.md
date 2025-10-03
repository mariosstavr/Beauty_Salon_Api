Laravel Appointment Booking API

This is a Laravel-based backend project for managing appointments with specialists and services. It provides API endpoints for user registration, login, listing specialists/services, booking appointments, and canceling appointments.

Features

* User Registration & Login (with Laravel Sanctum token authentication)
* List Specialists
* List Services
* View available slots for specialists/services
* Book an appointment
* Cancel an appointment

Requirements

* PHP 8.0 or higher
* Composer
* SQLite (no separate DB server required)
* Laravel 10.x
* Postman (for API testing)

Setup Instructions (SQLite)

1. Clone or extract project

unzip the project folder


2. Install dependencies

"bash"
composer install


5. Generate application key

```bash
php artisan key:generate
```

6. Run migrations and seeders

```bash
php artisan migrate --seed
```

This will create the necessary tables and seed initial specialists, services, and appointments.

7. Run the development server

```bash
php artisan serve
```

The API will be accessible at `http://localhost:8000`.

---

API Endpoints

Authentication

* POST `/api/register` – Register a new user
* POST `/api/login` – Login user and get access token

Specialists

* GET `/api/specialists` – List all specialists

Services

* GET `/api/services` – List all services

Appointments

* POST `/api/book` – Book an appointment
* DELETE `/api/cancel/{id}` – Cancel an appointment

Note: Use the Bearer token received from login in the Authorization header for protected endpoints.



Postman Testing

You can import the included `POSTMAN_TESTS.json` to test all endpoints.


Notes

* All appointments are checked for overlapping slots before booking.
* Default working hours: 09:00 - 17:00.
* Appointment duration depends on the selected service.


Author

Marios Stavropoulos
