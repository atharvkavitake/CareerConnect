# CareerConnect — HR & Campus Placement Management System

CareerConnect is a full-stack Laravel 13 web application for managing campus placements, internships, recruiter workflows, student profiles, interviews, offers, and institutional analytics.

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Database:** MySQL (via XAMPP / phpMyAdmin)
- **Frontend:** Blade, Tailwind CSS v4, Vite 7, JavaScript
- **Testing:** PHPUnit 12 (isolated SQLite `:memory:` test suite)

## Roles & Dashboards

| Role | Dashboard URL | Access Highlights |
| --- | --- | --- |
| **Student** | `/dashboard/student` | Profile, academics, skills, PDF resume, job/internship search, applications, drives, interviews, offers |
| **Recruiter** | `/dashboard/recruiter` | Company profile & logo, jobs & internships CRUD, eligibility criteria, applicant review, interviews & feedback, offers |
| **Placement Officer** | `/dashboard/placement-officer` | Student eligibility, company verification, job moderation, placement drives, announcements, CSV/Excel/PDF reports |
| **Super Admin** | `/dashboard/admin` | User & role management, company governance, master data, system settings, audit logs, system reports |

---

## Windows 11 + XAMPP Setup Instructions

### 1. Prerequisites

- **XAMPP** installed in `D:\XAMPP` (Apache & MySQL, PHP 8.3+)
- **Composer** (`composer --version`)
- **Node.js & npm** (`node -v`, `npm -v`)

### 2. Start XAMPP & Create Database

1. Open **XAMPP Control Panel** and start **MySQL** (and Apache if using phpMyAdmin).
2. Open phpMyAdmin (`http://localhost/phpmyadmin`) and create a database named `careerconnect` (utf8mb4_unicode_ci) if it does not already exist.

### 3. Project Installation

Open PowerShell in `D:\XAMPP\htdocs\CareerConnect`:

```powershell
composer install
npm install
```

### 4. Environment Configuration

Copy `.env.example` to `.env` if `.env` does not exist yet (keep your existing `APP_KEY` if already generated):

```powershell
Copy-Item .env.example .env
D:\XAMPP\php\php.exe artisan key:generate
```

Configure MySQL connection settings in `.env`:

```env
APP_NAME=CareerConnect
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=careerconnect
DB_USERNAME=root
DB_PASSWORD=
```

> **Note:** Never commit `.env` or real credentials to Git.

### 5. Run Migrations & Seeders

```powershell
D:\XAMPP\php\php.exe artisan config:clear
D:\XAMPP\php\php.exe artisan migrate
D:\XAMPP\php\php.exe artisan db:seed
```

The seeders (`RoleSeeder`, `SkillSeeder`, `MasterDataSeeder`, `DemoDataSeeder`) are idempotent and safe to re-run.

#### Provisioning a Local Super Admin (Explicit Local-Only Seeder)

Super Admin accounts are never publicly registerable. To provision a local Super Admin for development:

1. Add temporary local credentials to your `.env` (do not commit):
   ```env
   DEV_ADMIN_EMAIL=your-local-admin@example.test
   DEV_ADMIN_PASSWORD=YourStrongLocalPassword
   ```
2. Run the local-only seeder:
   ```powershell
   D:\XAMPP\php\php.exe artisan db:seed --class=LocalSuperAdminSeeder
   ```

### 6. Build Assets & Start the Server

```powershell
npm run build
D:\XAMPP\php\php.exe artisan serve
```

Visit **http://127.0.0.1:8000** in your browser.

---

## Development Demo Accounts

When `DemoDataSeeder` is executed in local development, sample accounts are created for testing:

- **Student:** `aarav.student@careerconnect.test`, `meera.student@careerconnect.test`
- **Recruiter:** `recruiter@technova.test`, `recruiter@datapulse.test`
- **Placement Officer:** `officer@careerconnect.test`

*(See `database/seeders/DemoDataSeeder.php` for the local development demo password.)*

---

## Running Automated Tests

Automated tests run against an isolated in-memory SQLite database configured in `phpunit.xml` and will not alter your local MySQL database:

```powershell
D:\XAMPP\php\php.exe artisan test
```

---

## Troubleshooting

- **MySQL Connection Refused (`SQLSTATE[HY000] [2002]`):** Ensure MySQL is started in the XAMPP Control Panel on port `3306`.
- **Vite Manifest Not Found:** Run `npm run build` (or `npm run dev` during active frontend editing).
- **Private Resume Downloads / Avatars:** Resumes, student avatars, and company logos are stored on the private `local` disk and streamed through authorized Laravel controller endpoints (no `storage:link` required).
