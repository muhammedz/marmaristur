<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\TourController;
use App\Http\Controllers\Frontend\BookingController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/' . config('app.locale'));
});

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::prefix('{locale}')
    ->middleware(['setlocale', 'redirect.old.slug'])
    ->where(['locale' => implode('|', config('app.locales'))])
    ->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/turlar', [TourController::class, 'index'])->name('tours.index');
        Route::get('/tur/{slug}', [TourController::class, 'show'])->name('tour.show');
        Route::post('/rezervasyon', [BookingController::class, 'store'])->name('booking.store');
        Route::get('/rezervasyon-onay/{id}', [BookingController::class, 'confirmation'])->name('booking.confirmation');
        Route::get('/sayfa/{slug}', [PageController::class, 'show'])->name('page.show');
        Route::get('/hakkimizda', [PageController::class, 'about'])->name('about');
        Route::get('/gizlilik-politikasi', [PageController::class, 'privacy'])->name('privacy');
        Route::get('/kullanim-kosullari', [PageController::class, 'terms'])->name('terms');
        Route::get('/iletisim', [\App\Http\Controllers\Frontend\ContactController::class, 'index'])->name('contact.index');
        Route::post('/iletisim', [\App\Http\Controllers\Frontend\ContactController::class, 'store'])->name('contact.store');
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
require __DIR__.'/admin.php';

