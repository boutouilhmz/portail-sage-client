<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\FactureController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ArticleController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Routes publiques (sans authentification)
Route::post('/login', [AuthController::class, 'login']);

Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API Portail Sage Client fonctionne !',
        'version' => '1.0.0'
    ]);
});

// Routes protégées (avec authentification)
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    // Routes Clients
    Route::prefix('clients')->group(function () {
        Route::get('/', [ClientController::class, 'index']);
        Route::get('/{clientId}', [ClientController::class, 'show']);
        Route::get('/{clientId}/contacts', [ClientController::class, 'contacts']);
        Route::get('/{clientId}/factures', [FactureController::class, 'byClient']);
    });

    // Routes Factures
    Route::prefix('factures')->group(function () {
        Route::get('/', [FactureController::class, 'index']);
        Route::get('/{factureId}', [FactureController::class, 'show']);
        Route::get('/{factureId}/download', [FactureController::class, 'download']);
    });

    // Routes Articles/Produits
    Route::prefix('articles')->group(function () {
        Route::get('/', [ArticleController::class, 'index']);
        Route::get('/{articleRef}', [ArticleController::class, 'show']);
    });
});
