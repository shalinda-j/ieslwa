# IESL WA - Professional Institution Management System

## Project Overview

This is a comprehensive professional institution management system inspired by the Institution of Engineers, Sri Lanka (IESL). Built with Laravel framework, it provides complete member management, event management, and content management capabilities.

## Technology Stack

- **Framework:** Laravel 11.x
- **PHP:** 8.2.12
- **Database:** MySQL 8.0+
- **Frontend:** Bootstrap 5, Alpine.js, Blade Templates
- **Authentication:** Laravel Breeze + Sanctum
- **Permissions:** Spatie Laravel Permission
- **Image Processing:** Intervention Image

## Installed Packages

- `laravel/sanctum` - API authentication
- `spatie/laravel-permission` - Role-based access control
- `intervention/image` - Image manipulation
- `laravel/breeze` - Authentication scaffolding

## Project Structure

```
iesl-project/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Frontend/     # Frontend controllers
│   │   │   └── Admin/        # Admin panel controllers
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/               # Eloquent models
│   └── Services/             # Business logic services
├── database/
│   ├── migrations/           # Database migrations
│   ├── seeders/              # Database seeders
│   └── factories/            # Model factories
├── resources/
│   ├── views/
│   │   ├── frontend/         # Frontend views
│   │   └── admin/            # Admin panel views
│   ├── css/                  # Stylesheets
│   └── js/                   # JavaScript files
├── routes/
│   ├── web.php               # Web routes
│   ├── admin.php             # Admin routes
│   └── api.php               # API routes
└── public/                   # Public assets

```

## Environment Setup

### 1. Configure Database

Edit `.env` file and update database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=iesl_wa
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 2. Create Database

```bash
# Create database using MySQL command line or phpMyAdmin
mysql -u root -p
CREATE DATABASE iesl_wa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Run Migrations

```bash
php artisan migrate
```

### 4. Seed Database

```bash
php artisan db:seed
```

### 5. Install NPM Dependencies

```bash
npm install
npm run dev
```

### 6. Start Development Server

```bash
php artisan serve
```

Visit: http://localhost:8000

## Key Features

### Member Management
- Member registration and application
- Membership type management
- Approval workflow
- Member portal (My IESL)
- CPD points tracking

### Event Management
- Multiple event types (webinars, seminars, workshops, CPD courses)
- Event registration system
- Payment processing
- Attendance tracking
- Certificate generation

### Content Management
- Pages with hierarchical structure
- News and announcements
- Newsletter archive
- Blog posts
- SEO optimization

### Additional Features
- Photo and video gallery
- Job board
- Committee management
- Contact forms
- Email notifications
- Reporting and analytics

## Development Workflow

### Creating Migrations

```bash
php artisan make:migration create_members_table
```

### Creating Models

```bash
php artisan make:model Member -m
```

### Creating Controllers

```bash
php artisan make:controller Admin/MemberController --resource
```

### Creating Seeders

```bash
php artisan make:seeder MembershipTypeSeeder
```

## Next Steps

1. ✅ Laravel installed
2. ✅ Required packages installed
3. ⏭️ Create database migrations
4. ⏭️ Set up authentication
5. ⏭️ Create admin panel layout
6. ⏭️ Create frontend layout
7. ⏭️ Implement core modules

## Documentation

Comprehensive documentation is available in the `/docs` directory:

- `implementation_plan.md` - Complete implementation plan
- `analysis_report.md` - Website analysis and research
- `database_schema_visual.md` - Database schema with ERD
- `ui_component_library.md` - UI component specifications
- `api_documentation.md` - API endpoints and integration guide

## Support

For questions or issues, please refer to the documentation or contact the development team.

## License

This project is proprietary software developed for IESL WA.
