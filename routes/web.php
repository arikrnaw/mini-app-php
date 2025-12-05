<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Auth\LoginController;

// Authentication Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Serve company logos
Route::get('storage/company/{filename}', function ($filename) {
    $path = storage_path('app/company/' . $filename);
    
    if (!file_exists($path)) {
        abort(404);
    }
    
    return response()->file($path);
})->name('company.logo');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('companies.index');
    });
    
    Route::resource('companies', CompanyController::class);
    Route::get('companies/{company}/export-employees-pdf', [CompanyController::class, 'exportEmployeesPdf'])->name('companies.export-employees-pdf');
    
    // Route import harus didefinisikan SEBELUM resource route agar tidak ter-match sebagai {id}
    Route::get('employees/import', [EmployeeController::class, 'showImportForm'])->name('employees.import');
    Route::post('employees/import', [EmployeeController::class, 'import'])->name('employees.import.store');
    
    // Resource route untuk employees (harus setelah route import)
    Route::resource('employees', EmployeeController::class);
    
    // API endpoint untuk Select2 company dengan AJAX pagination
    Route::get('api/companies', [CompanyController::class, 'apiCompanies'])->name('api.companies');
});
