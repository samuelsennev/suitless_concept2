<?php

use App\Http\Controllers\Admin\Api\AdminController;
use App\Http\Controllers\Api\FeedbackController;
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

Route::middleware(['auth:sanctum', 'admin'])->group(function (){
    Route::get('/admin/administradores', [AdminController::class, 'getAdmins'])->name('admin.get');

    Route::delete('/admin/remover-administrador/{admin}', [AdminController::class, 'removeAdmin'])->name('admin.remove');
});

Route::middleware('auth:sanctum')->group(function(){
    // CHAT
    Route::get('/user/me', [UserController::class, 'me'])->name('api.getMe');
    Route::get('/users', [UserController::class, 'index'])->name('api.getUsers');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('api.showUsers');
    Route::get('/messages/{user}', [MessageController::class, 'listMessages'])->name('api.getMessages');
    Route::post('/messages/store', [MessageController::class, 'store'])->name('api.storeMessage');

    // CHAT NOTIFICATION
    Route::post('/chat/notification/store', [NotificationController::class, 'storeChatNotific'])->name('api.storeChatNotification');
    Route::get('/chat/notification/get/{userId}', [NotificationController::class, 'getChatNotific'])->name('api.getChatNotification');
    Route::delete('/chat/notification/destroy/{user_from}/{user_to}', [NotificationController::class, 'destroyChatNotific'])->name('api.destroyChatNotification');

    // SHOW PARTNERSHIP / PARTNERSHIP STATUS
    Route::get('/minhas-parcerias', [PartnershipController::class, 'getPartners'])->name('api.getMyPartners');
    Route::get('/convites/enviados/parcerias', [PartnershipController::class, 'getInvitesSent'])->name('api.getInvitesSent');
    Route::get('/convites/recebidos/parcerias', [PartnershipController::class, 'getInvitesReceived'])->name('api.getInvitesReceived');

    // PARTNER REQUEST NOTIFICATION
    Route::post('/parceria/notification/store', [NotificationController::class, 'storePartnerNotific'])->name('api.storePartnerNotification');
    Route::get('/parceria/notification/get/{userId}', [NotificationController::class, 'getPartnerNotific'])->name('api.getPartnerNotification');
    Route::delete('/parceria/notification/destroy/{user_to}', [NotificationController::class, 'destroyPartnerNotific'])->name('api.destroyPartnerNotification');

    // MANAGE EXPERIENCE
    Route::get('/experience/get', [UserController::class, 'getExp'])->name('api.getExp');
    Route::post('/experience/store', [UserController::class, 'storeExp'])->name('api.storeExp');
    Route::put('/experience/update/{experience}', [UserController::class, 'updateExp'])->name('api.updateExp');
    Route::delete('/experience/destroy/{experience}', [UserController::class, 'destroyExp'])->name('api.destroyExp');

    // MANAGE GRADUATION
    Route::get('/graduation/get', [UserController::class, 'getGrad'])->name('api.getGrad');
    Route::post('/graduation/store', [UserController::class, 'storeGrad'])->name('api.storeGrad');
    Route::put('/graduation/update/{graduation}', [UserController::class, 'updateGrad'])->name('api.updateGrad');
    Route::delete('/graduation/destroy/{graduation}', [UserController::class, 'destroyGrad'])->name('api.destroyGrad');
    Route::post('/parceria/status/{userId}', [PartnershipController::class, 'getPartnership'])->name('api.getPartnership');
    Route::post('/parceria/enviar-convite/{userId}', [PartnershipController::class, 'store'])->name('api.sendInvite');
    Route::post('/parceria/aceitar/{partnershipId}', [PartnershipController::class, 'update'])->name('api.updatePartnership');
    Route::post('/parceria/cancelar/{partnershipId}', [PartnershipController::class, 'destroy'])->name('api.destroyPartnership');

    // MANAGE OCCUPATION AREA
    Route::get('/occupation/get', [UserController::class, 'getOccupationArea'])->name('api.getOccupation');
    Route::post('/occupation/store', [UserController::class, 'storeOccupationArea'])->name('api.storeOccupation');
    Route::delete('/occupation/destroy/{occupationArea}', [UserController::class, 'destroyOccupationArea'])->name('api.destroyOccupation');

    // FIND PARTNER FEATURE
    Route::post('/buscar/pessoas/generalizado', [SearchController::class, 'getGenericResults'])->name('api.getGenericResults');
    Route::post('/buscar/pessoas/personalizado', [SearchController::class, 'getCustomResults'])->name('api.getCustomResults');

    // SUGGESTIONS
    Route::post('/sugestao/salvar', [SuggestionController::class, 'store'])->name('api.storeSuggestion');

    // FEEDBACK
    Route::post('/feedback/salvar', [FeedbackController::class, 'store'])->name('api.storeFeedback');

    // LINK
    Route::get('/link/get', [LinkController::class, 'getLinks'])->name('api.getLinks');
    Route::post('/users/{user}/link/criar/', [LinkController::class, 'storeLink'])->name('api.generateLink');
});
