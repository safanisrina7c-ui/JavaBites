<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\ApiDirectoryController;
use App\Http\Controllers\ApiKulinerController;
use App\Http\Controllers\ApiChefController;
use App\Http\Controllers\ApiRestoranController;
use App\Http\Controllers\ApiUmkmController;
use App\Http\Controllers\ApiUlasanController;
use App\Http\Controllers\ApiFavoritController;
use App\Http\Controllers\SupportMessageController;

use App\Http\Controllers\CookingClassController;
use App\Http\Controllers\ClassEnrollmentController;
use App\Http\Controllers\ClassEnrollmentHistoryController;
use App\Http\Controllers\ClassPaymentController;
use App\Http\Controllers\AdminClassPaymentController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProvinsiController;
use App\Http\Controllers\DaerahController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\ChefController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\KulinerController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\Api\MidtransSnapController;
use Illuminate\Http\Request;

// ==================================================
// AUTHENTICATION
// ==================================================

Route::post('/login', [ApiAuthController::class, 'login']);
Route::post('/register', [RegisterController::class, 'store']);

Route::post('/admin/login', [ApiAuthController::class, 'adminLogin']);
Route::post('/admin/google/exchange', [GoogleController::class, 'exchange']);
Route::post('/google/exchange', [GoogleController::class, 'exchangeUser']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [ApiAuthController::class, 'logout']);
    Route::get('/user', [ApiAuthController::class, 'user']);
    Route::post('/support-messages', [SupportMessageController::class, 'store']);
});



// ==================================================
// DIREKTORI PROVINSI DAN DAERAH
// ==================================================

Route::get('/provinsis', [ApiDirectoryController::class, 'provinces']);
Route::get('/daerahs', [ApiDirectoryController::class, 'regions']);


// ==================================================
// RESTORAN, UMKM, KULINER & CHEF
// ==================================================

Route::get('/restorans', [ApiRestoranController::class, 'index']);
Route::get('/umkms', [ApiUmkmController::class, 'index']);
Route::get('/chefs', [ApiChefController::class, 'index']);

Route::get('/kuliners', [ApiKulinerController::class, 'index']);
Route::get('/kuliners/slug/{slug}', [ApiKulinerController::class, 'showBySlug']);
Route::get('/kuliners/{kuliner}', [ApiKulinerController::class, 'show']);

Route::get('/kuliners/{kuliner}/ulasan', [ApiUlasanController::class, 'index']);
Route::post('/kuliners/{kuliner}/ulasan', [ApiUlasanController::class, 'store']);


// ==================================================
// FAVORIT KULINER (USER LOGIN)
// ==================================================

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/favorits', [ApiFavoritController::class, 'index']);
    Route::post('/kuliners/{idKuliner}/favorit', [ApiFavoritController::class, 'store']);
    Route::delete('/kuliners/{idKuliner}/favorit', [ApiFavoritController::class, 'destroy']);
});


// ==================================================
// KELAS MEMASAK, PENDAFTARAN & PEMBAYARAN
// ==================================================

Route::get('/cooking-classes', [CookingClassController::class, 'index']);

// Endpoint pembuatan Snap token untuk form booking di halaman web
Route::post('/midtrans/snap-token', [MidtransSnapController::class, 'createSnapToken']);
Route::post('/midtrans/update-status', [MidtransSnapController::class, 'updateStatus']);

Route::middleware('auth:sanctum')->group(function () {
    // Jadwal & pendaftaran kelas
    Route::get('/my-class-schedules', [CookingClassController::class, 'mySchedules']);
    Route::post('/class-enrollments', [ClassEnrollmentController::class, 'store']);
    Route::get('/class-enrollments/history', [ClassEnrollmentHistoryController::class, 'index']);

    // Pembayaran peserta (Midtrans Snap & upload bukti sementara)
    Route::get('/class-payments', [ClassPaymentController::class, 'index']);
    Route::post('/class-payments/{paymentId}/snap', [ClassPaymentController::class, 'createSnap']);
    Route::post('/class-payments/{paymentId}/proof', [ClassPaymentController::class, 'uploadProof']);
});

// Webhook notifikasi pembayaran Midtrans (dipanggil server Midtrans)
Route::post('/midtrans/notification', [MidtransNotificationController::class, 'handle'])
    ->middleware('throttle:60,1');


// ==================================================
// ADMIN PANEL & VERIFIKASI PEMBAYARAN
// ==================================================

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', DashboardController::class);

    Route::apiResource('provinsis', ProvinsiController::class)->except(['show', 'create', 'store']);
    Route::get('/provinsis', [ProvinsiController::class, 'index']);
    Route::post('/provinsis', [ProvinsiController::class, 'store']);
    Route::get('/provinsis/{id}', [ProvinsiController::class, 'edit']);
    Route::put('/provinsis/{id}', [ProvinsiController::class, 'update']);
    Route::delete('/provinsis/{id}', [ProvinsiController::class, 'destroy']);

    Route::get('/daerahs', [DaerahController::class, 'index']);
    Route::post('/daerahs', [DaerahController::class, 'store']);
    Route::get('/daerahs/{id}', [DaerahController::class, 'edit']);
    Route::put('/daerahs/{id}', [DaerahController::class, 'update']);
    Route::delete('/daerahs/{id}', [DaerahController::class, 'destroy']);

    Route::get('/kategoris', [KategoriController::class, 'index']);
    Route::post('/kategoris', [KategoriController::class, 'store']);
    Route::get('/kategoris/{id}', [KategoriController::class, 'edit']);
    Route::put('/kategoris/{id}', [KategoriController::class, 'update']);
    Route::delete('/kategoris/{id}', [KategoriController::class, 'destroy']);

    Route::get('/kuliners', [KulinerController::class, 'index']);
    Route::post('/kuliners', [KulinerController::class, 'store']);
    Route::get('/kuliners/{id}', [KulinerController::class, 'edit']);
    Route::put('/kuliners/{id}', [KulinerController::class, 'update']);
    Route::delete('/kuliners/{id}', [KulinerController::class, 'destroy']);

    Route::get('/reseps', [ResepController::class, 'index']);
    Route::post('/reseps', [ResepController::class, 'store']);
    Route::get('/reseps/{id}', [ResepController::class, 'edit']);
    Route::put('/reseps/{id}', [ResepController::class, 'update']);
    Route::delete('/reseps/{id}', [ResepController::class, 'destroy']);

    Route::get('/ulasans', [UlasanController::class, 'index']);
    Route::post('/ulasans', [UlasanController::class, 'store']);
    Route::get('/ulasans/{id}', [UlasanController::class, 'edit']);
    Route::put('/ulasans/{id}', [UlasanController::class, 'update']);
    Route::delete('/ulasans/{id}', [UlasanController::class, 'destroy']);

    Route::get('/chefs', [ChefController::class, 'index']);
    Route::post('/chefs', [ChefController::class, 'store']);
    Route::get('/chefs/{chef}', [ChefController::class, 'edit']);
    Route::put('/chefs/{chef}', [ChefController::class, 'update']);
    Route::delete('/chefs/{chef}', [ChefController::class, 'destroy']);
    Route::patch('/chefs/{chef}/status', [ChefController::class, 'toggleStatus']);

    Route::get('/users', [AdminUserController::class, 'index']);
    Route::put('/users/{user}/role', [AdminUserController::class, 'updateRole']);

    Route::get('/profile', [AdminProfileController::class, 'edit']);
    Route::put('/profile', [AdminProfileController::class, 'update']);

    Route::get('/class-payments', [AdminClassPaymentController::class, 'index']);
    Route::post('/class-payments/{paymentId}/review', [AdminClassPaymentController::class, 'review']);

    Route::get('/support-messages', [SupportMessageController::class, 'index']);
    Route::post('/support-messages/{pesanBantuan}/replies', [SupportMessageController::class, 'reply']);
});