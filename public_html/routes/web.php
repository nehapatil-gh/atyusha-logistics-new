<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ContactChannelController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\OfficeController;
use App\Http\Controllers\Admin\PasswordResetController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NewsletterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

foreach (['about' => 'about', 'services' => 'services', 'fleet' => 'fleet', 'clients' => 'clients', 'contact' => 'contact'] as $path => $section) {
    Route::get('/'.$path, fn (Request $request) => redirect()->to(route('home', $request->query()).'#'.$section, 301))->name($path);
}

Route::post('/contact/submit', [ContactController::class, 'store'])->name('contact.submit');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.legacy.submit');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/media/{storedImage}', [MediaController::class, 'show'])->whereNumber('storedImage')->name('media.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'create'])->name('login');
        Route::post('/login', [AuthController::class, 'store'])->name('login.store');
        Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
        Route::post('/forgot-password', [PasswordResetController::class, 'store'])->middleware('throttle:6,1')->name('password.email');
        Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
        Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
    });

    Route::middleware(['auth', 'auth.session', 'can:access-admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::redirect('/', '/admin/dashboard')->name('index');
        Route::get('/dashboard', [ContentController::class, 'index'])->name('dashboard');
        Route::get('/content/{section}', [ContentController::class, 'edit'])->name('content.edit');
        Route::put('/content/{section}', [ContentController::class, 'update'])->name('content.update');
        Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::resource('users', AdminUserController::class)->except('show');

        foreach (['services' => ServiceController::class, 'clients' => ClientController::class, 'contacts' => ContactChannelController::class, 'offices' => OfficeController::class] as $list => $controller) {
            Route::put('/'.$list.'/order', [$controller, 'reorder'])->name($list.'.reorder');
            Route::patch('/'.$list.'/{record}/visibility', [$controller, 'visibility'])->whereNumber('record')->name($list.'.visibility');
            Route::resource($list, $controller)->except('show')->parameters([$list => 'record'])->whereNumber('record');
        }
    });
});
