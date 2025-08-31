<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SppdController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;



Route::get("/login", [AuthController::class, "loginPage"])->name('login');
Route::post("/login", [AuthController::class, "login"])->name('login.post');


Route::middleware('auth')->group(function () {
    Route::get("/", [DashboardController::class, "index"])->name('dashboard');
    Route::get("/profile", [ProfileController::class, "index"])->name('profile');
    Route::post("/profile", [ProfileController::class, "update"])->name('profile.update');
    Route::put("/profile/password", [ProfileController::class, "updatePassword"])->name('profile.password.update');



    Route::resource('users', UserController::class);
    Route::resource('kegiatans', KegiatanController::class);

    Route::post("/send-reminder", [DashboardController::class, "sendReminder"])->name('send.reminder');


    Route::prefix('application')->group(function () {


        Route::post('/send-email', [ApplicationController::class, 'sendEmail'])
            ->name('applications.send-email');

        Route::get('/', [ApplicationController::class, "index"])->name('application.index');
        Route::get('/create', [ApplicationController::class, "create"])->name('application.create');
        Route::post("/store", [ApplicationController::class, "store"])->name('applications.store');
        Route::post("/download/sp/{id}", [ApplicationController::class, "downloadSp"])->name('applications.download.surat-pernyataan');

        Route::post('/generate/sp', [ApplicationController::class, 'generateSp'])
            ->name('surat-pernyataan.generate');

        Route::get('/surat-pernyataan/{id}/download', [ApplicationController::class, 'downloadSp'])
            ->name('surat-pernyataan.download');


        Route::post('/sppd/generate', [SppdController::class, 'generateSppd'])
            ->name('sppd.generate');

        // Save laporan harian data
        Route::post('/sppd/save-laporan', [SppdController::class, 'saveLaporanHarian'])
            ->name('sppd.save-laporan');

        // Get SPPD data (for editing)
        Route::get('/sppd/{id}', [SppdController::class, 'show'])
            ->name('sppd.show');

        // Update SPPD data
        Route::put('/sppd/{id}', [SppdController::class, 'update'])
            ->name('sppd.update');

        // Delete SPPD
        Route::delete('/sppd/{id}', [SppdController::class, 'destroy'])
            ->name('sppd.destroy');


        Route::post("/sppd/save-temuan", [ApplicationController::class, "saveHasilTemuanEloquent"]);


        Route::get('/sppd/download/{id}', [ApplicationController::class, 'downloadSppd'])->name('sppd.download');
        Route::delete("/destroy/{id}", [ApplicationController::class, "destroy"])->name('application.destroy');

        Route::post('auth/signout', [AuthController::class, "logout"])->name('auth.signout');


    });




});
