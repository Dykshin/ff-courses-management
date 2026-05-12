# Project Plan: Football Field Management System (FFMS)

**Tech Stack:** PHP 8.2, Laravel 10, MySQL 8, Docker.

This plan is divided into phases designed for sequential execution by an AI agent.

---

## Phase 1: Environment Setup (Dockerization)

**Objective:** Create a stable, containerized development environment.

- [ ] Create `docker-compose.yml` with services: `app` (PHP-FPM), `web` (Nginx), `db` (MySQL 8.0).
- [ ] Create `Dockerfile` for the Laravel application.
- [ ] Initialize a new Laravel 10 project inside the container.
- [ ] Configure `.env` for database connectivity and application settings.
- [ ] **Task for AI:** "Setup a Dockerized Laravel environment with Nginx and MySQL. Ensure the database is reachable from the app container."

---

## Phase 2: Database Schema & Models

**Objective:** Design the structural backbone of the system.

- [ ] **Migration 1: Customers.** Fields: `id, name, phone (unique), email, total_spent, notes`.
- [ ] **Migration 2: Fields.** Fields: `id, name, type (5-a-side, 7-a-side, 11-a-side), status (active, maintenance)`.
- [ ] **Migration 3: Price_Rates.** Fields: `id, field_type, day_type (weekday/weekend), start_time, end_time, hourly_rate`.
- [ ] **Migration 4: Bookings.** Fields: `id, customer_id, field_id, date, start_time, end_time, total_price, status (pending, confirmed, paid, completed, cancelled)`.
- [ ] **Models:** Define relationships (e.g., `Customer hasMany Bookings`, `Field hasMany Bookings`).
- [ ] **Task for AI:** "Generate migrations and models for Customers, Fields, PriceRates, and Bookings with proper foreign key constraints."

---

## Phase 3: Core Logic - The Pricing Engine

**Objective:** Implement the logic to calculate booking costs dynamically.

- [ ] Create a `PricingService`.
- [ ] Logic: Input `field_id`, `date`, `start_time`, `end_time`.
- [ ] Logic: Determine if the date is a weekend or weekday.
- [ ] Logic: Query `price_rates` table to find matching slots and calculate the total (handle bookings that span across two different price slots).
- [ ] **Task for AI:** "Create a Service class in Laravel that calculates the total price of a booking based on the day of the week and specific hour-based price rates."

---

## Phase 4: Core Logic - Booking & Conflict Validation

**Objective:** Prevent double-booking of fields.

- [ ] Create a `BookingService`.
- [ ] Implement `isFieldAvailable($field_id, $date, $start, $end)` method.
- [ ] **SQL Logic:** Check if any existing booking exists where `field_id = X` AND `date = Y` AND `(start_time < new_end_time AND end_time > new_start_time)`.
- [ ] **Task for AI:** "Implement a validation logic to ensure no two bookings overlap on the same field for the same date and time."

---

## Phase 5: Backend API & Controllers (Admin Operations)

**Objective:** Build the management interface logic.

- [ ] **Field Management:** CRUD for football fields and maintenance status.
- [ ] **Customer Management:** CRUD for player info and booking history.
- [ ] **Booking Management:** Create bookings, update statuses (e.g., marking a booking as 'Paid').
- [ ] **Task for AI:** "Generate Resource Controllers for Fields, Customers, and Bookings. Implement search functionality for customers by phone number."

---

## Phase 6: Frontend Interface (Blade & Tailwind)

**Objective:** Create a user-friendly dashboard.

- [ ] Setup Tailwind CSS.
- [ ] **Dashboard:** Summary cards (Today's bookings, total revenue).
- [ ] **Booking Calendar:** A visual grid or list showing field availability for the current day.
- [ ] **Booking Form:** A clean form with real-time price preview (via AJAX/Livewire if possible).
- [ ] **Task for AI:** "Build a Dashboard UI using Laravel Blade and Tailwind CSS. Include a table view for today's scheduled matches."

---

## Phase 7: Seeding, Testing & Polish

**Objective:** Ensure the system is "Production-Ready" for the school environment.

- [ ] **Database Seeder:** Create default fields (Field A, B, C) and price rates (Morning vs. Evening prices).
- [ ] **Status Transitions:** Ensure revenue is only logged when status is 'Paid' or 'Completed'.
- [ ] **Task for AI:** "Create a DatabaseSeeder that populates the system with 5 fields and a standard pricing structure (Morning: $20/hr, Evening: $40/hr). Run a final test on the overlap validation."

---

## Summary of Implementation Order

1. Setup Docker -> 2. Migrations -> 3. Pricing Logic -> 4. Validation Logic -> 5. Controllers -> 6. UI -> 7. Testing.
