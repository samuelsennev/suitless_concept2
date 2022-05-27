<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Rules\Password;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class RegisterQueueController extends Controller
{
    // store the user that registered without an invite-link
    public function store(Request $request){
        Validator::make($request->all(), [
            'nome' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'bio' => ['required', 'string', 'min:1', 'max:100'],
            'atuacao' => ['required', 'string'],
            'numero_celular' => ['required', 'numeric', 'max:99999999999'],
            'data_nascimento' => ['required', 'date'],
            'password' => ['required', 'string', new Password, 'confirmed'],
            'password_confirmation' => ['required', 'string', 'min:8']
            // 'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['required', 'accepted'] : '',
        ])->validate();

        $user = new User();
        $user->name = Str::title($request->input('nome'));
        $user->email = $request->input('email');
        $user->bio = $request->input('bio');
        $user->role = $request->input('atuacao');
        $user->intention = 1;
        $user->foundUsFrom = '1';
        $user->phone = $request->input('numero_celular');
        $user->birthday = $request->input('data_nascimento');
        $user->forceFill([
            'password' => Hash::make($request->input('password')),
        ])->save();
        $user->isAdmin = 0;
        $user->isAllowedToLogin = 0;
        $user->save();

        return redirect()->route('register.queue.page');
    }

    public function getRegisterQueuePage(){
        $user = User::select(
            'id',
            'name'
        )->where(
            'isAllowedToLogin', 0
        )->orderByDesc(
            'created_at'
        )->first();

        $usersOnQueue = User::select('id')->where('isAllowedToLogin', 0)->get();
        $queuePosition = 0;
        
        for($i = 0; $i < $usersOnQueue->count(); $i++){
            if($usersOnQueue[$i]->id == $user->id){
                $queuePosition = $i + 1;
            }
        }

        return Inertia::render('RegisterQueue', [
            'user' => $user,
            'usersOnQueue' => $usersOnQueue->count(),
            'queuePosition' => $queuePosition
        ]);
    }
}