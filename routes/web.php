<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExceptionController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

// Public Landing Page & Instant Waybill Tracking (No login required)
Route::get('/', [PublicTrackingController::class, 'trackPage'])->name('home');
Route::get('/track/{code?}', [PublicTrackingController::class, 'trackPage'])->name('public.track');
Route::get('/tracking', [PublicTrackingController::class, 'trackPage']);
Route::get('/api/public/track/{code?}', [PublicTrackingController::class, 'search'])->name('api.public.track');

// Public Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Quick 1-click Demo Authenticator for evaluators & recruiters
Route::get('/demo-login/{role}', [AuthController::class, 'quickLogin'])->name('demo.login');

// Authenticated Application Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile View & Update
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // 1. Dashboard (Radar Overview matching screenshot)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Consignments & Tracking
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');

    // 3. In-App Notifications
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Incident Desk View (Accessible by Admin, Operator, and Customer viewing own exceptions)
    Route::get('/incident-desk', [ExceptionController::class, 'index'])->name('exceptions.index');
    Route::get('/exceptions', [ExceptionController::class, 'index']);

    // Directory Views: Carriers (Operator) & Locations (Pelabuhan) - Accessible by Admin, Operator, and Customer
    Route::get('/carriers', [CarrierController::class, 'index'])->name('carriers.index');
    Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');

    // 4. Operator & Admin Management
    Route::middleware('role:admin,operator')->group(function () {
        Route::get('/consignments/create', [ShipmentController::class, 'create'])->name('shipments.create');
        Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');
        Route::get('/shipments/{shipment}/edit', [ShipmentController::class, 'edit'])->name('shipments.edit');
        Route::put('/shipments/{shipment}', [ShipmentController::class, 'update'])->name('shipments.update');
        Route::post('/shipments/{shipment}/tracking', [TrackingController::class, 'store'])->name('shipments.tracking.store');
        
        // Incident Desk Actions
        Route::post('/shipments/{shipment}/exceptions', [ExceptionController::class, 'store'])->name('shipments.exceptions.store');
        Route::patch('/exceptions/{exception}/resolve', [ExceptionController::class, 'resolve'])->name('exceptions.resolve');
    });

    // 5. Admin Only System Configuration & Auditing
    Route::middleware('role:admin')->group(function () {
        Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])->name('shipments.destroy');
        Route::post('/carriers', [CarrierController::class, 'store'])->name('carriers.store');
        Route::post('/carriers/{carrier}/toggle', [CarrierController::class, 'toggleStatus'])->name('carriers.toggle');
        Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
    });
});