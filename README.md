## ERP Practice Project

### Description
A practice full-stack project built to work with a Laravel API and a Vue.js single-page client together. It models a small internal admin panel with user accounts, roles, and permissions — a common building block found in many back-office / ERP-style systems.

Built as a hands-on exercise for JWT-based API auth, CORS configuration, RESTful API design, TypeScript with Vue 3, and relational schema design in MySQL.

---

### Features
- CRUD for users, roles and permissions
- Dashboard charts (Chart.js)
- JWT-based API authentication
- CORS configuration
- API rate limiting

---

### Stack
- Laravel 10 / PHP 8.2
- MySQL
- Vue 3 + TypeScript
- Chart.js
- TailwindCSS
- JWT (tymon/jwt-auth)

---

### Setup

#### API (Laravel)
1. `composer install`
2. Copy `.env.example` to `.env` and fill in your local settings
3. `php artisan key:generate`
4. Comment out the permissions definition in `app/Providers/AuthServiceProvider.php`
5. Create a MySQL 8 database
6. `php artisan migrate`
7. Uncomment the permissions definition from step 4
8. `php artisan serve`

#### Web client (Vue)
1. `npm install`
2. `npm run dev`

---

### Known limitations (practice project — not production-ready)
- Authorization is currently enforced only at the "logged in" level (`auth:api`); role/permission checks are not yet applied per-endpoint.
- No automated tests beyond a basic auth smoke test.
