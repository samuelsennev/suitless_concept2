<?php

use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/user/me', [UserController::class, 'me'])->name('api.getMe');
    Route::get('/users', [UserController::class, 'index'])->name('api.getUsers');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('api.showUsers');

    Route::get('/messages/{user}', [MessageController::class, 'listMessages'])->name('api.getMessages');
    Route::post('/messages/store', [MessageController::class, 'store'])->name('api.storeMessage');

    Route::post('/notification/store', [NotificationController::class, 'store'])->name('api.storeNotification');
    Route::get('/notification/get/{userId}', [NotificationController::class, 'get'])->name('api.getNotification');
    Route::delete('/notification/destroy/{user_from}/{user_to}', [NotificationController::class, 'destroy'])->name('api.destroyNotification');

    Route::get('/experience/get', [UserController::class, 'getExp'])->name('api.getExp');
    Route::post('/experience/store', [UserController::class, 'storeExp'])->name('api.storeExp');
    Route::put('/experience/update/{experience}', [UserController::class, 'updateExp'])->name('api.updateExp');
    Route::delete('/experience/destroy/{experience}', [UserController::class, 'destroyExp'])->name('api.destroyExp');

    Route::get('/graduation/get', [UserController::class, 'getGrad'])->name('api.getGrad');
    Route::post('/graduation/store', [UserController::class, 'storeGrad'])->name('api.storeGrad');
    Route::put('/graduation/update/{graduation}', [UserController::class, 'updateGrad'])->name('api.updateGrad');
    Route::delete('/graduation/destroy/{graduation}', [UserController::class, 'destroyGrad'])->name('api.destroyGrad');
});
