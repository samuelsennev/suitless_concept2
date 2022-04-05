<?php

namespace App\Http\Controllers\Api;

use App\Events\Notification\SendNotifications;
use Illuminate\Support\Facades\Event;
use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Partnership;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

//Notification
use App\Models\Notification\PostNotification;
use App\Models\Notification\ChatNotification;
use App\Models\Notification\PartnershipNotification;

use Symfony\Component\HttpFoundation\Response;

class NotificationController extends Controller
{
    // CHAT SECTION
    public function storeChatNotific(Request $request){
        $notification = new ChatNotification();
        $notification->user_from = $request->user_from;
        $notification->user_to = $request->user_to;

        $partnership = Partnership::select(
            'id'
        )->where(
            function ($query) use ($request){
                $query->where([
                    'user_from' => $request->user_from,
                    'user_to' => $request->user_to
                ])->orWhere([
                    'user_from' => $request->user_to,
                    'user_to' => $request->user_from
                ]);
            }
        )->where(
            'status', '=', 0
        )->first();

        $notification->partnership_id = $partnership->id;
        $notification->content = 'chat';
        $notification->readed = 0;
        $notification->save();

        $user_from = User::find($request->user_from);
        $user_to = User::find($request->user_to);

        $message = explode(" ", $user_from->name)[0] . " enviou uma mensagem:";

        if(strlen($request->chat_message) > 30){
            $chat_message = str_split($request->chat_message, 10)[0] . "..."; 
        } else {
            $chat_message = $request->chat_message;
        }

        $notification_type = 2;
        Event::dispatch(new SendNotifications($message, $chat_message, $user_from, $user_to, $notification_type));

        return response()->json([
            'last_notification' => $notification->created_at
        ], Response::HTTP_OK);
    }

    static public function getChatNotific($userId){
        $notification = ChatNotification::where('user_to', '=', $userId)->where('content', '=', 'chat')->get();

        if(count($notification) > 0) {
            return response()->json([
                'chat_notification' => $notification
            ], Response::HTTP_OK);
        }
    }

    public function destroyChatNotific(User $user_from, User $user_to){
        $notification = ChatNotification::where('user_from', '=', $user_from->id)->where('user_to', '=', $user_to->id)->where('content', '=', 'chat')->delete();
        
        return response()->json([
            'chat_notification' => 'Notificação foi excluída'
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
        Event::dispatch(new SendNotifications($message, null, Auth::user(), $user_to, $notification_type));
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
            $notification = PartnershipNotification::where('user_to', '=', $user_to->id)->where('content', '=', $request->notification_content)->delete();
        }

        return response()->json([
            'partner_notification' => 'Notificação foi excluída'
        ], Response::HTTP_OK);
    }

    // FEED SECTION
    public function getFeedNotification($user_id){
        $feed_notifications = PostNotification::where(
            'user_to', '=', $user_id
        )->where(
            function($query) {
                $query->where(
                    'type', '=', '1'
                )->orWhere(
                    'type', '=', '2'
                )->orWhere(
                    'type', '=', '3'
                );
            }
        )->where(
            'readed', '=', 0
        )->get();

        if($feed_notifications){
            return response()->json([
                'feed_notifications' => $feed_notifications
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'error' => 'Não há nenhuma notificação'
            ], Response::HTTP_OK);
        }
    }

    public function readNotification(PostNotification $notification){
        if($notification){
            $notification->readed = 1;
            $notification->save();

            $notificationsLeft = PostNotification::where(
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

    // LIKE
    public function storeJoinRequestNotification(Request $request){
        $notification = new PostNotification();
        $notification->post_id = $request->post_id;
        $notification->user_from = $request->user_from;

        /* 
        Type 1: like
        **/
        $notification->type = "1";
        $notification->user_to = $request->user_to;
        $notification->readed = 0;
        $notification->save();

        $user_to = User::find($request->user_to);
        $message = explode(" ", Auth::user()->name)[0] . " gostaria de participar da sua ideia";

        // $type refers to the type of the notification
        $notification_type = 1;
        Event::dispatch(new SendNotifications($message, null, Auth::user(), $user_to, $notification_type));

        return response()->json([
            'message' => 'Notification Sent',
        ], Response::HTTP_OK);
    }

    public function destroyJoinRequestNotification($user_from){
        $notification = PostNotification::select(
            'id'
        )->where(
            'user_from', '=', $user_from
        )->where(
            'type', '=', '1'
        )->first();

        if($notification){
            $notification->delete();

            return response()->json([
                'message' => 'Notificação do like excluída!'
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'error' => 'Essa notificação não existe...'
            ], Response::HTTP_OK);
        }
    }
}
