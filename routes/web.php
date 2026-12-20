<?php
use App\Http\Controllers\{AuthController, CustomerController, DashboardController, EquipmentController, OperatorController, RentalController, ReportController};
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('rentals', RentalController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/rentals/{rental}/return', [RentalController::class, 'return'])->name('rentals.return');

    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::delete('/rentals/{rental}', [RentalController::class, 'destroy'])->name('rentals.destroy');
        Route::get('/report', ReportController::class)->name('report');
        foreach (['customers' => CustomerController::class, 'operators' => OperatorController::class, 'equipment' => EquipmentController::class] as $n => $c) {
            Route::resource($n, $c)->only(['index', 'store', 'update', 'destroy']);
        }
    });
});
