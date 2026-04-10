<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RecipientController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 🔐 AUTH
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// 🔒 PROTECTED ROUTES (butuh token)
Route::middleware('auth:sanctum')->group(function () {

    // 👤 GET USER LOGIN
    Route::get('/user', function (Request $request) {
        return response()->json($request->user());
    });

    // 🚪 LOGOUT
    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil',
        ]);
    });

                                                                             // 👤 MUSTAHIK
    Route::get('/mustahik', [RecipientController::class, 'index']);           // ambil data
    Route::post('/mustahik', [RecipientController::class, 'store']);          // tambah data
    Route::get('/mustahik/{id}', [RecipientController::class, 'show']);       // detail
    Route::put('/mustahik/{id}', [RecipientController::class, 'update']);     // update
    Route::delete('/mustahik/{id}', [RecipientController::class, 'destroy']); // hapus

});
