# CareerConnect — Smart Campus Placement & Internship Management System

### *A Full-Stack Laravel Platform for Campus Recruitment, Internship Management, Student Career Development, and Institutional Placement Analytics*

\<p align="center">   \<img src="[https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php\&logoColor=white)" alt="PHP"/>   \<img src="[https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel\&logoColor=white)" alt="Laravel"/>   \<img src="[https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql\&logoColor=white)" alt="MySQL"/>   \<img src="[https://img.shields.io/badge/Blade-Templates-FF2D20?logo=laravel&logoColor=white](https://img.shields.io/badge/Blade-Templates-FF2D20?logo=laravel\&logoColor=white)" alt="Blade"/>   \<img src="[https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?logo=tailwindcss&logoColor=white](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?logo=tailwindcss\&logoColor=white)" alt="Tailwind CSS"/>   \<img src="[https://img.shields.io/badge/Vite-7-646CFF?logo=vite&logoColor=white](https://img.shields.io/badge/Vite-7-646CFF?logo=vite\&logoColor=white)" alt="Vite"/>   \<img src="[https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?logo=javascript&logoColor=black](https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?logo=javascript\&logoColor=black)" alt="JavaScript"/>   \<img src="[https://img.shields.io/badge/Testing-PHPUnit_12-366488?logo=php&logoColor=white](https://img.shields.io/badge/Testing-PHPUnit_12-366488?logo=php\&logoColor=white)" alt="PHPUnit"/>   \<img src="[https://img.shields.io/badge/Platform-Web_Application-2563EB](https://img.shields.io/badge/Platform-Web_Application-2563EB)" alt="Platform"/> \</p>

---

## 🌐 Project Links & Overview

| Resource                      | Link                                                           |
| ----------------------------- | -------------------------------------------------------------- |
| 💻 GitHub Repository          | [https://github.com/atharvkavitake/CareerConnect.git](https://github.com/atharvkavitake/CareerConnect.git)                       |
| 🌐 Local Application          | [http://127.0.0.1:8000](http://127.0.0.1:8000)                 |
| 📘 Laravel Documentation      | [https://laravel.com/docs/13.x](https://laravel.com/docs/13.x) |
| 🎨 Tailwind CSS Documentation | [https://tailwindcss.com/docs](https://tailwindcss.com/docs)   |
| ⚡ Vite Documentation          | [https://vite.dev/guide/](https://vite.dev/guide/)             |

**Deployment Architecture:** Laravel Application + MySQL Database + Blade Frontend + Vite Asset Pipeline.

> **Note:** CareerConnect is configured for local development using Windows 11, XAMPP, PHP, Composer, Node.js and MySQL. A public production deployment can be configured separately.

---

## 🌟 Executive Summary & Motivation

Campus placement and internship management often involve multiple stakeholders, including students, recruiters, placement officers and administrators.

Traditional placement processes frequently rely on spreadsheets, emails and disconnected systems. This can make it difficult to manage student profiles, job applications, recruitment activities, interviews, placement drives and offer tracking in one centralized location.

**CareerConnect** addresses these challenges through a centralized, role-based campus placement management platform.

The application provides:

1. **Student Career Management:** Students can manage their profiles, academic information, technical skills, resumes and career opportunities.
2. **Recruitment Management:** Recruiters can manage company profiles, publish jobs and internships, review applicants and conduct recruitment workflows.
3. **Placement Administration:** Placement officers can verify companies, coordinate placement drives, monitor applications and generate institutional reports.
4. **Centralized Administration:** Super administrators can manage users, roles, companies, master data and system activities.
5. **Recruitment Lifecycle Management:** Manage applications, shortlisting, interviews, feedback and job offers.
6. **Modern User Experience:** Responsive dashboards with Light Mode and Dark Mode support.

---

## 🏗️ System Architecture

CareerConnect follows Laravel's MVC architecture, with Blade-based frontend rendering and MySQL persistence.

```mermaid
flowchart TD
    User([Users])

    User --> Student[Student]
    User --> Recruiter[Recruiter]
    User --> Officer[Placement Officer]
    User --> Admin[Super Admin]

    Student --> UI[Laravel Blade Interface]
    Recruiter --> UI
    Officer --> UI
    Admin --> UI

    UI --> Routes[Laravel Routes]
    Routes --> Auth[Authentication & Authorization]
    Auth --> Controllers[Role-Based Controllers]

    Controllers --> Services[Application Business Logic]
    Services --> Models[Eloquent Models]
    Models --> DB[(MySQL Database)]

    Controllers --> Storage[Private File Storage]
    Controllers --> Reports[Reports & Analytics]

    UI --> Themes[Light & Dark Theme System]
    Themes --> Responsive[Responsive Interface]
```

### Application Architecture

| Layer            | Technology                   | Responsibility                             |
| ---------------- | ---------------------------- | ------------------------------------------ |
| Presentation     | Blade, HTML, CSS, JavaScript | User interface and interactions            |
| Styling          | Tailwind CSS v4              | Responsive styling and design system       |
| Asset Management | Vite 7                       | Frontend asset compilation                 |
| Application      | Laravel 13                   | Business logic and application workflows   |
| Authentication   | Laravel Authentication       | Login, registration and session management |
| Authorization    | Role-Based Access Control    | Role-specific access restrictions          |
| ORM              | Eloquent ORM                 | Database models and relationships          |
| Database         | MySQL                        | Persistent application data                |
| File Storage     | Laravel Private Storage      | Resume and document management             |
| Testing          | PHPUnit 12                   | Automated application testing              |

---

## 👥 User Roles & Dashboards

CareerConnect supports four major user roles with separate dashboards and permissions.

### 1. 🎓 Student Dashboard

**Dashboard URL:** `/dashboard/student`

Students can manage their academic profiles and explore employment opportunities.

**Features:**

- Student registration and authentication
- Personal profile management
- Academic information management
- Technical skills management
- Resume upload and download
- Browse available jobs
- Search and filter job listings
- Browse internships
- Apply for jobs and internships
- Track application status
- Register for placement drives
- View scheduled interviews
- View interview feedback
- Receive and manage job offers
- Notifications
- Profile completion tracking

### 2. 🏢 Recruiter Dashboard

**Dashboard URL:** `/dashboard/recruiter`

Recruiters can manage recruitment activities and interact with student applicants.

**Features:**

- Recruiter authentication
- Company profile management
- Company logo management
- Job posting and management
- Internship posting and management
- Job eligibility criteria
- View student applications
- Review student profiles and resumes
- Shortlist candidates
- Reject applications
- Update application status
- Schedule interviews
- Manage interview feedback
- Create and manage offers
- Recruitment activity overview

### 3. 🏫 Placement Officer Dashboard

**Dashboard URL:** `/dashboard/placement-officer`

Placement officers can coordinate institutional placement activities.

**Features:**

- Student directory
- Student eligibility management
- Company verification
- Company management
- Job moderation
- Placement drive management
- Student drive registrations
- Application monitoring
- Interview tracking
- Offer monitoring
- Placement analytics
- Institutional placement reports
- CSV, Excel and PDF report support

### 4. ⚙️ Super Admin Dashboard

**Dashboard URL:** `/dashboard/admin`

Super administrators have centralized control over the platform.

**Features:**

- User management
- Student management
- Recruiter management
- Placement officer management
- Role management
- Company governance
- Job management
- Internship management
- Master data management
- System settings
- Activity and audit logs
- System reports
- Platform-wide administration

---

## 🚀 Core Features & Modules

### 1. Authentication & Authorization

- User registration
- Login and logout
- Password reset
- Email verification
- Role-based dashboard redirection
- Protected application routes
- Role-based authorization

### 2. Student Profile Management

- Personal details
- Contact information
- College details
- Academic qualifications
- Graduation year
- CGPA
- Technical skills
- Resume management
- Profile completion

### 3. Company Management

- Company registration and profiles
- Company descriptions
- Industry classification
- Company location
- Website and contact details
- Company logo
- Verification workflow

### 4. Job Management

- Create job listings
- Edit and delete jobs
- Publish and close jobs
- Job descriptions
- Required skills
- Eligibility criteria
- Salary information
- Employment type
- Job location
- Application deadlines

### 5. Internship Management

- Create internships
- Edit internship details
- Internship duration
- Stipend information
- Required skills
- Eligibility requirements
- Location
- Application deadlines
- Internship application management

### 6. Application Management

- Apply for jobs
- Apply for internships
- Prevent duplicate applications
- Track application status
- Recruiter application review
- Candidate shortlisting
- Application rejection
- Application withdrawal

### 7. Placement Drive Management

- Create placement drives
- Manage registration deadlines
- Configure eligibility criteria
- Student registration
- Track drive participants
- Monitor placement drive activities

### 8. Interview Management

- Schedule interviews
- Manage interview rounds
- Interview date and time
- Interview mode
- Meeting details
- Interview status
- Recruiter feedback

### 9. Offer Management

- Create job offers
- Manage salary packages
- Joining dates
- Offer expiry dates
- Accept or decline offers
- Track offer status

### 10. Notifications

- Application notifications
- Shortlisting notifications
- Interview notifications
- Offer notifications
- Placement drive announcements
- Read/unread notification status

### 11. Reports & Analytics

- Student placement reports
- Company reports
- Job and internship reports
- Application reports
- Interview reports
- Offer reports
- Placement statistics
- Export support

---

## 🎨 Modern UI/UX & Theme System

CareerConnect includes a modern SaaS-inspired interface designed for usability and accessibility.

### Light Mode

- Clean white backgrounds
- Professional blue accents
- Readable typography
- Subtle borders and shadows
- Modern dashboard cards

### Dark Mode

- Dark dashboard backgrounds
- Dark sidebar and cards
- High-contrast typography
- Consistent accent colors
- Comfortable low-light experience

### UI Features

- Responsive navigation
- Collapsible dashboard sidebar
- Modern dashboard cards
- Professional data tables
- Reusable UI components
- Form validation messages
- Status badges
- Search and filtering interfaces
- Smooth transitions
- Mobile-friendly layouts

The selected theme is designed to persist across page navigation and browser refreshes.

---

## 📊 Dashboard Analytics

CareerConnect provides role-specific dashboard statistics.

| Dashboard         | Key Statistics                                                 |
| ----------------- | -------------------------------------------------------------- |
| Student           | Applications, shortlisted applications, interviews and offers  |
| Recruiter         | Jobs, internships, applicants and shortlisted candidates       |
| Placement Officer | Students, companies, placement drives and placement statistics |
| Super Admin       | Users, recruiters, companies, jobs and platform activity       |

Dashboard statistics should be calculated from actual database records rather than hardcoded values.

---

## 💻 Tech Stack & Engineering Decisions

### Backend

- **Language:** PHP 8.3+
- **Framework:** Laravel 13
- **Architecture:** Model-View-Controller (MVC)
- **ORM:** Eloquent ORM
- **Authentication:** Laravel authentication and session management
- **Authorization:** Role-based access control

### Frontend

- **Templating:** Laravel Blade
- **Languages:** HTML5, CSS3, JavaScript ES6+
- **Styling:** Tailwind CSS v4
- **Asset Bundler:** Vite 7
- **Interface:** Responsive SaaS-style dashboard
- **Themes:** Light Mode and Dark Mode

### Database

- **Database:** MySQL
- **Database Management:** phpMyAdmin
- **ORM:** Laravel Eloquent
- **Relationships:** Foreign keys and model relationships

### Development Tools

- XAMPP
- Visual Studio Code
- Composer
- Node.js
- npm
- Git
- GitHub

### Testing

- PHPUnit 12
- Laravel automated testing
- Isolated SQLite in-memory test environment

---

## 🚀 Quick Start & Local Setup

### Prerequisites

Install the following software before running CareerConnect:

| Software | Requirement               |
| -------- | ------------------------- |
| Windows  | Windows 10/11             |
| XAMPP    | PHP 8.3+ and MySQL        |
| PHP      | 8.3+                      |
| Composer | Latest compatible version |
| Node.js  | Compatible with Vite 7    |
| npm      | Installed with Node.js    |
| Git      | Latest version            |
| VS Code  | Recommended editor        |

### 1. Clone the Repository

```powershell
git clone https://github.com/YOUR_USERNAME/CareerConnect.git

cd CareerConnect
```

Replace `YOUR_USERNAME` with your GitHub username.

### 2. Start XAMPP

1. Open XAMPP Control Panel.
2. Start MySQL.
3. Start Apache if you want to use phpMyAdmin.
4. Open:

[http://localhost/phpmyadmin](http://localhost/phpmyadmin)

### 3. Create the Database

Create a new MySQL database named:

```text
careerconnect
```

Recommended collation:

```text
utf8mb4_unicode_ci
```

### 4. Install PHP Dependencies

```powershell
composer install
```

### 5. Install Frontend Dependencies

```powershell
npm install
```

### 6. Configure Environment Variables

Copy `.env.example` to `.env` if `.env` does not exist.

```powershell
Copy-Item .env.example .env
```

Generate the Laravel application key:

```powershell
php artisan key:generate
```

**Important:** If you already have a configured `.env` and application key, preserve them instead of overwriting them.

### 7. Configure MySQL Connection

Open `.env` and configure:

```env
APP_NAME=CareerConnect
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=careerconnect
DB_USERNAME=root
DB_PASSWORD=
```

Adjust the database username and password according to your XAMPP configuration.

### 8. Clear Laravel Configuration Cache

```powershell
php artisan config:clear
```

### 9. Run Database Migrations

```powershell
php artisan migrate
```

### 10. Run Database Seeders

```powershell
php artisan db:seed
```

The project's seeders may include:

- RoleSeeder
- SkillSeeder
- MasterDataSeeder
- DemoDataSeeder

Run only seeders that exist in your checked-out project.

> **Database Safety:** If you are connecting to an existing CareerConnect database, take a backup first. Never use `php artisan migrate:fresh` or `php artisan db:wipe` on a database containing important data. Do not modify the separate `hr_management` database.

### 11. Build Frontend Assets

```powershell
npm run build
```

### 12. Start Laravel Development Server

```powershell
php artisan serve
```

### 13. Open CareerConnect

Visit:

[http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 👤 Development Demo Accounts

When the development `DemoDataSeeder` is executed, sample accounts are intended to be available for testing.

| Role              | Demo Email                         |
| ----------------- | ---------------------------------- |
| Student           | `aarav.student@careerconnect.test` |
| Student           | `meera.student@careerconnect.test` |
| Recruiter         | `recruiter@technova.test`          |
| Recruiter         | `recruiter@datapulse.test`         |
| Placement Officer | `officer@careerconnect.test`       |

**Demo Password:** Check `database/seeders/DemoDataSeeder.php` for the configured local development password.

These are development demo accounts, not production credentials.

Super Admin accounts are not publicly registerable. Use the project's authorized local-only provisioning process if `LocalSuperAdminSeeder` is included.

---

## 🧪 Automated Testing

CareerConnect uses PHPUnit 12 for automated testing.

Run the test suite:

```powershell
php artisan test
```

The project is configured to use an isolated in-memory SQLite test database through `phpunit.xml`, so tests are intended to run separately from your local MySQL database.

### Testing Areas

- Authentication
- User registration and login
- Role-based access
- Dashboard access
- Student profile management
- Resume management
- Company management
- Job management
- Internship management
- Application workflows
- Placement drives
- Interview management
- Offer management
- Notifications
- Administrative workflows

> Actual test coverage depends on the test cases present in the repository. Run the test suite to verify the current implementation.

---

## 📂 Project Structure

The following is a high-level overview of the Laravel application structure.

```text
CareerConnect/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   ├── Student/
│   │   │   ├── Recruiter/
│   │   │   ├── PlacementOfficer/
│   │   │   └── Admin/
│   │   │
│   │   ├── Middleware/
│   │   └── Requests/
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Company.php
│   │   ├── Job.php
│   │   ├── Application.php
│   │   ├── Internship.php
│   │   ├── PlacementDrive.php
│   │   ├── Interview.php
│   │   ├── Offer.php
│   │   └── Notification.php
│   │
│   └── Providers/
│
├── bootstrap/
│   └── app.php
│
├── config/
│
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── RoleSeeder.php
│       ├── SkillSeeder.php
│       ├── MasterDataSeeder.php
│       └── DemoDataSeeder.php
│
├── public/
│   ├── build/
│   ├── images/
│   └── index.php
│
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── auth/
│       ├── layouts/
│       ├── components/
│       ├── student/
│       ├── recruiter/
│       ├── placement-officer/
│       ├── admin/
│       └── welcome.blade.php
│
├── routes/
│   ├── web.php
│   └── console.php
│
├── storage/
│   ├── app/
│   │   └── private/
│   ├── framework/
│   └── logs/
│
├── tests/
│   ├── Feature/
│   └── Unit/
│
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── phpunit.xml
├── vite.config.js
└── README.md
```

> This is a representative structure. The exact files and directories may differ depending on the current project implementation.

---

## 🔐 Security & Data Protection

CareerConnect follows important application security practices.

- Authentication-protected routes
- Role-based access control
- Server-side form validation
- Password hashing
- CSRF protection
- Eloquent ORM database interactions
- Private resume storage
- Authorized file download endpoints
- Environment-based configuration

### Important Repository Security Rules

Never commit:

- `.env` files
- Database passwords
- Application secret keys
- API credentials
- Private student resumes
- Personal student records
- Private uploaded documents
- Production database backups

The `.env.example` file should contain only safe placeholder configuration.

---

## 🛠️ Troubleshooting

### 1. MySQL Connection Refused

**Error:**

```text
SQLSTATE[HY000] [2002] Connection refused
```

**Solution:**

- Open XAMPP Control Panel.
- Start MySQL.
- Check the configured port.
- Verify the database name and credentials in `.env`.

### 2. Vite Manifest Not Found

**Error:**

```text
Vite manifest not found
```

**Solution:**

```powershell
npm install
npm run build
```

### 3. Composer Dependency Error

**Solution:**

```powershell
composer install
```

Verify that your PHP CLI version satisfies the project's PHP requirements.

### 4. Application Key Missing

**Solution:**

```powershell
php artisan key:generate
```

Do not regenerate the key for an existing application without understanding the impact on encrypted data and sessions.

### 5. Route or Configuration Cache Issues

**Solution:**

```powershell
php artisan optimize:clear
```

### 6. Database Migration Issues

**Solution:**

Check:

- MySQL is running.
- Database `careerconnect` exists.
- `.env` credentials are correct.
- Required migrations are present.
- Existing migration history is consistent.

Do not run `migrate:fresh` to resolve migration errors on a database containing important data.

### 7. Resume Download Issues

CareerConnect uses private file storage for sensitive student documents.

Verify that:

- The file exists in private storage.
- The application has appropriate storage permissions.
- The authenticated user has permission to access the document.
- The file download controller uses the correct storage disk.

---

## 🚀 Future Enhancements

Potential future improvements include:

- Email and SMS notifications
- Advanced student-job recommendation engine
- AI-powered resume analysis
- Automated resume screening
- Advanced recruitment analytics
- Interview calendar integration
- Real-time notifications
- Advanced placement prediction
- Additional reporting dashboards
- Production cloud deployment

---

## 📄 License

Add an appropriate license file to the repository before declaring the project's licensing terms.

---

## 👨‍💻 Author & Acknowledgments

**Developed by: Atharv Pradeep Kavitake**

B.Tech Artificial Intelligence and Data Science Student.

**Project:** CareerConnect – Smart Campus Placement & Internship Management System

**Core Technologies:** Laravel 13, PHP 8.3, MySQL, Blade, Tailwind CSS, JavaScript, Vite and PHPUnit.

**GitHub:** [atharvkavitake](https://github.com/atharvkavitake)

**LinkedIn:** [Connect with me](https://www.linkedin.com/in/atharv-kavitake-b30131323/)

---

\<p align="center">
&#x20; \<b>CareerConnect — Connecting Students, Recruiters and Opportunities.\</b>
\</p>

\<p align="center">
&#x20; ⭐ If you find this project interesting, consider giving the repository a star!
\</p>
