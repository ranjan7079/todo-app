# ✅ Todo App (Laravel)

A simple **Task Management Application** built with Laravel.  
This app allows users to create, update, delete, and filter tasks by their status.  

---

## 📌 Description
This project includes manual registration and seeding processes after the initial setup. Once the project is running:

1. Perform manual registration or modify the seeder file as needed.
2. After registration or seeder update, log in to the system.
3. Once logged in, the task navbar appears.
4. Click on the task navbar to access and manage tasks.

---

## 🚀 Features

- ➕ Create, ✏️ Edit, 🗑 Delete tasks
- 📌 Mark task as **Completed**
- ⏰ Filter tasks:
  - All Tasks
  - Completed Tasks
  - Pending Tasks
  - Overdue Tasks
  - Next 7 Days
- 👤 User-specific tasks (tasks are linked with logged-in user)
- 📊 Dashboard counts for Completed, Pending, and Overdue tasks
- 📅 Scheduled command to automatically mark overdue tasks

---

## ⚙️ Setup Instructions

1. **Clone the repository**
   ```bash
   git clone https://github.com/ranjan7079/todo-app.git
   cd todo-app

2. Install dependencies

composer install
composer update
npm install && npm run dev


3. Create .env file

cp .env.example .env


4. Setup database in .env and run migrations

php artisan migrate


5. Start the development server

php artisan serve


## Admin / User Credentials

You can either:

Manually register via the UI
or

Seed a default admin user in DatabaseSeeder.php

## Usage

Register or log in with your credentials
Create, edit, and delete tasks with deadlines
Mark tasks as completed via the task list
Filter tasks by status using the dropdown filters
View task status distribution on the dashboard chart

## Task Filtering

Supports filtering tasks by status query parameter:
All tasks
Completed tasks
Pending tasks → (not completed, due date today or later)
Overdue tasks → (not completed, due date passed)
Next 7 Days → (due date between today and +7 days)
Example URL:
/tasks?status=overdue

## Dashboard Chart

The dashboard shows a dynamic bar chart using Chart.js representing the count of tasks by status:
Completed
Pending
Overdue
The chart updates based on the authenticated user's tasks and displays counts in real-time when the page is refreshed.

## Scheduled Commands
Laravel's scheduler runs a daily command to update task statuses (mark tasks as overdue if needed).
Run manually:
php artisan tasks:update-status

Run scheduler:
php artisan schedule:run

# Demo Video
video link: https://www.awesomescreenshot.com/video/44055092?key=958f615cd1c16a65896c168bb045ee61

# Tech Stack
Laravel 9+
PHP 8+
MySQL
Bootstrap 5
Blade Templates
Chart.js



<!-- ============================================================================ -->

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


