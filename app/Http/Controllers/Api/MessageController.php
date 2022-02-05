<?php

namespace App\Http\Controllers\Api;

use App\Events\Chat\SendMessage;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Partnership;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Symfony\Component\HttpFoundation\Response;

class MessageController extends Controller
{
    public function listMessages(User $user)
    {
        $user_from = Auth::user()->id;
        $user_to = $user->id;

        $messages = Message::where(
            function($query) use ($user_from, $user_to) {
                $query->where([
                    'user_from' => $user_from,
                    'user_to' => $user_to,
                ]);
            }
        )->orWhere(
            function($query) use ($user_from, $user_to) {
                $query->where([
                    'user_from' => $user_to,
                    'user_to' => $user_from,
                ]);
            }
        )->orderBy('created_at', 'ASC')->get();

        return response()->json([
            'messages' => $messages
        ], Response::HTTP_OK);
    }

    public function lastMessages(User $user)
    {
        $user_from = Auth::user()->id;
        $user_to = $user->id;

        $last_message = Message::select(
            'user_from',
            'content',
            'created_at'
        )->where(
            function($query) use ($user_from, $user_to) {
                $query->where([
                    'user_from' => $user_from,
                    'user_to' => $user_to,
                ]);
            }
        )->orWhere(
            function($query) use ($user_from, $user_to) {
                $query->where([
                    'user_from' => $user_to,
                    'user_to' => $user_from,
                ]);
            }
        )->orderBy('created_at', 'DESC')->first();

        if($last_message){
            return response()->json([
                'last_message' => ['user_from' => $last_message->user_from, 'content' => $last_message->content, 'created_at' => $last_message->created_at]
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'last_message' => null
            ], Response::HTTP_OK);
        }
    }

    public function getNotifications(){
        $chat_notification = Notification::select('user_from', 'created_at')->where('user_to', '=', Auth::user()->id)->where('content', '=', 'chat')->get();
        
        return response()->json([
            'chat_notification' => $chat_notification,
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
        } else {
            $message = new Message();
            $message->user_from = Auth::user()->id;
            $message->user_to = $request->user_to;
            $message->content = filter_var($request->content, FILTER_SANITIZE_STRIPPED);
            $message->save();
    
            Event::dispatch(new SendMessage($message, $request->user_to));
        }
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
