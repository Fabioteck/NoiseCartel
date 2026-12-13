<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\StaticPageController;
use App\Http\Controllers\TelemetryController;
use App\Http\Controllers\PrevenditaController;
use App\Http\Controllers\Admin\AdminArtistController;
use App\Http\Controllers\Admin\AdminArtistCategoryController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminPageController;
use App\Http\Controllers\Admin\AdminStatsController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\AdminTicketController;
use App\Http\Controllers\Admin\MediaUploadController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/artisti', [ArtistController::class, 'index'])->name('artists.index');
Route::get('/artisti/{artist}', [ArtistController::class, 'show'])->name('artists.show');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');
Route::get('/pagine/{page}', [StaticPageController::class, 'show'])->name('pages.show');
Route::post('/telemetry/ping', [TelemetryController::class, 'ping'])->middleware('throttle:30,1')->name('telemetry.ping');

// Prevendita Biglietti Routes (New Architecture)
Route::post('/checkout', [PrevenditaController::class, 'process'])->name('checkout.process');
Route::get('/checkout/riepilogo', [PrevenditaController::class, 'riepilogo'])->name('checkout.riepilogo');
Route::post('/checkout/pay', [PrevenditaController::class, 'pay'])->name('checkout.pay');
Route::get('/checkout/success', [PrevenditaController::class, 'success'])->name('checkout.success');
Route::get('/checkout/paypal/success', [PrevenditaController::class, 'paypalSuccess'])->name('checkout.paypal.success');
Route::post('/webhook/stripe', [PrevenditaController::class, 'webhook'])->name('checkout.webhook');

// Admin Routes (Breeze Auth & Verified)
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/stats', [AdminStatsController::class, 'index'])->name('stats.index');
    Route::get('/check-in/{ticket_code}', [PrevenditaController::class, 'checkIn'])->name('checkin');
    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets-export', [AdminTicketController::class, 'export'])->name('tickets.export');
    Route::get('/tickets/{stripe_session_id}', [AdminTicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/sblocca', [AdminTicketController::class, 'sblocca'])->name('tickets.sblocca');
    Route::post('/tickets/{stripe_session_id}/unlock', [AdminTicketController::class, 'unlock'])->name('tickets.unlock');
    Route::delete('/tickets/{stripe_session_id}', [AdminTicketController::class, 'destroy'])->name('tickets.destroy');
    Route::post('/media/upload', [MediaUploadController::class, 'upload'])->name('media.upload');
    Route::resource('events', AdminEventController::class);
    Route::resource('artists', AdminArtistController::class);
    Route::resource('artist-categories', AdminArtistCategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('news', AdminNewsController::class);
    
    // RIMOSSO IL VINCOLO ->only(): ORA TUTTI I METODI SONO SBLOCCATI
    Route::resource('pages', AdminPageController::class);
});

Route::redirect('/dashboard', '/admin/dashboard')->middleware(['auth', 'verified', 'admin'])->name('dashboard');

require __DIR__.'/auth.php';
