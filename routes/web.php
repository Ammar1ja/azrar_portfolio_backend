<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

// Landing: send people to the admin portal.
Route::get('/', fn () => redirect()->route('admin.login'));

/*
|--------------------------------------------------------------------------
| Admin back-office portal
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('text', [DashboardController::class, 'saveText'])->name('text.save');

        Route::post('houses/{house}', [DashboardController::class, 'saveHouse'])->name('house.save');
        Route::post('houses/{house}/services', [DashboardController::class, 'addService'])->name('service.add');

        Route::post('services/{service}', [DashboardController::class, 'editService'])->name('service.edit');
        Route::delete('services/{service}', [DashboardController::class, 'deleteService'])->name('service.delete');
        Route::post('services/{service}/projects', [DashboardController::class, 'addProject'])->name('project.add');

        Route::post('projects/{project}', [DashboardController::class, 'editProject'])->name('project.edit');
        Route::delete('projects/{project}', [DashboardController::class, 'deleteProject'])->name('project.delete');
    });
});
