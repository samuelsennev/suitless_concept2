<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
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
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'bio' => ['required', 'string', 'max:255'],
            'atuacao' => ['required', 'string', 'max: 11'],
            'cod_area' => ['required', 'numeric', 'min:11'],
            'numero_celular' => ['required', 'numeric', 'max:999999999'],
            'dia_nascimento' => ['required', 'numeric', 'min:1', 'max:31'],
            'mes_nascimento' => ['required', 'numeric', 'min:1', 'max:12'],
            'ano_nascimento' => ['required', 'numeric', 'min:1920', 'max:2010'],
            'password' => ['required', 'string', new Password, 'confirmed'],
            'password_confirmation' => ['required', 'string', 'min:8']
            // 'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['required', 'accepted'] : '',
        ])->validate();

        $user = new User();
        $user->name = $request->input('nome');
        $user->email = $request->input('email');
        $user->bio = $request->input('bio');
        $user->role = $request->input('atuacao');
        $user->phone = $request->input('cod_area') . $request->input('numero_celular');
        $user->birthday = $request->input('ano_nascimento') . "-" . $request->input('mes_nascimento') . "-" .$request->input('dia_nascimento');
        $user->forceFill([
            'password' => Hash::make($request->input('password')),
        ])->save();
        $user->isAdmin = 0;
        $user->isAllowedToLogin = 0;
        $user->save();

        return redirect()->route('register.queue.page');
    }

    public function getRegisterQueuePage(){
        return Inertia::render('RegisterQueue');
    }
}