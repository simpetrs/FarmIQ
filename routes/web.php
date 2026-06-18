<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\FarmController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AgriEntityController;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\GrowthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\ExpenseController;



/*
|--------------------------------------------------------------------------
| PUBLIC ROUTE
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (ALL LOGGED-IN USERS)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    /*
    | Dashboard
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    | Profile
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    | Core Farm System (multi-tenant data)
    */
    Route::resource('farms', FarmController::class);
    Route::resource('units', UnitController::class);
    Route::resource('activities', ActivityController::class);
    Route::resource('entities', AgriEntityController::class);
    Route::resource('health', HealthRecordController::class);
    Route::resource('inputs', InputController::class);
    Route::resource('growth', GrowthController::class);

    /*
    | Business Module
    */
    Route::resource('inventory', InventoryController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('sales', SaleController::class);
    Route::resource('deliveries', DeliveryController::class);
    Route::resource('expenses', ExpenseController::class);

    /*
    | Exports
    */
    Route::get('/units/export', [UnitController::class, 'export']);
    Route::get('/farms/export', [FarmController::class, 'export']);
    Route::get('/activities/export', [ActivityController::class, 'export']);

    /*
    | Status Toggles
    */
    Route::get('/units/{unit}/toggle-status', [UnitController::class, 'toggleStatus']);
    Route::get('/farms/{farm}/toggle-status', [FarmController::class, 'toggleStatus']);
    Route::get('/activities/{activity}/toggle-status', [ActivityController::class, 'toggleStatus']);

    /*
    | Calendar
    */
    Route::get('/activities/calendar', [ActivityController::class, 'calendar']);
    Route::get('/activities/calendar/events', [ActivityController::class, 'calendarEvents']);
});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/users', [UserController::class, 'index']);
    Route::get('/reports', [ReportController::class, 'index']);

});

/*
|--------------------------------------------------------------------------
| AUTH FILE
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';