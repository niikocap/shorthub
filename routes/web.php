<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::domain('{subdomain}.' . config('app.domain'))->group(function () {
    Route::get('/', [LinkController::class, 'redirect'])->middleware('subdomain');
    Route::get('/go', [LinkController::class, 'redirectGo'])->middleware('subdomain');
});

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/links', [LinkController::class, 'index'])->name('links.index');
    Route::get('/links/create', [LinkController::class, 'create'])->name('links.create');
    Route::post('/links', [LinkController::class, 'store'])->name('links.store');
    Route::get('/links/{link}', [LinkController::class, 'show'])->name('links.show');
    Route::get('/links/{link}/edit', [LinkController::class, 'edit'])->name('links.edit');
    Route::put('/links/{link}', [LinkController::class, 'update'])->name('links.update');
    Route::delete('/links/{link}', [LinkController::class, 'destroy'])->name('links.destroy');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/{user}/toggle-role', [AdminController::class, 'toggleUserRole'])->name('users.toggle-role');
        Route::get('/links', [AdminController::class, 'links'])->name('links');
        Route::post('/links/{link}/toggle', [AdminController::class, 'deactivateLink'])->name('links.toggle');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
        Route::post('/reports/{report}/resolve', [AdminController::class, 'resolveReport'])->name('reports.resolve');
        Route::get('/excluded-subdomains', [AdminController::class, 'excludedSubdomains'])->name('excluded-subdomains');
        Route::post('/excluded-subdomains', [AdminController::class, 'storeExcludedSubdomain'])->name('excluded-subdomains.store');
        Route::delete('/excluded-subdomains/{excludedSubdomain}', [AdminController::class, 'deleteExcludedSubdomain'])->name('excluded-subdomains.destroy');
    });
});

Route::get('/report', [ReportController::class, 'create'])->name('report.create');
Route::post('/report', [ReportController::class, 'store'])->name('report.store');
Route::get('/report/thanks', [ReportController::class, 'thanks'])->name('report.thanks');

require __DIR__ . '/auth.php';
