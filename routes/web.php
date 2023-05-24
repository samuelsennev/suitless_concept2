<?php

// use Inertia\Inertia;

use App\Http\Controllers\Admin\Api\AdminController;
use App\Http\Controllers\Admin\Web\PageController as AdminPageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\PageController;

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

    Route::get('/paginas', [PageController::class, 'allPages'])->name('allPages');

    Route::get('/pesquisar', [PageController::class, 'searchPage'])->name('searchPage');

    Route::get('/ideia/{idea}', [PageController::class, 'seeIdea'])->name('seeIdea');

    Route::prefix('chat')->group(function(){
        Route::get('/novo-canal-de-conversa', [PageController::class, 'newChatRoom'])->name('web.newChatRoom');
        Route::get('/canais', [PageController::class, 'chatRoomsPage'])->name('web.chatRoomsPage');
        Route::middleware('chat.room.default.access')->get('/canal/{room_key}', [PageController::class, 'chatRoom'])->name('web.chatRoom');
        Route::middleware('chat.room.default.access')->get('/canal/{room_key}/info', [PageController::class, 'chatRoomInfo'])->name('web.chatRoomInfo');
    });

    Route::get('/encontrar', [PageController::class, 'findPartner'])->name('find-partners');

    Route::prefix('usuario')->group(function(){
        Route::get('/{userName}', [PageController::class, 'getUserPage'])->name('get-userPage');
        Route::get('/{userId}/enviar-convite', [PageController::class, 'sendInvitePage'])->name('send-invite-page');
    });

    Route::prefix('parcerias')->group(function(){
        Route::get('/', [PageController::class, 'showPartners'])->name('show-partners');
        Route::get('/convites-recebidos', [PageController::class, 'showReceivedInvites'])->name('show-received-invites');
        Route::get('/convites-enviados', [PageController::class, 'showSentInvites'])->name('show-sent-invites');
    });

    Route::prefix('/meu-perfil')->group(function(){
        Route::get('/', [PageController::class, 'myProfile'])->name('my-profile');
        Route::get('/{recordType}/tudo', [PageController::class, 'seeAllMyRecords'])->name('all-my-records');
    });

    Route::get('/minhas-ideias', [PageController::class, 'myIdeas'])->name('my-ideas');

    Route::get('/sugestoes', [PageController::class, 'getSuggestionsPage'])->name('get-suggestionsPage');
    Route::get('/nos-avalie', [PageController::class, 'getFeedbackPage'])->name('get-feedbackPage');

    Route::get('/feed/notificacoes', [PageController::class, 'getFeedNotificationsPage'])->name('get-notificationsPage');
});

Route::prefix('admin')->middleware(['verified', 'auth:sanctum', 'admin'])->group(function(){
    Route::get('/', [AdminPageController::class, 'getIndexPage'])->name('admin.index');
    Route::post('/adicionar-administrador', [AdminController::class, 'addAdmin'])->name('admin.add');

    Route::get('/dashboard', [AdminPageController::class, 'getDashboardPage'])->name('admin.dashboard');

    Route::prefix('usuarios')->group(function() {
        Route::get('/com-acesso', [AdminPageController::class, 'getUsersWithAccessPage'])->name('admin.users.withAccess');
        Route::get('/sem-acesso', [AdminPageController::class, 'getUsersWithouAccessPage'])->name('admin.users.withoutAccess');
        Route::get('/pesquisas/generalizadas', [AdminPageController::class, 'getUserGeneralizedSearchesPage'])->name('admin.users.generalized.searches');
        Route::get('/feedbacks', [AdminPageController::class, 'getFeedbacksPage'])->name('admin.users.feedbacks');
        Route::get('/sugestoes', [AdminPageController::class, 'getSuggestionsPage'])->name('admin.users.suggestions');
    });

    Route::post('/usuario/{user}/permitir-acesso', [AdminController::class, 'accetpQueuedUser'])->name('admin.users.giveAccess');
});
