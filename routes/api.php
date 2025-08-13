<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PropertyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

// Property routes (public for testing)
Route::get('/properties', [PropertyController::class, 'getPropertyList'***REMOVED***;
Route::get('/properties/{id}', [PropertyController::class, 'getPropertyDetail'***REMOVED***;

// Protected routes
Route::middleware([\App\Http\Middleware\ApiAuthentication::class***REMOVED***->group(function () {
    // Property management
    Route::post('/properties', [PropertyController::class, 'createProperty'***REMOVED***;
    Route::post('/properties/{id}', [PropertyController::class, 'updateProperty'***REMOVED***;
    Route::delete('/properties/{id}', [PropertyController::class, 'deleteProperty'***REMOVED***;
    Route::post('/properties/{id}/images', [PropertyController::class, 'uploadImages'***REMOVED***;
    Route::delete('/properties/{id}/images/{image_id}', [PropertyController::class, 'deleteImage'***REMOVED***;

    // Auth management
    Route::post('/logout', [AuthController::class, 'logout'***REMOVED***;
    Route::get('/me', [AuthController::class, 'me'***REMOVED***;

    // User management
    Route::get('/users', [AuthController::class, 'getUserList'***REMOVED***;
    Route::get('/users/{id}', [AuthController::class, 'getUserDetail'***REMOVED***;
    Route::put('/users/{id}', [AuthController::class, 'updateUser'***REMOVED***;
    Route::delete('/users/{id}', [AuthController::class, 'deleteUser'***REMOVED***;
});

Route::middleware([\App\Http\Middleware\ApiAuthentication::class***REMOVED***->get('/user', function (Request $request) {
    return $request->user();
});
