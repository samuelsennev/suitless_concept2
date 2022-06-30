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
    /**
     * This function is only used to list the auth's user's chat rooms and show it on the Users/UserProfile.vue
     *
     * @return void
     */
    public function myChatRoomList(){
        $user = User::find(Auth::user()->id);
        $chat_rooms = null;

        if($user){
            $chat_rooms = $user->chat_rooms(2);
        }

        return response()->json([
            'chat_rooms' => $chat_rooms
        ]);
    }

    public function storeChatRoom(Request $request){
        $errors = Validator::make($request->all(), [
            'room_title' => ['required', 'string', 'min:5', 'max:25'],
            'room_description' => ['required', 'string', 'max:100'],
            'room_participants' => ['array', 'min:0'],
            'room_photo' => ['nullable', 'mimes:jpg,jpeg,png', 'max:1024'],
        ])->errors();

        if(count($errors) > 0){
            if($request->from == 'user_profile'){
                return response()->json([
                    'errors' => $errors
                ]);
            }

            return redirect()->route('web.chatRoomsPage')->with(['message' => ['errors' => $errors]]);
        }

        $room = ChatRoom::select('key')->where('title', 'LIKE', "%{$request->room_title}%")->first();
        $room_already_created = $room ? true : false;

        if($room_already_created){
            return response()->json([
                'status' => [
                    'error' => [
                        'title' => 'Opsss...',
                        'message' => 'Essa conversa já existe! Gostaria de ir pra lá?'
                    ],
                ],
                'room_key' => $room->key,
            ], Response::HTTP_OK);
        }

        $room = new ChatRoom();
        $room->key = time();
        $room->user_founder = Auth::user()->id;
        $room->user_host = Auth::user()->id;
        $room->title = $request->room_title;
        $room->description = $request->room_description;

        if($request->file('room_photo')){
            $room_photo_path = $request->file('room_photo')->store('chat-room-photo', 'public');
            $room->profile_photo_path = $room_photo_path;
        }

        $room->destroyed = 0;
        $room->save();

        foreach($request->room_participants as $participant){
            $room_member = new ChatRoomAllowedUser();
            $room_member->room_key = $room->key;
            $room_member->user_allowed = $participant['id'];

            if($room->user_host == $participant['id']){
                $room_member->role = 'admin';
            }

            $room_member->save();
        }

        if($request->from == 'user-profile' || $request->from == 'see-idea'){
            return response()->json([
                'status' => [
                    'success' => [
                        'title' => 'Conversa criada!',
                        'message' => 'Gostaria de ir pra lá?'
                    ],
                ],
                'room_key' => $room->key,
            ]);
        }

        return redirect()->route('web.chatRoomsPage')->with(['message' => ['success' => 'Canal criado!']]);
    }

    public function updateChatRoom($roomKey, Request $request){
        $errors = Validator::make($request->all(), [
            'room_title' => ['required', 'string', 'min:5', 'max:25'],
            'room_description' => ['required', 'string', 'max:100'],
            'room_photo' => ['nullable', 'mimes:jpg,jpeg,png', 'max:1024'],
        ])->errors();

        if(count($errors) > 0){
            return redirect()->back()->with(['message' => ['errors' => $errors]]);
        }

        $room = ChatRoom::where('key', $roomKey)->where('user_host', Auth::user()->id)->first();

        if($room && $room->destroyed == 0){
            $room->title = $request->room_title;
            $room->description = $request->room_description;

            if($request->file('room_photo')){
                $room_photo_path = $request->file('room_photo')->store('chat-room-photo', 'public');
                $room->profile_photo_path = $room_photo_path;
            }

            $room->save();

            return redirect()->back()->with(['message' => ['success' => 'Canal editado com sucesso!']]);
        }

        return response()->json([
            'errors' => 'Esse canal não existe ou você não tem permissão para alterá-lo!'
        ], Response::HTTP_OK);
    }

    public function destroyChatRoom($roomKey){
        $room = ChatRoom::where('key', $roomKey)->where('user_host', Auth::user()->id)->first();

        if($room){
            $room->delete();
            Message::where('room_key', $room->key)->delete();

            return response()->json([
                'success' => 'room deleted.'
            ], Response::HTTP_OK);
        }

        return response()->json([
            'error' => 'Opsss... esse canal não existe!'
        ], Response::HTTP_OK);
    }

    public function addParticipant(Request $request, $roomKey){
        $errors = Validator::make($request->all(), [
            'user_id' => ['required', 'numeric'],
        ])->errors();

        if(count($errors) > 0){
            return response()->json([
                'status' => [
                    'error' => [
                        'title' => 'Opsss...',
                        'message' => 'Algo deu errado, tente novamente!'
                    ],
                ],
            ], Response::HTTP_OK);
        }

        $room = ChatRoom::where('key', $roomKey)->where('user_host', Auth::user()->id)->first();
        $user = User::find($request->user_id);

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

            broadcast(new SendMessage($message, $room));

            if($request->from == 'user-profile'){
                return response()->json([
                    'status' => [
                        'success' => [
                            'title' => explode(' ', $user->name)[0] . ' ' . explode(' ', $user->name)[1] . ' agora faz parte da conversa!',
                            'message' => 'Gostaria de ir para a conversa?'
                        ],
                    ],
                    'room_key' => $room->key,
                ], Response::HTTP_OK);
            }

            $allowed_users_updated = $room->allowed_users;

            return response()->json([
                'status' => 'success',
                'room_key' => $room->key,
                'allowed_users_updated' => $allowed_users_updated
            ], Response::HTTP_OK);
        }

        return response()->json([
            'status' => [
                'error' => [
                    'title' => 'Opsss...',
                    'message' => 'Algo deu errado, tente novamente!'
                ],
            ],
        ], Response::HTTP_OK);
    }

    public function removeParticipant($room_key, $user_id){
        $room = ChatRoom::where('key', $room_key)->where('user_host', Auth::user()->id)->first();
        $user_to = User::select('id', 'name')->where('id', $user_id)->first();

        if(($room && $room->destroyed == 0) && $user_to){
            if($user_to->canJoinRoom($room->key)){
                ChatRoomAllowedUser::where(
                    'room_key', $room->key
                )->where(
                    'user_allowed', $user_to->id
                )->delete();

                $message = new Message();
                $message->user_from = Auth::user()->id;
                $message->room_key = $room->key;
                $message->content = "$user_to->name foi removido(a)";
                $message->type = 2; // 2 = user removed
                $message->save();

                ChatNotification::where('user_to', $user_to->id)->delete();

                broadcast(new RemovedUser($user_to, $message, $room));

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

    // participant decides by (his/her)self to leave the room
    public function leaveRoom($roomKey){
        $room = ChatRoom::select('id', 'key')->where('key', $roomKey)->first();
        $must_delete_the_room = false;
        $user_leaving = Auth::user();

        if($room){
            $chat_room_user = $room->allowed_users->find($user_leaving->id);
            
            if($chat_room_user->room_role == 'admin'){
                if($room->allowed_users->count() > 1){
                    $oldest_room_member = User::find($room->allowed_users->where('id', '!=', $user_leaving->id)->first())->first();

                    ChatRoom::where('key', $room->key)->update(['user_host' => $oldest_room_member->id]);
                    ChatRoomAllowedUser::where('user_allowed', $oldest_room_member->id)->update(['role' => 'admin']);
                } else {
                    $must_delete_the_room = true;
                }
            }

            ChatRoomAllowedUser::where('room_key', $room->key)->where('user_allowed', $user_leaving->id)->delete();
            ChatNotification::where('room_key', $room->key)->where('user_to', $user_leaving->id)->delete();

            // if($must_delete_the_room){
            //     return ChatRoomController::destroyChatRoom($room->key);
            // } else {
            //     $user_left_message = new Message();
            //     $user_left_message->user_from = $user_leaving->id;
            //     $user_left_message->room_key = $room->key;
            //     $user_left_message->content = $user_leaving->name . " saiu";
            //     $user_left_message->type = 1; // user left
            //     $user_left_message->save();
                
            //     broadcast(new RemovedUser($user_leaving, $user_left_message, $room));

            //     $message_content = $oldest_room_member->name . " agora é o(a) administrador(a)";

            //     $new_admin_message = new Message();
                
            //     if($oldest_room_member )
            //     $new_admin_message->user_from = $oldest_room_member->id;
            //     $new_admin_message->room_key = $room->key;
            //     $new_admin_message->content = $message_content;
            //     $new_admin_message->type = 4; // user is now an admin
            //     $new_admin_message->save();

            //     broadcast(new RemovedUser($oldest_room_member, $new_admin_message, $room));
            // }

            return response()->json([
                'status' => 'success',
            ], Response::HTTP_OK);
        }

        return response()->json([
            'error' => 'Canal de chat não existe...'
        ], Response::HTTP_OK);       
    }
}
