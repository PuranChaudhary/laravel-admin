# Laravel 12 Authentication & Bootstrap 5 Admin System

A reusable Admin Management System built with **Laravel 12, PHP, MySQL, and Bootstrap 5**. This project provides user authentication, role-based access control, an admin dashboard, and complete user management functionality.

## Features

### Authentication
- User Registration
- User Login
- User Logout
- Forgot Password
- Reset Password
- Email Verification Scaffolding

### User Management
- View All Users
- Create New Users
- Edit User Details
- Delete Users
- Search Users by Name or Email
- Pagination
- Manage User Roles

### Role Management
The system supports two types of users:

- **Admin:** Can access the administration panel and manage users.
- **Normal User:** Can access only the normal user dashboard.

New public registrations receive the normal user role by default.

### Admin Dashboard
- Total Users Statistics
- Total Administrators
- Total Normal Users
- Admin Navigation Sidebar
- User Management Dashboard

### Security
- Authentication Middleware
- Custom Admin Middleware
- Protected Admin Routes
- Password Hashing
- Form Validation
- Prevent Admin from Deleting Their Own Account
- Prevent Admin from Removing Their Own Administrator Role

## Technologies Used

| Component | Technology |
|---|---|
| Backend | Laravel 12 |
| Language | PHP 8.2+ |
| Database | MySQL |
| Authentication | Laravel UI |
| Frontend | Bootstrap 5 |
| JavaScript | Vanilla JavaScript |
| Email | Laravel Mail |
| Authorization | Custom Role Middleware |
| Template Engine | Blade |

## Requirements

- PHP 8.2 or higher
- Composer
- MySQL
- Node.js and NPM
- Git

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/YOUR-USERNAME/laravel-admin.git
```

### 2. Go to Project Directory

```bash
cd laravel-admin
```

### 3. Install Composer Dependencies

```bash
composer install
```

### 4. Create Environment File

```bash
copy .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Create MySQL Database

Create a database named:

```text
laravel_admin
```

Update your `.env` configuration:

```env
APP_NAME="Laravel Admin"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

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

Generate authentication scaffolding:

```bash
php artisan ui bootstrap --auth
```

### 8. Install Frontend Dependencies

```bash
npm install
```

The project uses Bootstrap 5 CDN for its interface.

### 9. Run Database Migrations

```bash
php artisan migrate
```

### 10. Clear Application Cache

```bash
php artisan optimize:clear
```

### 11. Start Laravel Development Server

```bash
php artisan serve
```

Open your browser:

```text
http://127.0.0.1:8000
```

## Application Routes

| URL | Description |
|---|---|
| `/register` | User Registration |
| `/login` | User Login |
| `/password/reset` | Forgot Password |
| `/password/reset/{token}` | Reset Password |
| `/logout` | User Logout |
| `/home` | User Dashboard |
| `/admin/dashboard` | Admin Dashboard |
| `/admin/users` | Manage Users |
| `/admin/users/create` | Create New User |
| `/admin/users/{id}/edit` | Edit User |

## Email Configuration

Configure Gmail SMTP in your `.env` file for password recovery emails.

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-google-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

Use a Google App Password instead of your normal Gmail password.

Clear the configuration cache:

```bash
php artisan config:clear
```

## Create First Administrator

Run Laravel Tinker:

```bash
php artisan tinker
```

Create an administrator account:

```php
$user = new App\Models\User();
$user->name = 'Administrator';
$user->email = 'admin@example.com';
$user->password = bcrypt('Admin@12345');
$user->role = 'admin';
$user->save();
```

Exit Tinker:

```php
exit
```

**Security:** Change the sample administrator password immediately.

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
│   │
│   ├── Models/
│   │   └── User.php
│   │
│   └── Providers/
│       └── AppServiceProvider.php
│
├── bootstrap/
│   └── app.php
│
├── database/
│   └── migrations/
│
├── resources/
│   └── views/
│       ├── layouts/
│       ├── auth/
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   └── users/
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

## Production Security Checklist

Before deploying:

- Set `APP_DEBUG=false`.
- Use HTTPS.
- Configure working SMTP credentials.
- Use a strong administrator password.
- Protect administrator role changes.
- Restrict admin access through middleware.
- Never expose database credentials.
- Back up the database regularly.

## Author

**Puran Chaudhary**

B.Sc. CSIT Student | Laravel Developer

- GitHub: https://github.com/PuranChaudhary
- LinkedIn: https://www.linkedin.com/in/puran-chaudhary-9bb2b5235/
- Location: Dang, Nepal

## License

This project is developed for learning and educational purposes.
