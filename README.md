# PharmaCRM Backend (Laravel)

This is the Laravel backend for the PharmaCRM project.

## Prerequisites

- PHP 8.3+
- Composer
- MySQL 8.0+ (via Docker or local installation)
- Node.js & npm (for frontend assets)

## Installation

### 1. Install Dependencies
```bash
composer install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
```bash
# Run migrations
php artisan migrate

# Seed database (if seeders exist)
php artisan db:seed
```

### 4. Install Frontend Dependencies
```bash
npm install
npm run dev
```

## Running the Application

### Development Server
```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

### API Endpoints
All API endpoints will be prefixed with `/api/v1/`

Examples:
- `GET /api/v1/doctors`
- `POST /api/v1/patients`
- `GET /api/v1/hospitals`

## Project Structure

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Services/
├── routes/
│   ├── api.php           # API routes
│   └── web.php           # Web routes
├── database/
│   ├── migrations/       # Database migrations
│   ├── seeders/          # Database seeders
│   └── factories/        # Model factories
├── config/
│   └── app.php           # App configuration
├── resources/
│   └── views/            # Blade templates
└── tests/                # Tests
```

## Feature Branches

The project uses these feature branches:
- `feature/authentication` - User authentication
- `feature/doctors` - Doctor management
- `feature/hospitals` - Hospital management
- `feature/clinics` - Clinic management
- `feature/pharmacy` - Pharmacy operations
- `feature/dashboard` - Dashboard and analytics
- `feature/import-export` - Data import/export
- `feature/dcr` - Daily Call Report
- `feature/mtp` - Medical Territory Plan
- `feature/reports` - Reporting system

## Database

### Using Docker
```bash
# From the root directory
docker-compose up -d

# The database will be available at:
# Host: localhost
# Port: 3306
# Database: pharmacrm
# User: pharmacrm_user
# Password: pharmacrm_password
```

### PhpMyAdmin
Access the database UI at: `http://localhost:8080`
- Username: root
- Password: root

## Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test tests/Unit/Models/DoctorTest.php

# Run with coverage
php artisan test --coverage
```

## Debugging

### Using Log
```php
\Log::info('Message', ['data' => $data]);
```

### Using Tinker (Interactive Shell)
```bash
php artisan tinker
```

## Common Commands

```bash
# Generate new migration
php artisan make:migration create_doctors_table

# Generate new model
php artisan make:model Doctor

# Generate controller
php artisan make:controller Api/DoctorController

# Generate API resource
php artisan make:resource DoctorResource

# Clear cache
php artisan cache:clear
php artisan config:cache

# View all routes
php artisan route:list
```

## API Documentation

API documentation will be available at `/docs` (once API documentation is set up with Laravel OpenAPI/Swagger).

## Contributing

1. Create a feature branch: `git checkout -b feature/your-feature`
2. Make your changes
3. Commit: `git commit -m "Add your feature"`
4. Push: `git push origin feature/your-feature`
5. Create a Pull Request

## Support

For issues or questions, please create an issue in the project repository.

## License

Licensed under the MIT License.
