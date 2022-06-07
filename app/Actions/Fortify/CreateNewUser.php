<?php

namespace App\Actions\Fortify;

use App\Models\FriendLink;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;
use Laravel\Fortify\Rules\Password;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array  $input
     * @return \App\Models\User
     */
    public function create(array $input)
    {
        Validator::make($input, [
            'nome' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'bio' => ['required', 'string', 'min:1', 'max:100'],
            'atuacao' => ['required', 'string'],
            'numero_celular' => ['required', 'numeric', 'max:99999999999'],
            'data_nascimento' => ['required', 'date'],
            'password' => ['required', 'string', new Password, 'confirmed'],
            'password_confirmation' => ['required', 'string', 'min:8']
            // 'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['required', 'accepted'] : '',
        ])->validated();

        $link = FriendLink::where('id', '=', $input['linkId'])->first();

        if($link && explode('/', $link->url)[5] != 'lifetime'){
            $link->status = "Usado";
            $link->save();
        }
 
        return User::create([
            'name' => Str::title($input['nome']),
            'email' => $input['email'],
            'bio' => Str::title($input['bio']),
            'role' => Str::title($input['atuacao']),
            'intention' => 1,
            'foundUsFrom' => '1',
            'phone' => $input['numero_celular'],
            'birthday' => $input['data_nascimento'],
            'password' => Hash::make($input['password']),
            'isAllowedToLogin' => 1,
            'isAdmin' => 0,
        ]);
    }
}
