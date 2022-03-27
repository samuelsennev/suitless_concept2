<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class IsAllowedToLogin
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
        if(Auth::check() AND Auth::user()->isAllowedToLogin == 1){
            if(!Auth::user()->intention){
                return Inertia::render('Onboarding');
            } else {
                return $next($request);
            }
        }

        $usersWaiting = array();

        $usersOnRegisterQueue = User::select(
            'id'
        )->where(
            'isAllowedToLogin', '=', 0
        )->orderBy(
            'created_at', 'ASC'
        )->get();

        foreach($usersOnRegisterQueue as $userWaiting){
            array_push($usersWaiting, $userWaiting->id);
        }

        $userPositionOnQueue = array_search(Auth::user()->id, $usersWaiting) + 1;

        return Inertia::render('RegisterQueue', [
            'queueStatus' => $usersOnRegisterQueue->count(),
            'queuePosition' => $userPositionOnQueue,
        ]);
    }
}
