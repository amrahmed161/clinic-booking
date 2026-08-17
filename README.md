# Clinic Appointment Booking System

A RESTful API for managing clinic appointments, built with Laravel. Patients can browse doctors' available time slots and book appointments, while doctors can manage their schedule. The project focuses on clean architecture and reliable conflict handling — no double-booking, no unhandled server errors.

## Features

- **Role-based access** — `admin`, `doctor`, and `patient` roles via Sanctum authentication
- **Appointment booking** with server-side conflict detection (prevents double-booking a time slot)
- **Available slots lookup** per doctor, filtered to unbooked slots only
- **Appointment cancellation** with ownership authorization and automatic slot release
- **Doctor dashboard** — doctors can view only their own appointments
- **Patient dashboard** — patients can view only their own appointments
- Full **Feature Test coverage** for every endpoint, including edge cases (unauthorized access, double cancellation, conflicting bookings)

## Tech Stack

- **Framework:** Laravel 11
- **Authentication:** Laravel Sanctum (API token-based)
- **Database:** MySQL
- **Testing:** PHPUnit with SQLite in-memory database
- **Architecture:** Controller → Service → Eloquent Model (no Repository layer — see [Architecture Decisions](#architecture-decisions))

## Architecture Decisions

**Controller → Service → Eloquent Model (no Repository)**
Business logic (conflict detection, cancellation rules, authorization) lives in a dedicated `AppointmentService` class, keeping controllers thin. A Repository layer was deliberately left out — the app talks directly to Eloquent with simple, non-repetitive queries, so an extra abstraction layer would add complexity without real benefit.

**Custom Exceptions over generic errors**
Domain-specific exceptions (e.g. `AppointmentConflictException`) render their own HTTP responses (`409 Conflict`), so booking conflicts return a clear, correct status code instead of a raw `500` server error — the exact problem this project was rebuilt to solve.

**`is_booked` flag over runtime overlap calculation**
Each `Availability` slot tracks its own booking state. This avoids complex date/time overlap queries and makes conflict checks a simple, fast boolean lookup.

## API Endpoints

| Method | Endpoint | Description | Auth |
|---|---|---|---|
| `POST` | `/api/appointments` | Book an appointment | Patient |
| `DELETE` | `/api/appointments/{appointment}` | Cancel an appointment | Owner only |
| `GET` | `/api/doctors/{doctor}/available-slots` | List a doctor's unbooked slots | Any authenticated user |
| `GET` | `/api/doctors/my-appointments` | Doctor views their own appointments | Doctor |
| `GET` | `/api/my-appointments` | Patient views their own appointments | Patient |

All endpoints require a valid Sanctum token (`Authorization: Bearer {token}`) and return JSON.

## Data Model

```
User (role: admin | doctor | patient)
 └── Doctor (belongs to User)
      └── Availability (belongs to Doctor)
           └── Appointment (belongs to Availability, Doctor, and Patient/User)
```

- A **Doctor** has many **Availabilities** (open time slots) and many **Appointments**.
- An **Availability** belongs to one Doctor and has at most one **Appointment**.
- An **Appointment** links a **patient** (User), a **Doctor**, and the specific **Availability** slot booked.

## Getting Started

### Requirements
- PHP 8.2+
- Composer
- MySQL

### Installation

```bash
git clone https://github.com/amrahmed161/clinic-appointment-booking.git
cd clinic-appointment-booking
composer install
cp .env.example .env
php artisan key:generate
```

Configure your database in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinic_booking
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations and install Sanctum:

```bash
php artisan migrate
php artisan install:api
```

Start the server:

```bash
php artisan serve
```

## Running Tests

The test suite runs on an in-memory SQLite database and covers every endpoint, including conflict scenarios and authorization edge cases.

```bash
php artisan test
```

## What This Project Demonstrates

This is a rebuild of an earlier attempt at the same system, which surfaced real-world issues — a `500` error from missing service-layer logic, and database foreign key constraint errors from unvalidated booking attempts. This version was built from scratch specifically to solve those problems properly:

- Conflict states are caught *before* they hit the database, not after
- Every endpoint has a corresponding Feature Test proving the expected behavior
- Authorization is enforced at the service layer, not just the route

## Author

**Amr Ahmed**
GitHub: [@amrahmed161](https://github.com/amrahmed161)
