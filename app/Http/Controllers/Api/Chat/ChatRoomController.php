<?php

namespace App\Http\Controllers\Api\Chat;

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
                $message = Auth::user()->name . " apagou o canal " . $room->title;

                foreach($room->allowedUsers as $user){
                    if(!$user->id == Auth::user()->id){
                        $notification = new ChatNotification();
                        $notification->user_from = Auth::user()->id;
                        $notification->user_to = $user->id;
                        $notification->room_key = $room->key;
                        $notification->content = 'chat deleted';
                        $notification->save();
            
                        $message = explode(' ', Auth::user()->name)[0] . " apagou o canal " . $room->title;
                        $user_to = User::find($notification->user_to);
                        $notification_type = 2;
            
                        Event::dispatch(new SendNotifications($message, null, $room->key, Auth::user(), $user_to, $notification_type));
                    }
                }
            }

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

        if($room && $user){
            $allow_room_participant = new ChatRoomAllowedUser();
            $allow_room_participant->room_key = $room->key;
            $allow_room_participant->user_allowed = $user->id;
            $allow_room_participant->save();

            // $message = new Message();
            // $message->user_from = Auth::user()->id;
            // $message->room_key = $room->key;
            // $message->content = "$user->name foi adicionado(a)";
            // $message->type = 2; // 1: user left - 2: user removed - 3: user added -> this column is nullable
            // $message->save();


            // foreach($room->allowed_users as $user){
            //     $notification = new ChatNotification();
            //     $notification->user_from = Auth::user()->id;
            //     $notification->user_to = $user->id;
            //     $notification->room_key = $room->key;
            //     $notification->content = $message->content;
            //     $notification->save();
            // }            
            
            // broadcast(new SendMessage($message, $room));
            
            // $notification_message = explode(' ', Auth::user()->name)[0] . " adicionou você ao canal " . $room->title;
            // Event::dispatch(new SendNotifications($notification_message, null, null, Auth::user(), $user, 2));
            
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

    public function removeParticipant($roomKey, $userId, $messageContent = null){
        $room = ChatRoom::where('key', $roomKey)->where('user_host', Auth::user()->id)->first();
        $user = User::select('id', 'name')->where('id', $userId)->first();

        if($room && $user){
            if($user->canJoinRoom($room->key)){
                ChatRoomAllowedUser::where(
                    'room_key', $room->key
                )->where(
                    'user_allowed', $user->id
                )->delete();

                $message = new Message();
                $message->user_from = Auth::user()->id;
                $message->room_key = $room->key;

                if($messageContent){
                    $message->content = $messageContent;
                    $message->type = 1;
                } else {
                    $message->content = "$user->name foi removido(a)";
                    $message->type = 2; // 1: user left - 2: user removed - 3: user added -> this column is nullable
                }
                
                $message->save();

                broadcast(new SendMessage($message, $room));

                return response()->json([
                    'status' => 'updated',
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

    // public function removeChatRoomCard($roomKey){
    //     $room = ChatRoom::where('key', $roomKey)->first();
    // }

    public function leaveRoomForever($roomKey){
        $room = ChatRoom::where('key', $roomKey)->first();
        $me = User::find(Auth::user()->id)->first();

        if($room && $me->canJoinRoom($room->key)){
            $this->removeParticipant($roomKey, $me->id, 'leaved');
        }
    }
}
