<?php

use App\Http\Controllers\Admin\Api\AdminController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Api\FeedController;
use App\Http\Controllers\Api\IdeaController;
use App\Http\Controllers\Api\LinkController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PartnershipController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\SuggestionController;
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

Route::post('/check/link', [LinkController::class, 'isLinkValid'])->name('api.linkCheck');

Route::prefix('admin')->middleware(['auth:sanctum', 'admin'])->group(function (){
    Route::get('/administradores', [AdminController::class, 'getAdmins'])->name('admin.get');
    Route::delete('/remover-administrador/{admin}', [AdminController::class, 'removeAdmin'])->name('admin.remove');
});

// OTHER ROUTES
Route::middleware('auth:sanctum')->group(function(){
    Route::prefix('users')->group(function(){
        Route::get('/me', [UserController::class, 'me'])->name('api.getMe');
        
        Route::get('/{user}', [UserController::class, 'show'])->name('api.showUsers');

        Route::post('/{user}/salvar-intencao', [UserController::class, 'storeIntention'])->name('api.store-intention');
        Route::put('/{user}/editar-intencao', [UserController::class, 'updateIntention'])->name('api.update-intention');
    
        // LINK
        Route::post('/{user}/link/criar/', [LinkController::class, 'storeLink'])->name('api.generateLink');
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
        Route::delete('/destroy/{occupationArea}', [UserController::class, 'destroyOccupationArea'])->name('api.destroyOccupation');
    });
    
    Route::prefix('partnership')->group(function (){
        Route::post('/status/{userId}', [PartnershipController::class, 'getPartnership'])->name('api.getPartnership');
        Route::post('/enviar-convite/{userId}', [PartnershipController::class, 'store'])->name('api.sendInvite');
        Route::post('/aceitar/{partnershipId}', [PartnershipController::class, 'update'])->name('api.updatePartnership');
        Route::post('/cancelar/{partnershipId}', [PartnershipController::class, 'destroy'])->name('api.destroyPartnership');
    
        // PARTNER REQUEST NOTIFICATION
        Route::prefix('notification')->group(function(){
            Route::post('/store', [NotificationController::class, 'storePartnerNotific'])->name('api.storePartnerNotification');
            Route::get('/get/{userId}', [NotificationController::class, 'getPartnerNotific'])->name('api.getPartnerNotification');
            Route::delete('/destroy/{user_to}', [NotificationController::class, 'destroyPartnerNotific'])->name('api.destroyPartnerNotification');
        });
    });
    
    Route::prefix('chat')->group(function(){
        // CHAT NOTIFICATION
        Route::prefix('notification')->group(function(){
            Route::post('/store', [NotificationController::class, 'storeChatNotific'])->name('api.storeChatNotification');
            Route::get('/get/{userId}', [NotificationController::class, 'getChatNotific'])->name('api.getChatNotification');
            Route::delete('/destroy/{user_from}/{user_to}', [NotificationController::class, 'destroyChatNotific'])->name('api.destroyChatNotification');
        });
    
        // CHAT MESSAGES
        Route::prefix('messages')->group(function(){
            Route::get('/notifications', [NotificationController::class, 'getChatNotific'])->name('api.getNotifications');
            Route::get('/{user}', [MessageController::class, 'listMessages'])->name('api.getMessages');
            Route::get('/ultima-mensagem/{user}', [MessageController::class, 'lastMessages'])->name('api.getUserLastMessage');
            Route::post('/store', [MessageController::class, 'store'])->name('api.storeMessage');
        });
    });

    // FEED NOTIFICATION
    Route::prefix('feed')->group(function(){
        Route::prefix('post')->group(function(){
            Route::post('/salvar', [FeedController::class, 'storePost'])->name('api.feed.storePost');
            Route::put('/editar/{post_id}', [FeedController::class, 'editPost'])->name('api.feed.editPost');
            Route::delete('/apagar/{post_id}', [FeedController::class, 'destroyPost'])->name('api.feed.destroyPost');

            Route::post('/{post_id}/solicitar/participacao', [FeedController::class, 'joinRequest'])->name('api.feed.joinRequest');
        });
        
        Route::post('/solicitacao/participar/notification', [NotificationController::class, 'storeJoinRequestNotification'])->name('api.feed.storeJoinRequestNotification');
        Route::delete('/solicitação/participar/{like_id}/notification/destroy', [NotificationController::class, 'destroyJoinRequestNotification'])->name('api.feed.destroyJoinRequestNotification');
        
        Route::get('/usuario/{user_id}/notifications', [NotificationController::class, 'getFeedNotification'])->name('api.getFeedNotification');
        Route::post('/notificacao/{notification}/lida', [NotificationController::class, 'readNotification'])->name('api.readNotification');
    });

    Route::prefix('ideia')->group(function(){
        Route::post('/salvar', [IdeaController::class, 'store'])->name('api.storeIdea');
        Route::put('/editar/{idea}', [IdeaController::class, 'update'])->name('api.updateIdea');
        Route::delete('/apagar/{idea}', [IdeaController::class, 'destroy'])->name('api.destroyIdea');
    });

    // FIND PARTNER FEATURE
    Route::post('/buscar/pessoas', [SearchController::class, 'search'])->name('api.search');

    // SUGGESTIONS
    Route::post('/sugestao/salvar', [SuggestionController::class, 'store'])->name('api.storeSuggestion');

    // FEEDBACK
    Route::post('/feedback/salvar', [FeedbackController::class, 'store'])->name('api.storeFeedback');

    // LINK
    Route::get('/link/get', [LinkController::class, 'getLinks'])->name('api.getLinks');
});


