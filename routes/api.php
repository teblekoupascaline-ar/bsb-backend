<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForumController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// --- ROUTES PUBLIQUES (Tout le monde peut voir) ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/categories', [ForumController::class, 'getCategories']);
Route::get('/posts', [ForumController::class, 'getPosts']);

// --- ROUTES PROTÉGÉES (Il faut être connecté) ---
Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/posts', [ForumController::class, 'storePost']);
});



Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/posts', [ForumController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/posts', [ForumController::class, 'store']);
    Route::post('/logout', [AuthController::class, 'logout']);
});