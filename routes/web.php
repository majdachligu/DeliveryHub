```php
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DriverShipmentController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [ShipmentController::class, 'dashboard'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Shipments
    |--------------------------------------------------------------------------
    |
    | Admin / Super Admin / Expediteur
    |
    */

    Route::resource('shipments', ShipmentController::class)
        ->middleware('role:admin|super_admin|expediteur');


    /*
    |--------------------------------------------------------------------------
    | Users Management
    |--------------------------------------------------------------------------
    |
    | Admin / Super Admin
    |
    */

    Route::resource('users', UserController::class)
        ->middleware('role:admin|super_admin');


    /*
    |--------------------------------------------------------------------------
    | Driver Area
    |--------------------------------------------------------------------------
    |
    | Livreur فقط
    |
    */

    Route::middleware(['role:livreur'])->prefix('driver')->group(function () {

        /*
        | Driver Shipments
        */

        Route::get('/shipments', [
            DriverShipmentController::class,
            'index'
        ])->name('driver.shipments');


        /*
        | Update Shipment Status
        */

        Route::patch('/shipments/{shipment}/status', [
            DriverShipmentController::class,
            'updateStatus'
        ])->name('driver.shipments.status');

    });


    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');


    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');


    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';