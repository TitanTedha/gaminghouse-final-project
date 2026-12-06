# Gaming House Management & Booking System

## Group Members

- Toribio Titan Thedanulora (25.K4.0003)
- Levy Jonathan Kristanto (25.K4.0002)
- Timoteus Manjer Kawuryan (25.K4.0006)

## Contributions of Each Member

### 1. Toribio Titan Thedanulora (NIM: 25.K4.0003)
**Role: Lead Programmer, Database Architecture & Backend Security**

- Designed and implemented the MySQL relational database schema across 6 migrations (`users`, `categories`, `stations`, `addons`, `bookings`, and `booking_addon`) along with Eloquent models and `GamingHouseSeeder`.
- Built manual session-based authentication in `AuthController` (`login`, `register`, `logout`) using `Auth::attempt()` and session regeneration.
- Implemented role-based authorization via custom `RoleMiddleware` (`role:superadmin`, `role:admin,superadmin`, `role:user`) and configured route protection in `routes/web.php` and `bootstrap/app.php`.
- Developed backend controllers (`UserManagementController`, `CategoryController`, `StationController`, `AddonController`, `User\BookingController`, and `Admin\ManageBookingController`), including transactional booking creation and anti-overlap schedule validation.

### 2. Levy Jonathan Kristanto (NIM: 25.K4.0002)
**Role: Frontend Architecture, Auth UI & Admin Master Views**

- Created the master application layout in `resources/views/layouts/app.blade.php` using Bootstrap 5 CDN with dynamic role-based navigation menus and automated flash/validation alert handling.
- Built the authentication interfaces (`auth/login.blade.php` and `auth/register.blade.php`) and the Superadmin user management views (`superadmin/users/index.blade.php`, `create.blade.php`, and `edit.blade.php`).
- Developed the full CRUD views for Admin dynamic service customization across categories (`admin/categories/*`), gaming stations (`admin/stations/*`), and add-ons (`admin/addons/*`), supporting `multipart/form-data` image uploads and storage previews.
- Prepared the project documentation in `README.md`.

### 3. Timoteus Manjer Kawuryan (NIM: 25.K4.0006)
**Role: Booking Engine UI, Admin Operations Views & QA Testing**

- Built the customer booking interfaces in `resources/views/user/bookings/` (`index.blade.php`, `create.blade.php`, and `show.blade.php`) featuring category filtering, active schedule references, and payment proof uploads.
- Implemented real-time client-side price calculation in JavaScript on the booking form to dynamically compute station hourly rates, selected add-ons, quantities, and grand totals.
- Developed the Admin booking queue and payment verification views in `resources/views/admin/bookings/` (`index.blade.php` and `show.blade.php`) with revenue statistics, status transition controls (`pending` → `confirmed` → `playing` → `completed`), and payment proof previews.
- Conducted end-to-end integration testing across all three user roles.

## Project Structure
* `app/Http/Controllers/AuthController.php` - Manual session-based login, registration, and logout handler.
* `app/Http/Controllers/Superadmin/UserManagementController.php` - Full CRUD controller for managing user accounts and roles.
* `app/Http/Controllers/Admin/` - Controllers for dynamic service customization (`CategoryController`, `StationController`, `AddonController`) and booking operations (`ManageBookingController`).
* `app/Http/Controllers/User/BookingController.php` - Customer booking controller with anti-conflict schedule validation and file upload handling.
* `app/Http/Middleware/RoleMiddleware.php` - Custom middleware enforcing role-based access control (403 Forbidden).
* `app/Models/` - Eloquent models (`User`, `Category`, `Station`, `Addon`, `Booking`) defining relationships and business logic.
* `database/migrations/` - Schema definitions for all 6 relational tables.
* `database/seeders/GamingHouseSeeder.php` - Initial data seeder for roles, categories, stations, and add-ons.
* `resources/views/` - Bootstrap 5 Blade templates organized by role (`layouts/`, `auth/`, `superadmin/`, `admin/`, `user/`).
* `routes/web.php` - Application routes grouped by authentication and role middleware.
* `README.md` - Group members, contributions, project structure, setup instructions, and test credentials.

## Instructions for Setup & Testing
1. Extract the project archive (or clone the repository) and navigate into the project directory:
   ```bash
   cd gaminghouse-final-project
   ```

2. Install PHP dependencies via Composer:
   ```bash
   composer install
   ```

3. Copy the environment configuration file and generate the application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Create an empty MySQL database named `gaminghouse_db` and configure your database credentials in `.env` (`DB_DATABASE=gaminghouse_db`, `DB_USERNAME=root`, `DB_PASSWORD=`).

5. Run database migrations with seeders and create the storage symbolic link:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

6. Start the local Laravel development server:
   ```bash
   php artisan serve
   ```
   Access `http://127.0.0.1:8000` in your browser.

7. **Authentication & Security Test:** Attempt to access `/admin/bookings` or `/user/bookings` while logged out to verify automatic redirection to `/login` (401). Log in as a `user` and try accessing `/superadmin/users` or `/admin/stations` to verify `403 Forbidden` protection.

8. **Admin Customization & Booking Flow Test:** Log in as `admin` to create or edit categories, stations (with image uploads), and add-ons. Then log in as `user` to book a station, test the anti-overlap schedule validation, and verify payment status transitions back in the `admin` panel.

## Seeded Test Accounts

| Role | Email | Password | Access Scope |
| :--- | :--- | :--- | :--- |
| **Superadmin** | `superadmin@gaminghouse.com` | `password123` 
| Full user & role management plus all Admin features |

| **Admin** | `admin@gaminghouse.com` | `password123` 
| CRUD for Categories, Stations, Add-ons, and Booking verification |

| **User** | `user@gaminghouse.com` | `password123` 
| Browse stations, create bookings with add-ons, upload payment proof |

---

