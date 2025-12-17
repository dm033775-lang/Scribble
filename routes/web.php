<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\OTPMail;


Route::get('/send-otp-test', function () {
    $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

    Mail::to('jilabrador019@gmail.com')->send(new OTPMail($otp, 'Moreno'));

    return "OTP Sent Successfully!";
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::resource('folders', FolderController::class);
    Route::resource('notes', NoteController::class);
    /*
        ->only(['index', 'store', 'show']);
        */
});


/*
|--------------------------------------------------------------------------
| Static / Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
