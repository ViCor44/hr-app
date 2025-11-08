<?php

use App\Http\Controllers\{
    DashboardController,
    DepartmentController,
    PositionController,
    EmployeeController,
    LeaveController,
    AttendanceController,
    EmployeeDocumentController
};
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/', fn() => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resources([
        'departments' => DepartmentController::class,
        'positions' => PositionController::class,
        'employees' => EmployeeController::class,        
        'attendances' => AttendanceController::class,
    ]);

    // Corrige o nome do parâmetro singular de 'leaf' para 'leave'
    Route::resource('leaves', LeaveController::class)->parameters([
        'leaves' => 'leave'
    ]);

    Route::resource('employees.documents', EmployeeDocumentController::class)
    ->only(['store', 'destroy'])
    ->middleware(['auth', 'role:admin,rh']);
});

require __DIR__.'/auth.php';
require __DIR__.'/profile.php';

use App\Http\Controllers\Admin\UserController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
    Route::patch('/users/{user}/reject', [UserController::class, 'reject'])->name('users.reject');
    Route::patch('/users/{user}/role', [UserController::class, 'setRole'])->name('users.role');
});

use App\Http\Controllers\Admin\UserController as AdminUserController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', AdminUserController::class)->except(['show', 'create', 'store']);
    Route::patch('/users/{user}/approve', [AdminUserController::class, 'approve'])->name('users.approve');
});
