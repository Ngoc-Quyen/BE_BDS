<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/login', [AuthController::class, 'login'***REMOVED***;
Route::post('/signin', [AuthController::class, 'signin'***REMOVED***;

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'***REMOVED***;
    Route::get('/me', [AuthController::class, 'me'***REMOVED***;

    // User management routes
    Route::get('/users', [AuthController::class, 'getUserList'***REMOVED***;
    Route::get('/users/{id}', [AuthController::class, 'getUserDetail'***REMOVED***;
    Route::put('/users/{id}', [AuthController::class, 'updateUser'***REMOVED***;
    Route::delete('/users/{id}', [AuthController::class, 'deleteUser'***REMOVED***;
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
