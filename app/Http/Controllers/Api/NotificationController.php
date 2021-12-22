<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class NotificationController extends Controller
{
    public function store(Request $request){
        $notification = new Notification();
        $notification->user_from = Auth::user()->id;
        $notification->user_to = $request->user_to;
        $notification->content = $request->content;
        $notification->save();
    }

    static public function get($userId){
        $notification = Notification::where('user_to', '=', $userId)->get();

        if(count($notification) > 0) {
            return response()->json([
                'notification' => $notification
            ], Response::HTTP_OK);
        }
    }

    public function destroy(User $user_from, User $user_to){
        $notification = Notification::where('user_from', '=', $user_from->id)->where('user_to', '=', $user_to->id)->get();

        if(count($notification) > 0){
            foreach($notification as $notific){
                $notific->delete();
            }

            return response()->json([
                'notification' => 'Notificação foi excluída'
            ], Response::HTTP_OK);
        }
    }
}
