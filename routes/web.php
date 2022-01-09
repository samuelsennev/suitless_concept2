<?php

// use Inertia\Inertia;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\PageController;
use App\Http\Controllers\Web\UserController;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/sobre', [PageController::class, 'welcome'])->name('welcome');

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/conversas', [PageController::class, 'chat'])->name('chat');
    Route::get('/encontrar', [PageController::class, 'findPartner'])->name('find-partners');

    Route::get('/parcerias', [PageController::class, 'showPartners'])->name('show-partners');

    Route::get('/my-profile', [PageController::class, 'myProfile'])->name('my-profile');
    Route::get('/usuario/{userId}', [PageController::class, 'getUserPage'])->name('get-userPage');

    Route::get('/sugestoes', [PageController::class, 'getSuggestionsPage'])->name('get-suggestionsPage');
    Route::get('/nos-avalie', [PageController::class, 'getFeedbackPage'])->name('get-feedbackPage');
});
