<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\KeycloakController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('auth/keycloak',        [KeycloakController::class, 'redirect'])->name('keycloak.login');
Route::get('auth/keycloak/callback', [KeycloakController::class, 'callback'])->name('keycloak.callback');
Route::post('logout',              [KeycloakController::class, 'logout'])->name('logout');

Route::middleware('auth')->get('/dashboard', function () {
    return view('dashboard');
});
