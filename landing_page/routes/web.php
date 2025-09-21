<?php

use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index']);

// Route::prefix('admin')->middleware(['auth'])->group(function () {
//     // dashboard 
//     Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

//     // menu management
//     Route::resource('menu', MenuController::class->except(['show']));

//     // content management
//     Route::resource('berita', BeritaController::class);
//     Route::resource('pengumuman', PengumumanController::class);
//     Route::resource('agenda', AgendaController::class);
//     Route::resource('banner', BannerController::class);
//     Route::resource('link-terkait', LinkTController::class);
//     Route::resource('wisata', WisataController::class);
//     Route::resource('kuliner', KulinerController::class);
//     Route::resource('video', VideoController::class);

//     // settings
//     Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
//     Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
// });