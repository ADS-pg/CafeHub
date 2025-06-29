<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MenuController as PublicMenuController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\MenuItemController as AdminMenuItemController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;

// Публичные маршруты
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/menu', [PublicMenuController::class, 'index'])->name('menu');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.form');
Route::post('/contact', [ContactController::class, 'submitForm'])->name('contact.store');
Route::get('/pages/{page:slug}', [PageController::class, 'show'])->name('page.show');

// Маршруты админ-панели
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/dashboard', function() {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::get('pages/home/edit', [AdminPageController::class, 'editHome'])->name('pages.edit-home');
    Route::get('pages/about/edit', [AdminPageController::class, 'editAbout'])->name('pages.edit-about');
    Route::post('pages/upload-image', [AdminPageController::class, 'uploadImage'])->name('pages.upload-image');
    Route::resource('pages', AdminPageController::class);

    // Исправленные маршруты для настроек
    Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [AdminSettingController::class, 'update'])->name('settings.update'); // Изменено на PUT
    
    // Маршрут для загрузки изображений в редактор
    Route::post('/pages/upload-image', [AdminPageController::class, 'uploadImage'])
        ->name('pages.upload-image');

    // CRUD для страниц
    Route::resource('pages', AdminPageController::class);

    // CRUD для категорий меню
    Route::resource('menu-categories', AdminMenuController::class);        

    // CRUD для блюд меню
    Route::resource('menu-items', AdminMenuItemController::class);
});    

require __DIR__.'/auth.php';