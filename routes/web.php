<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\SetupController;

/*
|--------------------------------------------------------------------------
| Database Setup Routes
|--------------------------------------------------------------------------
*/
Route::get('/setup', [SetupController::class, 'showSetup'])->name('setup');
Route::get('/api/setup/status', [SetupController::class, 'status']);
Route::get('/api/setup/auto', [SetupController::class, 'autoSetup']);
Route::post('/api/setup/auto', [SetupController::class, 'autoSetup']);
Route::post('/api/setup/save', [SetupController::class, 'saveSetup']);

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('login');
})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/bypass-login', [ApiController::class, 'bypassLogin'])->name('bypass-login');

/*
|--------------------------------------------------------------------------
| Protected Super Admin Routes (Exact Original Admin UI Engine)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/', function () { return view('index'); });
    Route::get('/dashboard', function () { return view('index'); })->name('dashboard');

    Route::get('/clients', function () { return view('clients'); })->name('clients.index');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

    Route::get('/deliveries', function () { return view('deliveries'); })->name('deliveries.index');
    Route::get('/deliveries/create', [DeliveryController::class, 'create'])->name('deliveries.create');
    Route::post('/deliveries', [DeliveryController::class, 'store'])->name('deliveries.store');
    Route::put('/deliveries/{delivery}/status', [DeliveryController::class, 'updateStatus'])->name('deliveries.updateStatus');
    Route::delete('/deliveries/{delivery}', [DeliveryController::class, 'destroy'])->name('deliveries.destroy');

    Route::get('/routes', function () { return view('manual-routes'); })->name('routes.index');
    Route::post('/routes', [RouteController::class, 'store'])->name('routes.store');
    Route::post('/routes/{route}/subcategories', [RouteController::class, 'storeSubcategory'])->name('routes.subcategories.store');
    Route::post('/routes/sequence', [RouteController::class, 'updateSequence'])->name('routes.sequence.update');
    Route::delete('/routes/{route}', [RouteController::class, 'destroy'])->name('routes.destroy');

    Route::get('/payments', function () { return view('payments'); })->name('payments.index');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

    Route::get('/reports', function () { return view('reports'); })->name('reports.index');

    Route::get('/users', function () { return view('users'); })->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/settings', function () { return view('settings'); })->name('settings.index');
});

/*
|--------------------------------------------------------------------------
| Protected Driver Mobile PWA Routes (Light Theme Phone App Experience)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:delivery_partner'])->group(function () {
    Route::get('/pwa/driver', [PwaController::class, 'driverApp'])->name('pwa.driver');
    Route::get('/driver', [PwaController::class, 'driverApp']);
    Route::post('/driver/duty/toggle', [PwaController::class, 'toggleDuty'])->name('driver.duty.toggle');
    Route::put('/driver/deliveries/{delivery}/status', [DeliveryController::class, 'updateStatus'])->name('driver.deliveries.updateStatus');
});

/*
|--------------------------------------------------------------------------
| Protected Client Portal Routes (Light Theme Phone App Experience)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/pwa/client', [PwaController::class, 'clientApp'])->name('pwa.client');
    Route::get('/client', [PwaController::class, 'clientApp']);
    Route::post('/pwa/client/update', [PwaController::class, 'submitClientUpdate'])->name('pwa.client.update');
});

/*
|--------------------------------------------------------------------------
| REST API Routes (Alpine.js & DMS API Engine)
|--------------------------------------------------------------------------
*/
Route::post('/api/auth/login', [ApiController::class, 'login']);
Route::get('/api/auth/me', [ApiController::class, 'me']);
Route::match(['get', 'post'], '/api/auth/logout', [ApiController::class, 'logout']);
Route::get('/api/auth/bypass-login', [ApiController::class, 'bypassLogin']);

Route::get('/api/clients', [ApiController::class, 'getClients']);
Route::post('/api/clients', [ApiController::class, 'createClient']);
Route::post('/api/clients/import', [ApiController::class, 'importClients']);
Route::get('/download/sample-clients-template.csv', function () {
    $path = public_path('templates/sample_clients_import.csv');
    if (file_exists($path)) {
        return response()->download($path, 'sample_clients_import.csv', ['Content-Type' => 'text/csv']);
    }
    return response('Sample template not found', 404);
});
Route::put('/api/clients/{id}', [ApiController::class, 'updateClient']);
Route::delete('/api/clients/{id}', [ApiController::class, 'deleteClient']);
Route::post('/api/clients/reassign-route', [ApiController::class, 'reassignRoute']);

Route::get('/api/deliveries', [ApiController::class, 'getDeliveries']);
Route::post('/api/deliveries', [ApiController::class, 'createDelivery']);
Route::put('/api/deliveries/{id}', [ApiController::class, 'updateDelivery']);
Route::put('/api/deliveries/{id}/verify-otp', [ApiController::class, 'verifyOtp']);
Route::delete('/api/deliveries/{id}', [ApiController::class, 'deleteDelivery']);

Route::get('/api/routes', [ApiController::class, 'getRoutes']);
Route::post('/api/routes', [ApiController::class, 'createRoute']);
Route::put('/api/routes/{id}', [ApiController::class, 'updateRoute']);
Route::delete('/api/routes/{id}', [ApiController::class, 'deleteRoute']);
Route::post('/api/routes/{id}/subcategories', [ApiController::class, 'createSubcategory']);
Route::delete('/api/routes/{routeId}/subcategories/{subId}', [ApiController::class, 'deleteSubcategory']);

Route::get('/api/payments', [ApiController::class, 'getPayments']);
Route::post('/api/payments', [ApiController::class, 'createPayment']);

Route::get('/api/users', [ApiController::class, 'getUsers']);
Route::post('/api/users', [ApiController::class, 'createUser']);
Route::put('/api/users/{id}', [ApiController::class, 'updateUser']);
Route::delete('/api/users/{id}', [ApiController::class, 'deleteUser']);

Route::get('/api/settings', [ApiController::class, 'getSettings']);
Route::post('/api/settings', [ApiController::class, 'getSettings']);
Route::get('/api/reports', [ApiController::class, 'getReports']);
Route::get('/api/notifications', [ApiController::class, 'getNotifications']);

/*
|--------------------------------------------------------------------------
| Legacy .html Redirects
|--------------------------------------------------------------------------
*/
Route::get('/index.html', function () { return redirect('/dashboard'); });
Route::get('/login.html', function () { return redirect('/login'); });
Route::get('/clients.html', function () { return redirect('/clients'); });
Route::get('/deliveries.html', function () { return redirect('/deliveries'); });
Route::get('/manual-routes.html', function () { return redirect('/routes'); });
Route::get('/payments.html', function () { return redirect('/payments'); });
Route::get('/reports.html', function () { return redirect('/reports'); });
Route::get('/users.html', function () { return redirect('/users'); });
Route::get('/settings.html', function () { return redirect('/settings'); });
