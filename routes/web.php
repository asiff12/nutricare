<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\RekomendasiMenuIssueController;
use App\Http\Controllers\KebutuhanDapurController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\ResepMakananController;
use App\Http\Controllers\AlergiController;
use App\Http\Controllers\DietPasienController;
use App\Http\Controllers\AturanDietController;
use App\Http\Controllers\SubstitusiController;
use App\Http\Controllers\PasienImportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
});

// Redirect root to dashboard
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard (role-based)
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->role === 'admin') {
            return redirect('/pasien');
        } elseif ($user->role === 'dapur') {
            return redirect('/kebutuhan-dapur');
        } else {
            return redirect('/rekomendasi');
        }
    })->name('dashboard');

// Kebutuhan Dapur (USER & DAPUR Roles)
    Route::middleware('role:user,dapur')->group(function () {
        Route::get('/kebutuhan-dapur', [KebutuhanDapurController::class, 'index']);
    });

    // Rekomendasi (USER Role)
    Route::middleware('role:user')->group(function () {
        Route::get('/rekomendasi', [RekomendasiController::class, 'index']);
        Route::get('/rekomendasi/{pasienId}', [RekomendasiController::class, 'show']);
        Route::post('/rekomendasi/{pasienId}/regenerate', [RekomendasiController::class, 'regenerate']);
        Route::get('/rekomendasi/{pasienId}/menu', [RekomendasiController::class, 'showMenuDetail']);
        Route::post('/rekomendasi/analyze-all-patients', [RekomendasiController::class, 'analyzeAllPatients']);
        Route::get('/api/rekomendasi/{pasienId}', [RekomendasiController::class, 'api']);

        // Rekomendasi Menu Issues
        Route::get('/rekomendasi-menu-issues', [RekomendasiMenuIssueController::class, 'index']);
        Route::get('/rekomendasi-menu-issues/{issueId}/select-substitution', [RekomendasiMenuIssueController::class, 'selectSubstitution']);
        Route::post('/rekomendasi-menu-issues/{issueId}/store-substitution', [RekomendasiMenuIssueController::class, 'storeSubstitution']);
        Route::post('/rekomendasi-menu-issues/auto-generate', [RekomendasiMenuIssueController::class, 'autoGenerateAll']);
        Route::post('/rekomendasi-menu-issues/{issueId}/auto-substitution', [RekomendasiMenuIssueController::class, 'autoSubstitution']);
        Route::post('/rekomendasi-menu-issues/{issueId}/reject', [RekomendasiMenuIssueController::class, 'reject']);

        // Substitusi Bahan Dasar
        Route::get('/substitusi', [SubstitusiController::class, 'index'])->name('substitusi.index');
        Route::post('/substitusi', [SubstitusiController::class, 'store'])->name('substitusi.store');
    });

    // ADMIN ROUTES
    Route::middleware('role:admin')->group(function () {
        // CRUD User Management
        Route::get('/user', [UserController::class, 'index']);
        Route::get('/user/create', [UserController::class, 'create']);
        Route::post('/user', [UserController::class, 'store']);
        Route::get('/user/{id}/edit', [UserController::class, 'edit']);
        Route::put('/user/{id}', [UserController::class, 'update']);
        Route::delete('/user/{id}', [UserController::class, 'destroy']);
        Route::post('/user/{id}/reset-password', [UserController::class, 'resetPassword']);

        // CRUD Pasien
        Route::get('/pasien', [PasienController::class, 'index']);
        Route::get('/pasien/create', [PasienController::class, 'create']);
        Route::post('/pasien', [PasienController::class, 'store']);
        Route::get('/pasien/{id}/edit', [PasienController::class, 'edit']);
        Route::put('/pasien/{id}', [PasienController::class, 'update']);
        Route::delete('/pasien/{id}', [PasienController::class, 'destroy']);

        // Import Pasien
        Route::get('/pasien/import', [PasienImportController::class, 'show']);
        Route::get('/pasien/import/template', [PasienImportController::class, 'downloadTemplate']);
        Route::post('/pasien/import/preview', [PasienImportController::class, 'uploadAndPreview']);
        Route::post('/pasien/import/confirm', [PasienImportController::class, 'confirm']);

        // CRUD Resep Makanan
        Route::get('/resep', [ResepMakananController::class, 'index']);
        Route::get('/resep/create', [ResepMakananController::class, 'create']);
        Route::post('/resep', [ResepMakananController::class, 'store']);
        Route::get('/resep/{id}/edit', [ResepMakananController::class, 'edit']);
        Route::put('/resep/{id}', [ResepMakananController::class, 'update']);
        Route::delete('/resep/{id}', [ResepMakananController::class, 'destroy']);

        // CRUD Alergi
        Route::get('/alergi', [AlergiController::class, 'index']);
        Route::get('/alergi/create', [AlergiController::class, 'create']);
        Route::post('/alergi', [AlergiController::class, 'store']);
        Route::delete('/alergi/{id}', [AlergiController::class, 'destroy']);

        // CRUD Diet Pasien
        Route::get('/diet-pasien', [DietPasienController::class, 'index']);
        Route::get('/diet-pasien/create', [DietPasienController::class, 'create']);
        Route::post('/diet-pasien', [DietPasienController::class, 'store']);
        Route::get('/diet-pasien/{id}/edit', [DietPasienController::class, 'edit']);
        Route::put('/diet-pasien/{id}', [DietPasienController::class, 'update']);
        Route::delete('/diet-pasien/{id}', [DietPasienController::class, 'destroy']);

        // CRUD Aturan Diet
        Route::get('/aturan-diet', [AturanDietController::class, 'index']);
        Route::get('/aturan-diet/create', [AturanDietController::class, 'create']);
        Route::post('/aturan-diet', [AturanDietController::class, 'store']);
        Route::get('/aturan-diet/{id}/edit', [AturanDietController::class, 'edit']);
        Route::put('/aturan-diet/{id}', [AturanDietController::class, 'update']);
        Route::delete('/aturan-diet/{id}', [AturanDietController::class, 'destroy']);
    });
});