# Laravel 12 Authentication & Bootstrap 5 Admin System

<p align="center">
  <img src="https://laravel.com/img/logomark.min.svg" width="100" alt="Laravel Logo">
</p>

<p align="center">
  <strong>Laravel 12 Admin Panel with Authentication and User Management</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
</p>

<p align="center">
  A reusable Laravel application featuring authentication, role-based access control, admin dashboard, and complete user management.
</p>

---

## About The Project

**Laravel 12 Authentication & Bootstrap 5 Admin System** is a web-based administration system developed using Laravel 12 and MySQL.

The application provides a secure authentication system with two user roles: Administrator and Normal User. Administrators can manage users, control roles, and monitor application statistics through an admin dashboard.

## Features

### Authentication
- User Registration
- User Login and Logout
- Forgot Password
- Reset Password
- Email Verification Scaffolding

### Admin Dashboard
- Total Users Statistics
- Total Administrators
- Total Normal Users
- Responsive Admin Sidebar
- Dashboard Navigation

### User Management
- Create New Users
- View All Users
- Edit User Information
- Delete Users
- Search Users by Name or Email
- Pagination
- Manage User Roles

### Role-Based Access Control
- Administrator Access
- Normal User Access
- Custom Admin Middleware
- Protected Admin Routes
- Secure Role Assignment

### Security
- Password Hashing
- Form Validation
- Authentication Middleware
- Admin Route Protection
- Prevent Self-Deletion
- Protect Administrator Role

## Technologies Used

| Technology | Purpose |
|---|---|
| Laravel 12 | Backend Framework |
| PHP 8.2+ | Server-side Language |
| MySQL | Database |
| Laravel UI | Authentication Scaffolding |
| Bootstrap 5 | Frontend Framework |
| HTML5 | Markup |
| CSS3 | Styling |
| JavaScript | Client-side Functionality |
| Blade | Template Engine |
| Laravel Mail | Email Configuration |

## Installation

### 1. Clone Repository

```bash
git clone https://github.com/YOUR-USERNAME/laravel-admin.git
```

### 2. Navigate to Project

```bash
cd laravel-admin
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Configure Environment

```bash
copy .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Create Database

Create a MySQL database named:

```text
laravel_admin
```

Configure your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_admin
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Install Laravel UI

```bash
composer require laravel/ui:^4.6
```

Generate Bootstrap Authentication:

```bash
php artisan ui bootstrap --auth
```

### 8. Install Frontend Dependencies

```bash
npm install
```

### 9. Run Migrations

```bash
php artisan migrate
```

### 10. Clear Cache

```bash
php artisan optimize:clear
```

### 11. Start Development Server

```bash
php artisan serve
```

Open your browser:

**http://127.0.0.1:8000**

## Application Routes

| Route | Description |
|---|---|
| `/register` | User Registration |
| `/login` | User Login |
| `/password/reset` | Forgot Password |
| `/password/reset/{token}` | Reset Password |
| `/home` | User Dashboard |
| `/admin/dashboard` | Admin Dashboard |
| `/admin/users` | Manage Users |
| `/admin/users/create` | Create User |
| `/admin/users/{id}/edit` | Edit User |

## User Roles

| Role | Permissions |
|---|---|
| Admin | Access admin dashboard and manage users |
| User | Access normal user dashboard |

## Project Structure

```text
laravel-admin/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php
│   │   │   ├── HomeController.php
│   │   │   └── Admin/
│   │   │       └── UserController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Models/
│   └── Providers/
│
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
│   └── views/
│       ├── admin/
│       ├── auth/
│       ├── layouts/
│       └── home.blade.php
│
├── routes/
│   └── web.php
│
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## Security Configuration

Before deploying this application:

- Set `APP_DEBUG=false`.
- Configure HTTPS.
- Use a strong administrator password.
- Configure SMTP credentials securely.
- Never upload `.env` to GitHub.
- Protect admin routes using middleware.
- Back up your database regularly.

## Author

<p align="center">
  <strong>Puran Chaudhary</strong><br>
  B.Sc. CSIT Student | Laravel Developer
</p>

<p align="center">
  <a href="https://github.com/PuranChaudhary">GitHub</a> •
  <a href="https://www.linkedin.com/in/puran-chaudhary-9bb2b5235/">LinkedIn</a>
</p>

<p align="center">
  Made with ❤️ using Laravel 12
</p>

## License

This project is developed for learning and educational purposes.
