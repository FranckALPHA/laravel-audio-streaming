<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;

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

Route::view('/', 'landing');

Route::get('/debug-upload', function() {
    return [
        'upload_max_filesize' => ini_get('upload_max_filesize'),
        'post_max_size' => ini_get('post_max_size'),
    ];
});

Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'fr'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

use App\Http\Controllers\AuthController;

Route::get('/auth/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/auth/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/auth/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/auth/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/auth/verify', [AuthController::class, 'showVerify'])->middleware('auth')->name('verification.notice');
Route::post('/auth/verify', [AuthController::class, 'verify'])->middleware('auth')->name('verification.verify');

Route::get('/auth/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/auth/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/auth/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::resource('Produits',ProduitController::class);

use App\Http\Controllers\AppController;
use App\Http\Controllers\SettingsController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/app', [AppController::class, 'home'])->name('app.home');
    Route::get('/app/search', [AppController::class, 'search'])->name('app.search');
    Route::get('/app/artists', [AppController::class, 'artists'])->name('app.artists');
    Route::get('/app/artists/{id}', [AppController::class, 'artist'])->name('app.artist');
    Route::get('/app/albums', [AppController::class, 'albums'])->name('app.albums');
    Route::get('/app/albums/{id}', [AppController::class, 'album'])->name('app.album');
    Route::get('/app/tracks', [AppController::class, 'tracks'])->name('app.tracks');
    Route::get('/app/liked-songs', [AppController::class, 'likedSongs'])->name('app.liked-songs');
    Route::get('/app/playlists', [AppController::class, 'playlists'])->name('app.playlists');
    Route::post('/app/playlists', [AppController::class, 'storePlaylist'])->name('app.playlists.store');
    Route::post('/app/playlists/{id}/tracks', [AppController::class, 'addTrackToPlaylist'])->name('app.playlists.tracks.store');
    Route::post('/app/playlists/{id}/like', [AppController::class, 'togglePlaylistLike'])->name('app.playlists.like');
    Route::get('/app/playlists/{id}', [AppController::class, 'playlist'])->name('app.playlist');
    Route::post('/app/tracks/{id}/like', [AppController::class, 'toggleTrackLike'])->name('app.tracks.like');
    Route::get('/app/abonnements', [AppController::class, 'abonnements'])->name('app.abonnements');
    Route::get('/app/streamings', [AppController::class, 'streamings'])->name('app.streamings');
    Route::get('/app/settings', [SettingsController::class, 'index'])->name('app.settings');
    Route::get('/app/submit-album', [AppController::class, 'submitAlbum'])->name('app.submit-album');
    Route::post('/app/submit-album', [AppController::class, 'storeAlbum'])->name('app.submit-album.post');
    Route::get('/app/moderation', [AppController::class, 'moderation'])->name('app.moderation');
    Route::post('/app/moderation/artists', [AppController::class, 'storeArtist'])->name('app.moderation.artists.store');
    Route::post('/app/moderation/artists/{id}/approve', [AppController::class, 'approveArtist'])->name('app.moderation.artists.approve');
    Route::post('/app/moderation/genres', [AppController::class, 'storeGenre'])->name('app.moderation.genres.store');
    Route::post('/app/moderation/genres/{id}/delete', [AppController::class, 'destroyGenre'])->name('app.moderation.genres.destroy');
    Route::post('/app/moderation/artists/{id}/delete', [AppController::class, 'destroyArtist'])->name('app.moderation.artists.destroy');
    
    Route::get('/app/artist/create', [AppController::class, 'createArtistProfile'])->name('app.artist.create');
    Route::post('/app/artist/create', [AppController::class, 'storeArtistProfile'])->name('app.artist.store');
    Route::get('/app/artists/{id}', [AppController::class, 'showArtist'])->name('app.artist');
    Route::post('/app/moderation/albums/{id}/approve', [AppController::class, 'approveAlbum'])->name('app.moderation.albums.approve');
    Route::post('/app/moderation/albums/{id}/reject', [AppController::class, 'rejectAlbum'])->name('app.moderation.albums.reject');
    Route::post('/app/moderation/tracks/{id}/approve', [AppController::class, 'approveTrack'])->name('app.moderation.tracks.approve');
    Route::post('/app/moderation/tracks/{id}/reject', [AppController::class, 'rejectTrack'])->name('app.moderation.tracks.reject');
    Route::post('/app/moderation/albums/{id}/delete', [AppController::class, 'destroyAlbum'])->name('app.moderation.albums.destroy');
    Route::post('/app/moderation/tracks/{id}/delete', [AppController::class, 'destroyTrack'])->name('app.moderation.tracks.destroy');
    
    Route::get('/app/moderation/albums/{id}/edit', [AppController::class, 'editAlbum'])->name('app.moderation.albums.edit');
    Route::get('/app/moderation/tracks/{id}/edit', [AppController::class, 'editTrack'])->name('app.moderation.tracks.edit');
    Route::get('/app/moderation/artists/{id}/edit', [AppController::class, 'editArtist'])->name('app.moderation.artists.edit');
    Route::get('/app/moderation/genres/{id}/edit', [AppController::class, 'editGenre'])->name('app.moderation.genres.edit');
    
    Route::post('/app/moderation/albums/{id}/update', [AppController::class, 'updateAlbum'])->name('app.moderation.albums.update');
    Route::post('/app/moderation/tracks/{id}/update', [AppController::class, 'updateTrack'])->name('app.moderation.tracks.update');
    Route::post('/app/moderation/artists/{id}/update', [AppController::class, 'updateArtist'])->name('app.moderation.artists.update');
    Route::post('/app/moderation/genres/{id}/update', [AppController::class, 'updateGenre'])->name('app.moderation.genres.update');
    
    Route::post('/app/moderation/users/store-moderator', [AppController::class, 'storeModerator'])->name('app.moderation.users.store-moderator');
    Route::post('/app/moderation/users/{id}/toggle-role', [AppController::class, 'toggleUserRole'])->name('app.moderation.users.toggle-role');
    Route::post('/app/moderation/users/{id}/delete', [AppController::class, 'destroyUser'])->name('app.moderation.users.destroy');
    Route::post('/app/settings/profile', [SettingsController::class, 'updateProfile'])->name('app.settings.profile');
    Route::post('/app/settings/password', [SettingsController::class, 'updatePassword'])->name('app.settings.password');
    Route::post('/app/settings/avatar', [SettingsController::class, 'updateAvatar'])->name('app.settings.avatar');
    Route::post('/app/settings/theme', [SettingsController::class, 'updateTheme'])->name('app.settings.theme');
    Route::post('/app/settings/privacy', [SettingsController::class, 'updatePrivacy'])->name('app.settings.privacy');
    Route::post('/app/settings/account/anonymize', [SettingsController::class, 'anonymizeAccount'])->name('app.settings.anonymize');
});
