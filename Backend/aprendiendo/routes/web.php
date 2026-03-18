<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\UserAccountController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\ListingOfferController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NotificationSeenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RealtorListingAcceptOfferController;
use App\Http\Controllers\RealtorListingImageController;
use App\Http\Controllers\RealtroListingController;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,

    ]);
});



Route::get('/Index',[IndexController::class,'Index']);
Route::get('/Show',[IndexController::class,'show']);

Route::resource('listings.offers', ListingOfferController::class)
    ->middleware('auth')
    ->only(['store']);

// Route::resource('listings',ListingController::class)
//     ->only(['create','store']) // Solo las acciones de crear, almacenar, actualizar y editar son accesibles para usuarios autenticados.
    // ->middleware('auth');
Route::resource('listings',ListingController::class)
    ->only(['index', 'show']); // Las acciones de indexar y mostrar son accesibles para todos los usuarios, sin necesidad de autenticación.

Route::resource('notification', NotificationController::class)
    ->middleware('auth')
    ->only(['index' ]);

Route::put(
    'notification/{notification}/seen',
    NotificationSeenController::class
)->middleware('auth')->name('notification.seen');

Route::get('login',[AuthController::class,'create'])
    ->name('login');
Route::post('login',[AuthController::class,'store'])
    ->name('login.store');

Route::delete('logout',[AuthController::class,'destroy'])
    ->name('logout');

Route::get('/email/verify', function () {
    return inertia('Auth/VerifyEmail');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request){
    $request->fulfill();

    return redirect()->route('listings.index')
        ->with('success', 'Email verified successfully.');
})
    ->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return redirect()->back()->with('success', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::resource('user-account', UserAccountController::class)
    ->only(['create','store']);

require __DIR__.'/auth.php';

Route::prefix('realtro')
    ->name('realtro.') // prefijo para las rutas
    ->middleware(['auth', 'verified']) // middleware para proteger las rutas
    ->group(function(){ // agrupar las rutas bajo el prefijo y middleware
        Route::resource('listings', RealtroListingController::class)
            // ->only(['index', 'destroy','edit','update', 'create','store'])
            ->withTrashed(); 
        
        Route::name('listings.restore')
            ->put(
                'listings/{listing}/restore',
                [RealtroListingController::class, 'restore']
            )->withTrashed();
        Route::name('offer.accept')->put('offer/{offer}/accept', RealtorListingAcceptOfferController::class);

        Route::resource('listings.images', RealtorListingImageController::class)
            ->only(['create','store','destroy']);
    });