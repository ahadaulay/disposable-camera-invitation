<?php

use App\Http\Controllers\EventPosterController;
use App\Http\Controllers\GuestMediaController;
use App\Http\Controllers\PanelMediaController;
use App\Http\Controllers\QrCodeController;
use App\Livewire\Admin\EventForm;
use App\Livewire\Admin\EventIndex;
use App\Livewire\Admin\EventRecap;
use App\Livewire\Auth\Login;
use App\Livewire\Client\Dashboard as ClientDashboard;
use App\Livewire\Guest\EventExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isAdmin()
            ? redirect()->route('admin.events.index')
            : redirect()->route('client.dashboard');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', EventIndex::class)->name('events.index');
        Route::get('/events/create', EventForm::class)->name('events.create');
        Route::get('/events/{event}/edit', EventForm::class)->name('events.edit');
        Route::get('/events/{event}/recap', EventRecap::class)->name('events.recap');
    });

Route::middleware(['auth', 'role:client'])
    ->prefix('client')
    ->name('client.')
    ->group(function () {
        Route::get('/', ClientDashboard::class)->name('dashboard');
    });

Route::middleware('auth')->group(function () {
    Route::get('/events/{event}/qr/svg', [QrCodeController::class, 'svg'])->name('events.qr.svg');
    Route::get('/events/{event}/qr/png', [QrCodeController::class, 'png'])->name('events.qr.png');

    Route::prefix('panel/events/{event}')->name('panel.')->group(function () {
        Route::get('/poster', [EventPosterController::class, 'show'])->name('events.poster');
        Route::get('/export-zip', [PanelMediaController::class, 'exportZip'])->name('events.export-zip');
        Route::get('/media/{mediaItem}/thumb', [PanelMediaController::class, 'thumbnail'])->name('media.thumb');
        Route::get('/media/{mediaItem}', [PanelMediaController::class, 'view'])->name('media.view');
        Route::get('/media/{mediaItem}/download', [PanelMediaController::class, 'download'])->name('media.download');
    });
});

Route::prefix('e/{slug}')->name('guest.')->group(function () {
    Route::get('/', EventExperience::class)->name('event');
    Route::post('/photos', [GuestMediaController::class, 'uploadPhoto'])
        ->middleware('throttle:60,1')
        ->name('media.photos');
    Route::post('/video', [GuestMediaController::class, 'uploadVideo'])
        ->middleware('throttle:20,1')
        ->name('media.video');
    Route::get('/media/{mediaItem}/thumb', [GuestMediaController::class, 'thumbnail'])->name('media.thumb');
    Route::get('/media/{mediaItem}', [GuestMediaController::class, 'view'])->name('media.view');
    Route::get('/media/{mediaItem}/download', [GuestMediaController::class, 'download'])->name('media.download');
});
