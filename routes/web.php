<?php

// use Inertia\Inertia;

use App\Http\Controllers\Admin\Api\AdminController;
use App\Http\Controllers\Admin\Web\PageController as AdminPageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\PageController;
use App\Http\Controllers\Web\SearchController;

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

Route::middleware(['verified', 'auth:sanctum', 'isAllowedToLogin'])->group(function(){
    Route::get('/', [PageController::class, 'home'])->name('home');

    Route::get('/conversas', [PageController::class, 'chat'])->name('chat');

    Route::get('/encontrar', [PageController::class, 'findPartner'])->name('find-partners');

    Route::get('/parcerias', [PageController::class, 'showPartners'])->name('show-partners');
    Route::get('/usuario/{userId}/enviar-convite', [PageController::class, 'sendInvitePage'])->name('send-invite-page');
    Route::post('/usuario/{userName}/enviar-convite', [PageController::class, 'sendInvite'])->name('send-invite');
    Route::get('/parcerias/convites-recebidos', [PageController::class, 'showReceivedInvites'])->name('show-received-invites');
    Route::get('/parcerias/convites-enviados', [PageController::class, 'showSentInvites'])->name('show-sent-invites');

    Route::get('/my-profile', [PageController::class, 'myProfile'])->name('my-profile');
    Route::get('/usuario/{userName}', [PageController::class, 'getUserPage'])->name('get-userPage');

    Route::get('/sugestoes', [PageController::class, 'getSuggestionsPage'])->name('get-suggestionsPage');
    Route::get('/nos-avalie', [PageController::class, 'getFeedbackPage'])->name('get-feedbackPage');
});

Route::middleware(['verified', 'auth:sanctum', 'admin'])->group(function(){
    Route::get('/admin', [AdminPageController::class, 'getIndexPage'])->name('admin.index');
    Route::post('/admin/adicionar-administrador', [AdminController::class, 'addAdmin'])->name('admin.add');
    Route::get('/admin/usuarios/com-acesso', [AdminPageController::class, 'getUsersWithAccessPage'])->name('admin.users.withAccess');
    Route::get('/admin/usuarios/sem-acesso', [AdminPageController::class, 'getUsersWithouAccessPage'])->name('admin.users.withoutAccess');
    Route::get('/admin/usuarios/pesquisas/generalizadas', [AdminPageController::class, 'getUserGeneralizedSearchesPage'])->name('admin.users.generalized.searches');
    Route::get('/admin/usuarios/feedbacks', [AdminPageController::class, 'getFeedbacksPage'])->name('admin.users.feedbacks');
    Route::get('/admin/usuarios/sugestoes', [AdminPageController::class, 'getSuggestionsPage'])->name('admin.users.suggestions');

    Route::post('/admin/usuario/{user}/permitir-acesso', [AdminController::class, 'accetpQueuedUser'])->name('admin.users.giveAccess');
});
