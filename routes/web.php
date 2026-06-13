<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController ; 
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\ShortUrlController; 
use App\Http\Controllers\MemberController; 

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/s/{code}', [ShortUrlController::class, 'redirect'])
    ->name('shorturl.redirect');


Route::middleware(['auth', 'role:SuperAdmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        Route::get('/dashboard', [CompanyController::class, 'index'])
            ->name('dashboard');

        Route::get('/companies/create', [CompanyController::class, 'create'])
            ->name('companies.create');

        Route::post('/companies', [CompanyController::class, 'store'])
            ->name('companies.store');

        Route::get('/urls', [CompanyController::class, 'allUrls'])
            ->name('urls.index');
    });

    Route::middleware(['auth', 'role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/users/create', [AdminController::class, 'createUser'])
            ->name('users.create');

        Route::post('/users/store', [AdminController::class, 'storeUser'])
            ->name('users.store');

        Route::get('/short-urls/create', [ShortUrlController::class, 'create'])
            ->name('shorturls.create');

        Route::post('/short-urls/store', [ShortUrlController::class, 'store'])
            ->name('shorturls.store');
    });

    Route::middleware(['auth', 'role:Member'])
    ->prefix('member')
    ->name('member.')
    ->group(function () {

       
        Route::get('/dashboard', [MemberController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/short-urls/create', [MemberController::class, 'create'])
            ->name('shorturls.create');

        Route::post('/short-urls/store', [MemberController::class, 'store'])
            ->name('shorturls.store');
    });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
