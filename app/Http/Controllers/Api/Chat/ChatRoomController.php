<?php

namespace App\Http\Controllers\Api\Chat;

use App\Events\Chat\RemovedUser;
use App\Events\Chat\SendMessage;
use App\Events\Notification\SendNotifications;
use App\Http\Controllers\Controller;
use App\Models\Chat\ChatRoom;
use App\Models\Chat\ChatRoomAllowedUser;
use App\Models\Message;
use App\Models\Notification\ChatNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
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
        $room->destroyed = 0;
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

        if($room && $room->destroyed == 0){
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
    }

    public function destroyChatRoom($roomKey){
        $room = ChatRoom::where('key', $roomKey)->where('user_host', Auth::user()->id)->first();

        if($room && $room->destroyed == 0){
            // if($room->allowedUsers){
            //     $message = Auth::user()->name . " apagou o canal " . $room->title;

            //     foreach($room->allowedUsers as $user){
            //         if(!$user->id == Auth::user()->id){
            //             $notification = new ChatNotification();
            //             $notification->user_from = Auth::user()->id;
            //             $notification->user_to = $user->id;
            //             $notification->room_key = $room->key;
            //             $notification->content = 'chat deleted';
            //             $notification->save();

            //             $message = explode(' ', Auth::user()->name)[0] . " apagou o canal " . $room->title;
            //             $user_to = User::find($notification->user_to);
            //             $notification_type = 2;

            //             Event::dispatch(new SendNotifications($message, null, $room->key, Auth::user(), $user_to, $notification_type));
            //         }
            //     }
            // }

            $room->destroyed = 1;
            $room->save();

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

        if(($room && $room->destroyed == 0) && $user){
            $allow_room_participant = new ChatRoomAllowedUser();
            $allow_room_participant->room_key = $room->key;
            $allow_room_participant->user_allowed = $user->id;
            $allow_room_participant->show_chat_room = 0;
            $allow_room_participant->save();

            // Add in the chatbox the $message->content
            $message = new Message();
            $message->user_from = Auth::user()->id;
            $message->room_key = $room->key;
            $message->content = "$user->name foi adicionado(a)";
            $message->type = 3; // 3 = user added
            $message->save();
            
            Event::dispatch(new SendMessage($message, $room));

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
        $user = User::select('id', 'name')->where('id', $userId)->first();

        if(($room && $room->destroyed == 0) && $user){
            if($user->canJoinRoom($room->key)){
                ChatRoomAllowedUser::where(
                    'room_key', $room->key
                )->where(
                    'user_allowed', $user->id
                )->delete();

                $message = new Message();
                $message->user_from = Auth::user()->id;
                $message->room_key = $room->key;
                $message->content = "$user->name foi removido(a)";
                $message->type = 2; // 2 = user removed
                $message->save();

                ChatNotification::where('user_to', $userId)->delete();

                broadcast(new RemovedUser($user, $message, $room));

                return response()->json([
                    'status' => 'user removed',
                ], Response::HTTP_OK);
            }

            return response()->json([
                'error' => 'Esse participante não pertence ao canal'
            ], Response::HTTP_OK);
        }

        return response()->json([
            'error' => 'Canal de chat e/ou usuário não existe(em)'
        ], Response::HTTP_OK);
    }

    // If the room was detroyed and the Auth::user() wants to remove the room's card from his/her Rooms.vue
    public function hideRoomForever($roomKey){
        $room = ChatRoom::where('key', $roomKey)->first();
        $me = User::select('id')->where('id', Auth::user()->id)->first();

        if($room && $me->canJoinRoom($roomKey)){
            $allowed_users_counter = ChatRoomAllowedUser::where('room_key', $roomKey)->count();

            if($allowed_users_counter > 1){
                ChatRoomAllowedUser::where(
                    function($query) use ($roomKey, $me) {
                        $query->where([
                            'room_key' => $roomKey,
                            'user_allowed' => $me->id,
                        ]);
                    }
                )->delete();
            } else {
                Message::where('room_key', $roomKey)->delete();
                ChatRoom::where('key', $roomKey)->delete();
            }

            return response()->json([
                'success' => 'room destroyed'
            ], Response::HTTP_OK);
        }

        return response()->json([
            'error' => 'Canal não existe ou você não tem permissão para acessá-lo'
        ], Response::HTTP_OK);
    }

    // participant decides by (his/her)self to leave the room
    public function leaveRoomForever($roomKey){
        $room = ChatRoom::where('key', $roomKey)->first();
        $me = User::where('id', Auth::user()->id)->first();

        if($room && ($me && $me->canJoinRoom($room->key))){
            ChatRoomAllowedUser::where('room_key', $room->key)->where('user_allowed', $me->id)->delete();
            ChatNotification::where('user_to', $me->id)->delete();
            
            if($room->destroyed != 0){
                $message = new Message();
                $message->user_from = Auth::user()->id;
                $message->room_key = $room->key;
                $message->content = "$me->name saiu";
                $message->type = 1; // 1 = user left
                $message->save();

                broadcast(new RemovedUser($me, $message, $room));
            }

            return response()->json([
                'status' => 'user left',
            ], Response::HTTP_OK);
        }

        return response()->json([
            'error' => 'Canal de chat e/ou usuário não existe(em)'
        ], Response::HTTP_OK);
    }
}
