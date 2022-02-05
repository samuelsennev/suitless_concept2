<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Partnership;
use App\Models\User;
use App\Models\UserExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function sendInvite($userId, Request $request){
        Validator::make($request->all(), [
            'invite_message' => ['required', 'string', 'max:255'],
            // 'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['required', 'accepted'] : '',
        ])->validate();

        $user = User::find($userId);

        if($user){
            $partnership = new Partnership();
            $partnership->user_from = Auth::user()->id;
            $partnership->user_to = $userId;
            $partnership->message = $request->input('invite_message');
            $partnership->status = 1;

            $partnership->save();

            $notification = new Notification();
            $notification->user_from = Auth::user()->id;
            $notification->user_to = $userId;
            $notification->partnership_id = $partnership->id;
            $notification->content = 'partner request';

            $notification->save();

            $user_name = explode(" ", $user->name);
            $user_name = implode("_", $user_name);

            return redirect()->route('get-userPage', $user_name);
        } else {
            return redirect();
        }
    }
}
