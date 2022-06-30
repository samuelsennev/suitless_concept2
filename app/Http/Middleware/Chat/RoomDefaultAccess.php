<?php

namespace App\Http\Middleware\Chat;

use App\Models\Chat\ChatRoom;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class RoomDefaultAccess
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

        $room_key = Arr::first($exploded_url, function ($value, $key) {
            return is_numeric($value);
        });

        $room = ChatRoom::where('key', $room_key)->first();

        if($room){
            $user = User::select('id')->where('id', Auth::user()->id)->first();

            if($user->canJoinRoom($room_key)){
                return $next($request);
            }


            return redirect()->route('web.chatRoomsPage')->with(['message' => ['errors' => 'Você não tem acesso à esse canal :(']]);
        }

        return redirect()->route('web.chatRoomsPage')->with(['message' => ['errors' => 'Esse canal não existe :(']]);
    }
}
