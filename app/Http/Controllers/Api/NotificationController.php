<?php

namespace App\Http\Controllers\Api;

use App\Events\Notification\SendNotifications;
use Illuminate\Support\Facades\Event;
use App\Http\Controllers\Controller;
use App\Models\Chat\ChatRoom;
use App\Models\Idea;
use App\Models\Partnership;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

//Notification
use App\Models\Notification\IdeaNotification;
use App\Models\Notification\ChatNotification;
use App\Models\Notification\PartnershipNotification;
use App\Notifications\AlguemDemonstrouInteresseNaSuaIdeia;
use App\Notifications\PrecisamDeVocê;
use App\Notifications\NovaConversa;
use App\Notifications\NovaMensagem;
use Symfony\Component\HttpFoundation\Response;

class NotificationController extends Controller
{
    // CHAT SECTION
    public function storeChatNotific(Request $request){
        if($request->user_to){
            $room = ChatRoom::where('key', $request->room_key)->first();

            if($room){
                $user_from = User::find($request->user_from)->first();

                if(!$request->isFromAddUserMethod){
                    foreach($request->user_to as $user_to){
                        $notification = new ChatNotification();
                        $notification->user_from = $request->user_from;
                        $notification->user_to = $user_to;
                        $notification->room_key = $request->room_key;
                        $notification->content = $room->title;
                        $notification->save();

                        if($room->last_message != null){
                            if(strlen($room->last_message->content) > 30){
                                $chat_message = Auth::user()->name . ": " . str_split($room->last_message->content, 10)[0] . "...";
                            } else {
                                $chat_message = Auth::user()->name . ": " . $room->last_message->content;
                            }
                        } else {
                            $chat_message = null;
                        }

                        $user_to = User::where('id', $request->user_to)->first();
                        $now = time();
                        $user_to_last_seen = strtotime($user_to->last_seen);

                        if($now - $user_to_last_seen <= (7 * 60) * 1000){
                            // user online
                            $message = $request->content;
                            $notification_type = 2;
                            
                            Event::dispatch(new SendNotifications($message, $chat_message, $room->key, $user_from, $user_to, $notification_type));
                        } else {
                            if(!$request->storeChatRoomMethod){
                                $newMessageData = [
                                    'body' => explode(" ", Auth::user()->name)[0] . ' enviou uma mensagem no canal "' . $room->title . '"!',
                                    'actionText' => 'Ver mensagem',
                                    'url' => route('web.chatRoom', $notification->room_key),
                                    'lastmessage' => 'O que será que ele mandou?'
                                ];
    
                                $user_to->notify(new NovaMensagem($newMessageData));
                            } else {
                                $newChatRoomData = [
                                    'body' => explode(" ", Auth::user()->name)[0] . ' enviou uma mensagem no canal "' . $room->title . '"!',
                                    'actionText' => 'Ver',
                                    'url' => route('web.chatRoom', $notification->room_key),
                                    'lastmessage' => 'Opa... tem coisa aí! Será que você vai fazer parte da próxima grande mudança?'
                                ];
        
                                $user_to->notify(new NovaConversa($newChatRoomData));
                            }
                        }
                    }
                } else {
                    $notification = new ChatNotification();
                    $notification->user_from = $request->user_from;
                    $notification->user_to = $request->user_to;
                    $notification->room_key = $request->room_key;
                    $notification->content = $room->title;
                    $notification->save();

                    $chat_message = explode(" ", Auth::user()->name)[0] . ' enviou uma mensagem no canal "' . $room->title . '"!';
                    
                    $user_to = User::select('id')->where('id', $request->user_to)->first();
                    $now = time();
                    $user_to_last_seen = strtotime($user_to->last_seen);

                    if($now - $user_to_last_seen <= (7 * 60) * 1000){
                        // user online
                        $message = $notification->content;
                        $notification_type = 2;

                        Event::dispatch(new SendNotifications($message, $chat_message, $room->key, $user_from, $user_to, $notification_type));
                    } else {
                        $newChatRoomData = [
                            'body' => $chat_message,
                            'actionText' => 'Ver',
                            'url' => route('web.chatRoom', $notification->room_key),
                            'lastmessage' => 'Opa... tem coisa aí! Será que você vai fazer parte da próxima grande mudança?'
                        ];

                        $user_to->notify(new NovaConversa($newChatRoomData));
                    }
                }

                return response()->json([
                    'last_notification' => $notification->created_at
                ], Response::HTTP_OK);
            }

            return response()->json([
                'error' => 'Esse canal não existe...'
            ], Response::HTTP_OK);
        }

        return response()->json([
            'error' => 'Esse usuário não existe...'
        ], Response::HTTP_OK);
    }

    static public function getChatNotific($userId){
        $notification = ChatNotification::where('user_to', '=', $userId)->get();

        if(count($notification) > 0) {
            return response()->json([
                'notifications' => $notification
            ], Response::HTTP_OK);
        }

        return response()->json([
            'notifications' => null
        ]);
    }

    public function destroyChatNotific($room_key){
        $notifications = ChatNotification::where(
            'room_key', $room_key
        )->where(
            'user_to', Auth::user()->id,
        )->delete();

        $notifications_counter = ChatNotification::where(
            'user_to', Auth::user()->id
        )->count();

        return response()->json([
            'chat_notification' => 'deleted.',
            'notifications_left' => $notifications_counter
        ], Response::HTTP_OK);
    }

    // PARTNER SECTION
    public function storePartnerNotific(Request $request){
        $notification = new PartnershipNotification();
        $notification->user_from = Auth::user()->id;
        $notification->user_to = $request->user_to;

        $partnership = Partnership::select(
            'id'
        )->where(
            'user_from', '=', Auth::user()->id
        )->where(
            'user_to', '=', $request->user_to
        )->first();

        $notification->partnership_id = $partnership->id;
        $notification->content = 'partner request';
        $notification->readed = 0;
        $notification->save();

        $user_to = User::find($request->user_to);
        $message = explode(" ", Auth::user()->name)[0] . " enviou um convite de parceria.";

        $notification_type = 3;
        Event::dispatch(new SendNotifications($message, null, null, Auth::user(), $user_to, $notification_type));
    }

    static public function getPartnerNotific($userId){
        $notification = PartnershipNotification::where('user_to', '=', $userId)->where('content', '=', 'partner request')->get();

        if(count($notification) > 0) {
            return response()->json([
                'partner_notification' => $notification
            ], Response::HTTP_OK);
        }
    }

    public function destroyPartnerNotific(User $user_to, Request $request){
        if($request->action == 'cancelPartnershipNotification'){
            $notification = PartnershipNotification::where(
                'user_to', '=', $user_to->id
            )->where(
                'user_from', '=', Auth::user()->id
            )->where(
                'content', '=', $request->notification_content
            )->delete();
        } else {
            $notification = PartnershipNotification::where(
                'user_to', '=', $user_to->id
            )->where(
                'content', '=', $request->notification_content
            )->delete();
        }

        return response()->json([
            'partner_notification' => 'Notificação foi excluída'
        ], Response::HTTP_OK);
    }

    // FEED SECTION
    public function getFeedNotification($userId){
        $feed_notifications = IdeaNotification::where(
            'user_to', '=', $userId
        )->where(
            'readed', '=', 0
        )->count();

        return response()->json([
            'feed_notifications' => $feed_notifications
        ], Response::HTTP_OK);
    }

    public function storeSuggestedIdea($idea_id){
        $idea = Idea::where('id', $idea_id)->first();

        if($idea){
            $users_to = User::whereIn('role', explode(', ', $idea->dream_team))->where('id', '!=', $idea->user_id)->get();
            $user_from = User::where('id', $idea->user_id)->first();

            foreach($users_to as $user_to){
                $notification = new IdeaNotification();
                $notification->idea_id = $idea->id;
                $notification->user_from = $idea->user_id;
                $notification->type = "1";
                $notification->user_to = $user_to->id;
                $notification->readed = 0;
                $notification->save();

                $message = "{$user_from->name} acabou de postar uma nova ideia e precisa de você nela!";

                $user_to_last_seen = strtotime($user_to->last_seen);
                
                $now = time();
                if($now - $user_to_last_seen <= (7 * 60) * 1000){
                    //user online
                    $notification_type = 1;
                    Event::dispatch(new SendNotifications($message, null, null, $user_from, $user_to, $notification_type));
                } else {
                    $interestData = [
                        'body' => $message,
                        'actionText' => 'Ver ideia',
                        'url' => route('seeIdea', $notification->idea_id),
                        'lastmessage' => 'Correee ;)'
                    ];

                    $user_to->notify(new PrecisamDeVocê($interestData));
                }
            }

            return response()->json([
                'message' => 'Notification Sent',
            ], Response::HTTP_OK);
        }
    }

    public function readNotification(IdeaNotification $notification){
        if($notification){
            $notification->readed = 1;
            $notification->save();

            $notificationsLeft = IdeaNotification::where(
                'user_to', '=', Auth::user()->id
            )->where(
                'readed', '=', 0
            )->count();

            return response()->json([
                'notificationsLeft' => $notificationsLeft
            ]);
        } else {
            return response()->json([
                'error' => 'Essa notificação não existe...'
            ]);
        }
    }

    // JOIN REQUEST
    public function storeJoinRequestNotification(Request $request){
        $notification = new IdeaNotification();
        $notification->idea_id = $request->idea_id;
        $notification->user_from = $request->user_from;
        $notification->type = "1";
        $notification->user_to = $request->user_to;
        $notification->readed = 0;
        $notification->save();

        $user_to = User::find($request->user_to);
        $message = explode(" ", Auth::user()->name)[0] . " gostaria de participar da sua ideia";

        $now = time();
        $user_to = User::where('id', $request->user_to)->first();
        $user_to_last_seen = strtotime($user_to->last_seen);

        if($now - $user_to_last_seen <= (7 * 60) * 1000){
            //user online
            $notification_type = 1;
            Event::dispatch(new SendNotifications($message, null, null, Auth::user(), $user_to, $notification_type));
        } else {
            $interestData = [
                'body' => 'Me parece que a sua ideia chamou atenção de alguém, hein?!',
                'actionText' => 'Ver',
                'url' => route('seeIdea', $notification->idea_id),
                'lastmessage' => 'Crie um canal de conversa com essa pessoa e veja se é quem vai te ajudar a melhorar esse mundão hehe, fui...'
            ];

            $user_to->notify(new AlguemDemonstrouInteresseNaSuaIdeia($interestData));
        }

        return response()->json([
            'message' => 'Notification Sent',
        ], Response::HTTP_OK);
    }

    public function destroyJoinRequestNotification($idea_id){
        $notification = IdeaNotification::select(
            'id'
        )->where(
            'user_from', '=', Auth::user()->id
        )->where(
            'idea_id', '=', $idea_id
        )->first();

        if($notification){
            $notification->delete();

            return response()->json([
                'message' => 'Notificação excluída!'
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'error' => 'Essa notificação não existe...'
            ], Response::HTTP_OK);
        }
    }
}
