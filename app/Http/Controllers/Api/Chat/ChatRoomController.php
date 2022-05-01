<?php

namespace App\Http\Controllers\Api\Chat;

use App\Http\Controllers\Controller;
use App\Models\Chat\ChatRoom;
use App\Models\Chat\ChatRoomAllowedUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class ChatRoomController extends Controller
{
    public function storeChatRoom(Request $request){
        $errors = Validator::make($request->all(), [
            'room_title' => ['required', 'string', 'min:5', 'max:25'],
            'room_description' => ['required', 'string', 'max:100'],
            'room_participants' => ['array', 'min:0'],
            'image' => ['nullable', 'mimes:jpg,jpeg,png', 'max:1024'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], Response::HTTP_OK);
        }

        $room = new ChatRoom();
        $room->key = time();
        $room->user_host = Auth::user()->id;
        $room->title = $request->room_title;
        $room->description = $request->room_description;
        $room->save();

        if(count($request->room_participants) > 0){
            foreach($request->room_participants as $room_participant){
                $allow_room_participan = new ChatRoomAllowedUser();
                $allow_room_participan->room_key = $room->key;
                $allow_room_participan->user_host = $room->user_host;
                $allow_room_participan->user_allowed = $room_participant;
                $allow_room_participan->save();
            }
        }

        return response()->json([
            'status' => 'stored'
        ], Response::HTTP_OK);
    }

    public function updateChatRoom(ChatRoom $room, Request $request){
        dd($room, $request->all());
    }

    public function destroyChatRoom(ChatRoom $room, Request $request){
        dd($room);
    }
}
