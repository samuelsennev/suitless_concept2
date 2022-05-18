<?php

namespace App\Http\Controllers\Api\Chat;

use App\Events\Chat\SendMessage;
use App\Events\Notification\SendNotifications;
use App\Http\Controllers\Api\NotificationController;
// use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Controller;
use App\Models\Chat\ChatRoom;
use App\Models\Chat\Chatter;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Partnership;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Symfony\Component\HttpFoundation\Response;

class MessageController extends Controller
{
    public function listMessages(ChatRoom $chatRoom)
    {
        $user_from = Auth::user()->id;
        $chat_room_key = $chatRoom->key;

        $messages = Message::where(
            function($query) use ($user_from, $chat_room_key) {
                $query->where([
                    'user_from' => $user_from,
                    'room_key' => $chat_room_key,
                ]);
            }
        )->orderBy('created_at', 'ASC')->get();

        dd($messages);

        return response()->json([
            'messages' => $messages
        ], Response::HTTP_OK);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if(strip_tags($request->content) == ""){
            return response()->json([
                'error' => 'Você precisa digitar alguma coisa!'
            ], Response::HTTP_OK);
        }

        $room = ChatRoom::where('key', $request->room_key)->first();

        if($room && $room->destroyed == 0){
            $message = new Message();
            $message->user_from = Auth::user()->id;
            $message->room_key = $request->room_key;
            $message->content = $request->content;
            $message->save();
            
            broadcast(new SendMessage($message, $room))->toOthers();

            return response()->json([
                'status' => 'sent.'
            ]);
        }

        return response()->json([
            'error' => 'Esse canal não existe ou ele foi excluído...'
        ], Response::HTTP_OK);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
