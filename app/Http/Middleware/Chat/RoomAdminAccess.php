<?php

namespace App\Http\Middleware\Chat;

use App\Models\Chat\ChatRoom;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class RoomAdminAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $current_url = url()->current();
        $exploded_url = explode('/', $current_url);
        
        // url pattern: suitless.com.br/chat/canal/{roomKey}/bla/bla/{another_numeric_param} => arr::first() => roomKey
        $room_key = Arr::first($exploded_url, function ($value, $key) {
            return is_numeric($value);
        });

        $room = ChatRoom::where('key', $room_key)->first();

        if($room){
            $user = User::select('id')->where('id', Auth::user()->id)->first();

            if($room->user_host == $user->id){
                return $next($request);
            }

            return redirect()->route('web.chatRoomsPage')->with(['message' => ['errors' => 'Você não tem acesso à esse canal :(']]);
        }

        return redirect()->route('web.chatRoomsPage')->with(['message' => ['errors' => 'Esse canal não existe :(']]);
    }
}
