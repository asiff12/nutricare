<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\RekomendasiMenuIssueController;
use App\Http\Controllers\KebutuhanDapurController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\ResepMakananController;
use App\Http\Controllers\AlergiController;
use App\Http\Controllers\DietPasienController;
use App\Http\Controllers\AturanDietController;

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

Route::get('/', function () {
    return redirect('/rekomendasi');
});

// Dashboard (deprecated - redirects to rekomendasi)
Route::get('/dashboard', function () {
    return redirect('/rekomendasi');
});

// Rekomendasi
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
Route::post('/rekomendasi-menu-issues/{issueId}/reject', [RekomendasiMenuIssueController::class, 'reject']);

// Kebutuhan Dapur
Route::get('/kebutuhan-dapur', [KebutuhanDapurController::class, 'index']);

// CRUD Pasien
Route::get('/pasien', [PasienController::class, 'index']);
Route::get('/pasien/create', [PasienController::class, 'create']);
Route::post('/pasien', [PasienController::class, 'store']);
Route::get('/pasien/{id}/edit', [PasienController::class, 'edit']);
Route::put('/pasien/{id}', [PasienController::class, 'update']);
Route::delete('/pasien/{id}', [PasienController::class, 'destroy']);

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