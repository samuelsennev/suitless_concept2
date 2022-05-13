<?php

namespace App\Http\Controllers\Api\Chat;

use App\Http\Controllers\Controller;
use App\Models\Chat\ChatRoom;
use App\Models\Chat\ChatRoomAllowedUser;
use App\Models\User;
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
            'profile_photo' => ['nullable', 'mimes:jpg,jpeg,png', 'max:1024'],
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
                $allow_room_participant = new ChatRoomAllowedUser();
                $allow_room_participant->room_key = $room->key;
                $allow_room_participant->user_allowed = $room_participant;
                $allow_room_participant->save();
            }
        }

        return response()->json([
            'status' => 'stored',
            'chatRoomKey' => $room->key,
        ], Response::HTTP_OK);
    }

    public function updateChatRoom($roomKey, Request $request){
        $errors = Validator::make($request->all(), [
            'title' => ['required', 'string', 'min:5', 'max:25'],
            'description' => ['required', 'string', 'max:100'],
            'profile_photo' => ['nullable', 'mimes:jpg,jpeg,png', 'max:1024'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'errors' => $errors
            ], Response::HTTP_OK);
        }

        $room = ChatRoom::where('key', $roomKey)->where('user_host', Auth::user()->id)->first();

        if($room){
            $room->title = $request->title;
            $room->description = $request->description;

            $room->save();

            return response()->json([
                'success' => 'room updated.',
                'room_updated' => $room
            ], Response::HTTP_OK);
        }

        return response()->json([
            'errors' => 'Esse canal não existe ou você não tem permissão para alterá-lo!'
        ], Response::HTTP_OK);

        // $room = new ChatRoom();
        // $room->key = time();
        // $room->user_host = Auth::user()->id;
        // $room->title = $request->room_title;
        // $room->description = $request->room_description;
        // $room->save();

        // if(count($request->room_participants) > 0){
        //     foreach($request->room_participants as $room_participant){
        //         $allow_room_participan = new ChatRoomAllowedUser();
        //         $allow_room_participan->room_key = $room->key;
        //         $allow_room_participan->user_allowed = $room_participant;
        //         $allow_room_participan->save();
        //     }
        // }

        // return response()->json([
        //     'status' => 'stored',
        //     'chatRoomKey' => $room->key,
        // ], Response::HTTP_OK);
    }

    public function destroyChatRoom($roomKey){
        $room = ChatRoom::where('key', $roomKey)->where('user_host', Auth::user()->id)->first();
        
        if($room){
            if($room->allowedUsers){
                ChatRoomAllowedUser::where('room_key', $roomKey)->delete();
            }

            $room->delete();

            return response()->json([
                'success' => 'room deleted.'
            ], Response::HTTP_OK);
        }

        return response()->json([
            'error' => 'Opsss... esse canal não existe!'
        ], Response::HTTP_OK);
    }

    public function addParticipant($roomKey, $userId){
        $room = ChatRoom::where('key', $roomKey)->where('user_host', Auth::user()->id)->first();
        $user = User::where('id', $userId)->first();

        if($room && $user){
            $allow_room_participant = new ChatRoomAllowedUser();
            $allow_room_participant->room_key = $room->key;
            $allow_room_participant->user_allowed = $user->id;
            $allow_room_participant->save();

            $allowed_users_updated = $room->allowed_users;

            return response()->json([
                'status' => 'stored',
                'allowed_users_updated' => $allowed_users_updated
            ], Response::HTTP_OK);
        }

        return response()->json([
            'error' => 'Canal de chat e/ou usuário não existe(em)'
        ], Response::HTTP_OK);
    }

    public function removeParticipant($roomKey, $userId){
        $room = ChatRoom::where('key', $roomKey)->where('user_host', Auth::user()->id)->first();
        $user = User::where('id', $userId)->first();

        if($room && $user){
            $participant_allowed = ChatRoomAllowedUser::where(
                function($query) use ($roomKey, $userId){
                    $query->where([
                        'room_key' => $roomKey,
                        'user_allowed' => $userId,
                    ]);
                }
            )->first();

            if($participant_allowed){
                $participant_allowed->delete();
            }

            return response()->json([
                'status' => 'updated',
            ], Response::HTTP_OK);
        }

        return response()->json([
            'error' => 'Canal de chat e/ou usuário não existe(em)'
        ], Response::HTTP_OK);
    }
}
