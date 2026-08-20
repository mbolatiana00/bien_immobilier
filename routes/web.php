<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Owner\OwnerDashboardController;
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Client\ClientDashboardController;
use App\Http\Controllers\Client\PropertyRequestController;
use App\Http\Controllers\Owner\OwnerRequestController;
use App\Http\Controllers\Owner\OwnerRequestResponseController;
use App\Http\Controllers\Owner\CreateOwnerPropertyController;

Route::view('/', 'welcome')->name('home');

Route::controller(AuthController::class)->group(function () {
    Route::get('/auth', 'index')->name('auth');
    Route::get('/login', 'showLogin')->name('login');
    Route::get('/register', 'showRegister')->name('register');
    
    Route::post('/login', 'login')->name('login.post');
    Route::post('/register', 'register')->name('register.post');
    
    Route::post('/logout', 'logout')->name('logout')->middleware('auth');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Biens
    Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');

    
    Route::get('/contracts/{contract}', function (\App\Models\Contract $contract) {
        return view('admin.contracts.show', compact('contract'));
    })->name('contracts.show');
    Route::get('/contracts/{contract}/edit', function (\App\Models\Contract $contract) {
        return view('admin.contracts.edit', compact('contract'));
    })->name('contracts.edit');

    
    Route::get('/tenants/{tenant}', function (\App\Models\Tenant $tenant) {
        return view('admin.tenants.show', compact('tenant'));
    })->name('tenants.show');

    // Propriétaires
    Route::get('/owners/{owner}', function (\App\Models\Owner $owner) {
        return view('admin.owners.show', compact('owner'));
    })->name('owners.show');
    Route::get('/owners/{owner}/edit', function (\App\Models\Owner $owner) {
        return view('admin.owners.edit', compact('owner'));
    })->name('owners.edit');

    // Utilisateurs
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/occupancy', [ReportController::class, 'occupancy'])->name('occupancy');
        Route::get('/financial', [ReportController::class, 'financial'])->name('financial');
        Route::get('/unpaid', [ReportController::class, 'unpaid'])->name('unpaid');
    });

});
Route::middleware(['auth', 'owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/properties', [OwnerDashboardController::class, 'properties'])->name('properties');
        Route::get('/properties/create', [CreateOwnerPropertyController::class, 'create'])->name('properties.create');
        Route::post('/properties', [CreateOwnerPropertyController::class, 'store'])->name('properties.store');
        Route::get('/payments', [OwnerDashboardController::class, 'payments'])->name('payments');
        Route::get('/contracts', [OwnerDashboardController::class, 'contracts'])->name('contracts');
        Route::get('/profile', [OwnerDashboardController::class, 'profile'])->name('profile');
            
            Route::get('/demandes', [OwnerRequestController::class, 'index'])->name('requests.index');
            
            Route::post('/demandes/{propertyRequest}/avancer', [OwnerRequestController::class, 'advance'])->name('requests.advance');
    });

Route::get('/owner/demandes/{propertyRequest}/{action}', [OwnerRequestResponseController::class, 'respond'])
    ->middleware('signed')
    ->name('owner.requests.respond');

Route::middleware(['auth', 'tenant'])
    ->prefix('tenant')
    ->name('tenant.')
    ->group(function () {
        Route::get('/dashboard', [TenantDashboardController::class, 'index'])
            ->name('dashboard');
    });
 
Route::middleware(['auth', 'client'])
    ->prefix('client')
    ->name('client.')
    ->group(function () {
        Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');

        Route::get('/browse', [ClientDashboardController::class, 'browseProperties'])->name('browse');

        Route::post('/properties/{property}/contacter', [ClientDashboardController::class, 'contactOwner'])
        ->name('properties.contact');

        Route::get('/properties/{property}', [ClientDashboardController::class, 'show'])->name('properties.show');

        Route::post('/properties/{property}/rent', [ClientDashboardController::class, 'rent'])->name('properties.rent');
        
        Route::get('/properties/{property}/request', [PropertyRequestController::class, 'create'])->name('properties.request');
        
        Route::post('/properties/{property}/request', [PropertyRequestController::class, 'store'])->name('properties.request.store');
    });