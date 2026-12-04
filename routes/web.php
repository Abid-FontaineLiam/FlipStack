<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeckController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

// Accueil
Route::get('/', [HomeController::class, 'index']);

// Authentification
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);

// Tableau de bord « Mes paquets »
Route::get('/dashboard', [DashboardController::class, 'index']);

// Paquets (CRUD complet) — /decks/create avant /decks/{deck}
Route::get('/decks', [DeckController::class, 'index']);
Route::get('/decks/create', [DeckController::class, 'create']);
Route::post('/decks', [DeckController::class, 'store']);
Route::get('/decks/{deck}', [DeckController::class, 'show']);
Route::get('/decks/{deck}/edit', [DeckController::class, 'edit']);
Route::patch('/decks/{deck}', [DeckController::class, 'update']);
Route::delete('/decks/{deck}', [DeckController::class, 'destroy']);

// Cartes d'un paquet
Route::get('/decks/{deck}/cards/create', [CardController::class, 'create']);
Route::post('/decks/{deck}/cards', [CardController::class, 'store']);
Route::get('/cards/{card}/edit', [CardController::class, 'edit']);
Route::patch('/cards/{card}', [CardController::class, 'update']);
Route::delete('/cards/{card}', [CardController::class, 'destroy']);

// Thèmes
Route::get('/tags/{tag}', [TagController::class, 'show']);

// Révision (notation style Anki)
Route::get('/decks/{deck}/review', [ReviewController::class, 'create']);
Route::post('/cards/{card}/reviews', [ReviewController::class, 'store']);
