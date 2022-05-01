<?php

namespace App\Http\Controllers\Api\Chat;

use App\Events\Chat\SendMessage;
use App\Events\Notification\SendNotifications;
use App\Http\Controllers\Controller;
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
            $message->content = $request->content;
            $message->save();

            $user_to = User::find($request->user_to);

            // check if user_from is already talking with user_to or if it is a new convesation
            $chatting = Chatter::where(
                function($query) use ($user_to){
                    $query->where([
                        'user_from' => Auth::user()->id,
                        'user_to' => $user_to->id
                    ])->orWhere([
                        'user_from' => $user_to->id,
                        'user_to' => Auth::user()->id
                    ]);
                }
            )->first();

            if(!$chatting){
                $chatters = new Chatter();
                $chatters->user_from = Auth::user()->id;
                $chatters->user_to = $user_to->id;

                // 1 for active
                // 0 for !active
                $chatters->status = 1;

                $chatters->save(); 
            }


            Event::dispatch(new SendMessage($message, $user_to));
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
