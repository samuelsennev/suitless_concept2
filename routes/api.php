<?php

use App\Http\Controllers\Admin\Api\AdminController;
use App\Http\Controllers\Api\Chat\ChatRoomController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Api\FeedController;
use App\Http\Controllers\Api\IdeaController;
use App\Http\Controllers\Api\LinkController;
use App\Http\Controllers\Api\Chat\MessageController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PartnershipController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\SuggestionController;
use App\Http\Controllers\Api\UserController;
use App\Models\Chat\ChatRoom;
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

Route::post('/check/link', [LinkController::class, 'isLinkValid'])->name('api.linkCheck');

Route::prefix('admin')->middleware(['auth:sanctum', 'admin'])->group(function (){
    Route::get('/administradores', [AdminController::class, 'getAdmins'])->name('admin.get');
    Route::delete('/remover-administrador/{admin}', [AdminController::class, 'removeAdmin'])->name('admin.remove');
    Route::post('/conceder-acesso/usuario/{user}', [AdminController::class, 'accetpQueuedUser'])->name('admin.notify-accepted-user');
});

// OTHER ROUTES
Route::middleware('auth:sanctum')->group(function(){
    Route::prefix('users')->group(function(){
        Route::get('/me', [UserController::class, 'me'])->name('api.getMe');

        Route::post('/{user}/salvar-intencao', [UserController::class, 'storeIntention'])->name('api.store-intention');
        Route::put('/{user}/editar-intencao', [UserController::class, 'updateIntention'])->name('api.update-intention');

        // LINK
        Route::post('/{user}/link/criar/', [LinkController::class, 'storeLink'])->name('api.generateLink');

        Route::get('/ideas/{type}', [IdeaController::class, 'getIdeas'])->name('api.getIdeas');
    });

    Route::prefix('experience')->group(function(){
        // MANAGE EXPERIENCE
        Route::get('/get', [UserController::class, 'getExp'])->name('api.getExp');
        Route::post('/store', [UserController::class, 'storeExp'])->name('api.storeExp');
        Route::put('/editar/{experience}', [UserController::class, 'updateExp'])->name('api.updateExp');
        Route::delete('/destroy/{experience}', [UserController::class, 'destroyExp'])->name('api.destroyExp');
    });

    Route::prefix('graduation')->group(function(){
        // MANAGE GRADUATION
        Route::get('/get', [UserController::class, 'getGrad'])->name('api.getGrad');
        Route::post('/store', [UserController::class, 'storeGrad'])->name('api.storeGrad');
        Route::put('/editar/{graduation}', [UserController::class, 'updateGrad'])->name('api.updateGrad');
        Route::delete('/destroy/{graduation}', [UserController::class, 'destroyGrad'])->name('api.destroyGrad');
    });

    Route::prefix('occupation')->group(function(){
        // MANAGE OCCUPATION AREA
        Route::get('/get', [UserController::class, 'getOccupationArea'])->name('api.getOccupation');
        Route::post('/store', [UserController::class, 'storeOccupationArea'])->name('api.storeOccupation');
        Route::put('/edit/{occupationArea}', [UserController::class, 'updateOccupationArea'])->name('api.updateOccupation');
        Route::delete('/destroy/{occupationArea}', [UserController::class, 'destroyOccupationArea'])->name('api.destroyOccupation');
    });

    Route::prefix('partnership')->group(function (){
        Route::post('/status/{userId}', [PartnershipController::class, 'getPartnership'])->name('api.getPartnership');
        Route::post('/enviar-convite/{userId}', [PartnershipController::class, 'sendInvite'])->name('api.sendInvite');
        Route::put('/aceitar/{userId}', [PartnershipController::class, 'update'])->name('api.updatePartnership');
        Route::delete('/cancelar/{userId}', [PartnershipController::class, 'destroy'])->name('api.destroyPartnership');

        // PARTNER REQUEST NOTIFICATION
        Route::prefix('notification')->group(function(){
            Route::get('/{userId}', [NotificationController::class, 'getPartnerNotific'])->name('api.getPartnerNotification');
            Route::post('/store', [NotificationController::class, 'storePartnerNotific'])->name('api.storePartnerNotification');
            Route::delete('/destroy/{user_to}', [NotificationController::class, 'destroyPartnerNotific'])->name('api.destroyPartnerNotification');
        });
    });

    Route::get('/my/chat/rooms/list', [ChatRoomController::class, 'myChatRoomList'])->name('api.getMyChatRoomList');

    Route::prefix('chat')->group(function(){
        // CHAT NOTIFICATION
        Route::prefix('notification')->group(function(){
            Route::get('/{userId}', [NotificationController::class, 'getChatNotific'])->name('api.getChatNotifications');
            Route::post('/store', [NotificationController::class, 'storeChatNotific'])->name('api.storeChatNotification');
            Route::delete('/destroy/{room_key}', [NotificationController::class, 'destroyChatNotific'])->name('api.destroyChatNotification');
        });

        // CHAT ROOM
        Route::prefix('room')->group(function(){
            Route::post('/store', [ChatRoomController::class, 'storeChatRoom'])->name('api.storeChatRoom');

            Route::middleware('chat.room.default.access')->post('/{roomKey}/message/store', [MessageController::class, 'store'])->name('api.storeMessage');

            Route::middleware('chat.room.admin.access')->group((function(){
                Route::post('/update/{roomKey}', [ChatRoomController::class, 'updateChatRoom'])->name('api.updateChatRoom');
                Route::delete('/delete/{roomKey}', [ChatRoomController::class, 'destroyChatRoom'])->name('api.destroyChatRoom');

                Route::post('/{roomKey}/adicionar/usuario', [ChatRoomController::class, 'addParticipant'])->name('api.chat.room.addParticipant');
                Route::delete('/{room_key}/remover/usuario/{user_id}', [ChatRoomController::class, 'removeParticipant'])->name('api.removeParticipant');
            }));

            Route::middleware('chat.room.default.access')->group(function () {
                Route::post('/{roomKey}/sair-do-canal', [ChatRoomController::class, 'leaveRoom'])->name('api.leaveRoom');
                // Route::post('/{roomKey}/excluir-card', [ChatRoomController::class, 'hideRoomForever'])->name('api.hideRoomForever');
            });
        });
    });

    // FEED NOTIFICATION
    Route::prefix('feed')->group(function(){
        Route::prefix('ideia')->group(function(){
            Route::post('/salvar', [IdeaController::class, 'store'])->name('api.storeIdea');
            Route::put('/editar/{idea}', [IdeaController::class, 'update'])->name('api.updateIdea');
            Route::delete('/apagar/{idea}', [IdeaController::class, 'destroy'])->name('api.destroyIdea');
            Route::post('/{idea}/solicitar/participacao', [FeedController::class, 'joinRequest'])->name('api.feed.joinRequest');
        });

        Route::post('/pesquisar-usuario', [SearchController::class, 'search'])->name('api.searchUserFromFeed');

        Route::prefix('notification')->group(function(){
            Route::get('/{userId}', [NotificationController::class, 'getFeedNotification'])->name('api.getFeedNotification');

            Route::post('/{notification}/lida', [NotificationController::class, 'readNotification'])->name('api.readNotification');

            Route::post('/solicitacao/participar/ideia', [NotificationController::class, 'storeJoinRequestNotification'])->name('api.feed.storeJoinRequestNotification');
            Route::delete('/solicitação/participar/{idea_id}/destroy', [NotificationController::class, 'destroyJoinRequestNotification'])->name('api.feed.destroyJoinRequestNotification');

            Route::post('/sugestao/ideia/{idea_id}', [NotificationController::class, 'storeSuggestedIdea'])->name('api.storeSuggestedIdeaNotific');
        });
    });

    // FIND PARTNER FEATURE
    Route::post('/pesquisar', [SearchController::class, 'search'])->name('api.search');

    // SUGGESTIONS
    Route::post('/sugestao/salvar', [SuggestionController::class, 'store'])->name('api.storeSuggestion');

    // FEEDBACK
    Route::post('/feedback/salvar', [FeedbackController::class, 'store'])->name('api.storeFeedback');

    // LINK
    Route::get('/link/get', [LinkController::class, 'getLinks'])->name('api.getLinks');
});


