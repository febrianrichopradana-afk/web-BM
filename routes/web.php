<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\AlatBeratController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\VerifikasiController;

// Autentikasi API Sanctum
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Halaman utama/login/register
Route::get('/', fn() => view('login'));
Route::get('/login', fn() => view('login'))->name('login');
Route::get('/regis', fn() => view('regis'))->name('regis');

Route::post('/regis', [AuthController::class, 'regis']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/LogOut', [AuthController::class, 'LogOut']);


// Dashboard dan data


// ==============================
// 🛠 Peminjaman Alat Berat
// ==============================

// Form input peminjaman

// Proses penyimpanan data peminjaman
Route::post('/submit-surat', [PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');

// Generate dan tampilkan PDF surat peminjaman
Route::get('/peminjaman/{id}/pdf', [PeminjamanController::class, 'generatePdf'])->name('peminjaman.pdf');


// ==============================
// 📁 API Resource Alat & Dokumen
// ==============================
Route::apiResource('alat-berat', AlatBeratController::class);
Route::apiResource('document', DocumentController::class);

// ==============================
// 🧹 Route Opsional (Komentar)
// ==============================
// Route::get('/PinjamAlat', fn () => view('PinjamAlat'))->name('PinjamAlat');
// Route::get('/Alat', fn () => view('Alat'))->name('Alat');
Route::post('/alat-berat/{id}/update-status', [AlatBeratController::class, 'updateStatus'])->name('alat-berat.updateStatus');
Route::post('/alat-berat/{id}/update-jumlah-unit', [AlatBeratController::class, 'updateJumlahUnit'])->name('alat-berat.updateJumlahUnit');

Route::post('/komentar', [KomentarController::class, 'store'])->name('komentar.store');



Route::group(['middleware' => ['auth', 'check_role:admin,staff']], function () {
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/home', [AlatBeratController::class, 'tampilkanPortfolio'])->name('portfolio');
    Route::get('/data', [DocumentController::class, 'index'])->name('data');
    Route::get('/upload', fn() => view('upload'))->name('upload');
    Route::get('/riwayat', [PeminjamanController::class, 'riwayat'])->name('riwayat');
    Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
});

Route::group(['middleware' => ['auth', 'check_role:pengguna', 'check_status:valid']], function () {
    Route::get('/pengguna', [AlatBeratController::class, 'tampilkanPortfolioUser'])->name('portfolioUser');
});

Route::group(['middleware' => ['auth', 'check_role:pengguna']], function () {
    Route::get('/verify', [VerifikasiController::class, 'index']);
    Route::post('/verify', [VerifikasiController::class, 'store']);
    Route::get('/verify/{unique_id}', [VerifikasiController::class, 'show']);
    Route::put('/verify/{unique_id}', [VerifikasiController::class, 'update']);
});

Route::get('/lupa-password', [VerifikasiController::class, 'formLupaPassword'])->name('password.request');
Route::post('/lupa-password', [VerifikasiController::class, 'kirimOtpReset'])->name('password.email');
Route::get('/reset-password/{unique_id}', [VerifikasiController::class, 'formResetPassword'])->name('password.verify');
Route::post('/reset-password/{unique_id}', [VerifikasiController::class, 'resetPassword'])->name('password.update');

Route::group(['middleware' => ['auth', 'check_role:admin']], function () {
    Route::get('/adminkomentar', [KomentarController::class, 'tampilKomentar'])->name('admin.komentar');
    Route::delete('/dokumen/{id}', [DocumentController::class, 'destroy'])->name('dokumen.destroy');
});



// Route::get('/', function () {
//     return redirect(route('admin.dashboard'));
// });

// Route::get('/das', function () {
//     return redirect(route('admin.dashboard'));
// });

// Route::name('admin.')->prefix('admin')->middleware('auth')->group(function () {
//     Route::get('dashboard', 'DashboardController')->name('dashboard');

//     Route::get('users/roles', 'UserController@roles')->name('users.roles');
//     Route::resource('users', 'UserController', [
//         'names' => [
//             'index' => 'users'
//         ]
//     ]);
// });

// Route::middleware('auth')->get('logout', function () {
//     Auth::logout();
//     return redirect(route('login'))->withInfo('You have successfully logged out!');
// })->name('logout');
// Auth::routes(['verify' => true]);

// Route::name('js.')->group(function () {
//     Route::get('dynamic.js', 'JsController@dynamic')->name('dynamic');
// });

// // Get authenticated user
// Route::get('users/auth', function () {
//     return response()->json(['user' => Auth::check() ? Auth::user() : false]);
// });
