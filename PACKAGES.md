# Laravel Packages Installation Guide

## Packages to Install

### 1. **Laravel Sanctum**
API token authentication for Laravel APIs and SPAs.

**Install:**
```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

**Usage:**
```php
// In routes/api.php
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Login
$token = $user->createToken('API Token')->plainTextToken;

// Logout
$request->user()->tokens()->delete();
```

---

### 2. **Maatwebsite Excel**
Export and import data to/from Excel and CSV files.

**Install:**
```bash
composer require maatwebsite/excel
php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider"
```

**Usage - Export:**
```php
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DoctorsExport;

return Excel::download(new DoctorsExport, 'doctors.xlsx');
```

**Usage - Import:**
```php
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DoctorsImport;

Excel::import(new DoctorsImport, request()->file('file'));
```

**Create Export Class:**
```bash
php artisan make:export DoctorsExport --model=Doctor
```

**Create Import Class:**
```bash
php artisan make:import DoctorsImport --model=Doctor
```

---

### 3. **Spatie Laravel Permission**
Role and permission management for Laravel.

**Install:**
```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

**Usage:**
```php
// Create roles and permissions
$role = Role::create(['name' => 'editor']);
$permission = Permission::create(['name' => 'edit articles']);

// Assign permission to role
$role->givePermissionTo($permission);

// Assign role to user
$user->assignRole($role);

// Check permission
$user->hasPermissionTo('edit articles');
$user->hasRole('editor');
```

**Middleware Protection:**
```php
Route::middleware('role:admin')->group(function () {
    // Admin routes
});

Route::middleware('permission:edit articles')->group(function () {
    // Routes for users with permission
});
```

---

### 4. **Laravel DomPDF**
Convert HTML to PDF documents.

**Install:**
```bash
composer require barryvdh/laravel-dompdf
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

**Usage:**
```php
use Barryvdh\DomPDF\Facade\Pdf;

$pdf = PDF::loadView('pdf.invoice', ['invoice' => $invoice]);
return $pdf->download('invoice.pdf');

// Or display inline
return $pdf->stream('invoice.pdf');
```

**Create Blade Template:**
```php
// resources/views/pdf/report.blade.php
<h1>PharmaCRM Report</h1>
<table>
    <tr>
        <th>Doctor</th>
        <th>Hospital</th>
        <th>Visits</th>
    </tr>
    @foreach($data as $item)
    <tr>
        <td>{{ $item->name }}</td>
        <td>{{ $item->hospital->name }}</td>
        <td>{{ $item->visits }}</td>
    </tr>
    @endforeach
</table>
```

---

## Installation Steps

### Option 1: Run All at Once
```powershell
cd C:\Users\sspsb\backend
& "C:\Users\sspsb\php\php.exe" "C:\Users\sspsb\composer\composer.phar" require laravel/sanctum maatwebsite/excel spatie/laravel-permission barryvdh/laravel-dompdf
```

### Option 2: Run Script
```powershell
cd C:\Users\sspsb\backend
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
.\install-packages.ps1
```

### Option 3: Install Individually
```bash
composer require laravel/sanctum
composer require maatwebsite/excel
composer require spatie/laravel-permission
composer require barryvdh/laravel-dompdf
```

---

## Post-Installation Setup

### 1. Publish Package Assets
```bash
# Sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# Spatie Permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# DomPDF
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### 2. Run Migrations
```bash
php artisan migrate
```

### 3. Create Exports/Imports (for Excel)
```bash
# Create export class
php artisan make:export DoctorsExport --model=Doctor
php artisan make:export HospitalsExport --model=Hospital
php artisan make:export ClinicsExport --model=Clinic

# Create import class
php artisan make:import DoctorsImport --model=Doctor
php artisan make:import HospitalsImport --model=Hospital
php artisan make:import ClinicsImport --model=Clinic
```

---

## Usage Examples for PharmaCRM

### Export Doctors to Excel
```php
// routes/api.php
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/doctors/export', function () {
        return Excel::download(new DoctorsExport, 'doctors.xlsx');
    });
});
```

### API Authentication with Sanctum
```php
// routes/api.php
Route::post('/login', function (Request $request) {
    $user = User::where('email', $request->email)->first();
    
    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }
    
    $token = $user->createToken('API Token')->plainTextToken;
    
    return response()->json(['token' => $token]);
});
```

### Generate PDF Report
```php
// routes/api.php
Route::middleware('auth:sanctum')->get('/reports/dcr/pdf', function () {
    $data = DCRRecord::all();
    $pdf = PDF::loadView('pdf.dcr-report', ['records' => $data]);
    return $pdf->download('dcr-report.pdf');
});
```

### Role-based Access
```php
// routes/api.php
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('users', UserController::class);
});
```

---

## Next Steps

1. Run the installation commands
2. Configure `.env` file for database
3. Run migrations: `php artisan migrate`
4. Create models and controllers
5. Set up permissions and roles
6. Create export/import classes
7. Test API endpoints with Thunder Client

For more details on each package, visit:
- [Laravel Sanctum](https://laravel.com/docs/sanctum)
- [Maatwebsite Excel](https://laravel-excel.com/)
- [Spatie Permission](https://spatie.be/docs/laravel-permission/v5/introduction)
- [Laravel DomPDF](https://github.com/barryvdh/laravel-dompdf)
