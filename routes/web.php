<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MenuController as PublicMenuController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PublicReviewController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\MenuItemController as AdminMenuItemController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;


Route::middleware('web')->group(function () {

    require __DIR__.'/auth.php';

    // --- МАРШРУТЫ АДМИН-ПАНЕЛИ ---
    Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function() {
        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });
        Route::get('/dashboard', function() {
            return view('admin.dashboard');
        })->name('dashboard');

        // Настройки сайта
        Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [AdminSettingController::class, 'update'])->name('settings.update');
        
        // Системные страницы
        Route::get('pages/home/edit', [AdminPageController::class, 'editHome'])->name('pages.edit-home');
        Route::get('pages/about/edit', [AdminPageController::class, 'editAbout'])->name('pages.edit-about');
        Route::get('pages/contact/edit', [AdminPageController::class, 'editContact'])->name('pages.edit-contact');

        // Маршрут для загрузки изображений в Editor.js
        Route::post('pages/upload-image', [AdminPageController::class, 'uploadImage'])->name('pages.upload-image');
        Route::resource('pages', AdminPageController::class);

        // CRUD для меню
        Route::resource('menu-categories', AdminMenuController::class);
        Route::resource('menu-items', AdminMenuItemController::class);
    });


    // --- ПУБЛИЧНЫЕ МАРШРУТЫ ---
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/menu', [PublicMenuController::class, 'index'])->name('menu');
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/reviews', [PublicReviewController::class, 'index'])->name('reviews.index');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact.form');
    Route::post('/contact', [ContactController::class, 'submitForm'])->name('contact.store');

    Route::get('/{page:slug}', [PageController::class, 'show'])->name('page.show');

});
