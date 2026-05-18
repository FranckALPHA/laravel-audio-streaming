<?php

use App\Http\Controllers\Api\AbonnementController;
use App\Http\Controllers\Api\AlbumController;
use App\Http\Controllers\Api\ArtistController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PlaylistController;
use App\Http\Controllers\Api\StreamingController;
use App\Http\Controllers\Api\TrackController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('artists', ArtistController::class)->except(['destroy']);
    Route::apiResource('albums', AlbumController::class)->except(['destroy']);
    Route::apiResource('tracks', TrackController::class)->except(['destroy']);
    Route::apiResource('playlists', PlaylistController::class)->except(['destroy']);
    Route::apiResource('abonnements', AbonnementController::class)->except(['destroy']);
    Route::apiResource('streamings', StreamingController::class)->except(['destroy']);
    Route::post('tracks/{track}/like', [TrackController::class, 'toggleLike']);
    Route::delete('tracks/{track}/like', [TrackController::class, 'unlike']);
    Route::post('playlists/{playlist}/like', [PlaylistController::class, 'toggleLike']);
    Route::delete('playlists/{playlist}/like', [PlaylistController::class, 'unlike']);
    Route::delete('playlists/{playlist}', [PlaylistController::class, 'destroy']);
    Route::delete('abonnements/{abonnement}', [AbonnementController::class, 'destroy']);
    Route::delete('streamings/{streaming}', [StreamingController::class, 'destroy']);

    Route::middleware('role:admin')->group(function () {
        Route::delete('artists/{artist}', [ArtistController::class, 'destroy']);
        Route::delete('albums/{album}', [AlbumController::class, 'destroy']);
        Route::delete('tracks/{track}', [TrackController::class, 'destroy']);
    });
});
