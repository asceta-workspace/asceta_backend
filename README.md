# ASCETA API & Admin Dashboard

This project serves as the backend API and administrative dashboard for the ASCETA platform. It is built using **Laravel 12** and utilizes **FilamentPHP** for a robust admin interface.

## 🛠 Technologies

- **Framework**: [Laravel 12](https://laravel.com) (PHP 8.4)
- **Admin Panel**: [FilamentPHP v4.6](https://filamentphp.com)
- **Authentication**: Laravel Sanctum (API) & Filament Shield (Admin Roles)
- **Database**: MySQL
- **Frontend Tools**: Vite, TailwindCSS (for Admin Panel resources)

## ✅ Prerequisites

Before you begin, ensure you have the following installed:

1.  **[Laravel Herd](https://herd.laravel.com)**: For a one-click PHP and Node.js development environment.
2.  **[TablePlus](https://tableplus.com)**: For managing your MySQL database.
3.  **Git**: To clone the repository.
4.  **Composer**: PHP Dependency Manager (Included in Herd).
5.  **Node.js & NPM**: (Included in Herd).

## 🚀 Local Development Setup

Follow these steps to get the project running locally.

### 1. Clone the Repository

```bash
git clone <repository-url>
cd asceta-api
```

*(If you are using Laravel Herd, ensure you clone this into your `~/Herd` directory, e.g., `~/Herd/asceta-api`)*.

### 2. Install Dependencies

Install PHP and Node.js dependencies:

```bash
composer install
npm install
npm run build
```

### 3. Environment Configuration

Copy the example environment file and configure it:

```bash
cp .env.example .env
```

Open the `.env` file and update your database credentials. If you are using **Laravel Herd**, the default settings often work, but ensure the database name matches what you create in the next step.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=asceta_api  # or whatever name you prefer
DB_USERNAME=root        # Default for local Herd/MySQL often has user 'root' and empty password
DB_PASSWORD=
```

### 4. Database Setup (TablePlus)

1.  Open **TablePlus**.
2.  Create a new connection to your local MySQL server (Host: `127.0.0.1`, Port: `3306`, User: `root`, Password: `` empty or `root` depending on your setup).
3.  Create a new empty database named `asceta_api` (or whatever you set in `.env`).
4.  Run migrations and seed the database:

```bash
php artisan key:generate
php artisan migrate --seed
```

The `--seed` command will populate the database with default roles, permissions, and an admin user.

### 5. Accessing the Application

If you are using **Laravel Herd**, the site is automatically served at:

- **URL**: [http://asceta-api.test](http://asceta-api.test)

If not using Herd, run:
```bash
php artisan serve
```
And access it at `http://localhost:8000`.

## 🖥 Admin Dashboard

The project includes a Filament admin panel.

- **URL**: [http://asceta-api.test/admin](http://asceta-api.test/admin) (or redirects from home)
- **Default Login**:
    - **Email**: `admin@asceta.edu.ng`
    - **Password**: `Asceta@111`
- **Other Users** (from Seeder):
    - **Student**: `student@test.com` / `password`
    - **Lecturer**: `lecturer@test.com` / `password`

## 🔗 Consuming the API

The API is accessible at `http://asceta-api.test/api`.

### Headers
Ensure you send the following headers with your requests:
- `Accept: application/json`
- `Content-Type: application/json`

### Key Endpoints

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| **Auth** | | |
| `POST` | `/api/auth/login` | Login user |
| `POST` | `/api/auth/register` | Register new user |
| `GET` | `/api/auth/me` | Get current user profile (Requires Bearer Token) |
| **News & Events** | | |
| `GET` | `/api/news` | List all news |
| `GET` | `/api/events` | List all events |
| **Admissions** | | |
| `POST` | `/api/admission/apply` | Submit admission form |
| `POST` | `/api/nce/apply` | Submit NCE application |

### Authentication

This API uses **Laravel Sanctum**. After login, you will receive a token. Use this token in the `Authorization` header for protected routes:

```http
Authorization: Bearer <your-token-here>
```