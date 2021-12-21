<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function store(Request $request){
        $notification = new Notification();
        $notification->user_from = Auth::user()->id;
        $notification->user_to = $request->user_to;
        $notification->content = $request->content;
        $notification->save();
    }

    static public function get(){
        $notification = Notification::where('user_to', '=', Auth::user()->id)->get();

        if(count($notification) > 0) {
            dd('tem notification');
        }
    }

    public function destroy($id){

    }
}
