<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Partnership;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class NotificationController extends Controller
{
    // CHAT SECTION
    public function storeChatNotific(Request $request){
        $notification = new Notification();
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
        $notification->save();

        return response()->json([
            'last_notification' => $notification->created_at
        ], Response::HTTP_OK);
    }

    static public function getChatNotific($userId){
        $notification = Notification::where('user_to', '=', $userId)->where('content', '=', 'chat')->get();

        if(count($notification) > 0) {
            return response()->json([
                'chat_notification' => $notification
            ], Response::HTTP_OK);
        }
    }

    public function destroyChatNotific(User $user_from, User $user_to){
        $notification = Notification::where('user_from', '=', $user_from->id)->where('user_to', '=', $user_to->id)->where('content', '=', 'chat')->delete();
        
        return response()->json([
            'chat_notification' => 'Notificação foi excluída'
        ], Response::HTTP_OK);
    }

    // PARTNER SECTION
    public function storePartnerNotific(Request $request){
        $notification = new Notification();
        $notification->user_from = Auth::user()->id;
        $notification->user_to = $request->user_to;
        $notification->content = $request->content;
        $notification->partnership_id = $request->partnership_id;
        $notification->save();
    }

    static public function getPartnerNotific($userId){
        $notification = Notification::where('user_to', '=', $userId)->where('content', '=', 'partner request')->get();

        if(count($notification) > 0) {
            return response()->json([
                'partner_notification' => $notification
            ], Response::HTTP_OK);
        }
    }

    public function destroyPartnerNotific(User $user_to, Request $request){
        if($request->action == 'cancelPartnershipNotification'){
            $notification = Notification::where(
                'user_to', '=', $user_to->id
            )->where(
                'user_from', '=', Auth::user()->id
            )->where(
                'content', '=', $request->notification_content
            )->delete();
        } else {
            $notification = Notification::where('user_to', '=', $user_to->id)->where('content', '=', $request->notification_content)->delete();
        }

        return response()->json([
            'partner_notification' => 'Notificação foi excluída'
        ], Response::HTTP_OK);
    }
}
