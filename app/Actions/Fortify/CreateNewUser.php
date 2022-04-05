<?php

namespace App\Actions\Fortify;

use App\Models\FriendLink;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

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
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'bio' => ['required', 'string', 'max:255'],
            'atuacao' => ['required', 'string', 'max: 12'],
            'cod_area' => ['required', 'numeric', 'min:11'],
            'numero_celular' => ['required', 'numeric', 'max:999999999'],
            'dia_nascimento' => ['required', 'numeric', 'min:1', 'max:31'],
            'mes_nascimento' => ['required', 'numeric', 'min:1', 'max:12'],
            'ano_nascimento' => ['required', 'numeric', 'min:1920', 'max:2010'],
            'password' => $this->passwordRules(),
            'password_confirmation' => ['required', 'string', 'min:8']
            // 'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['required', 'accepted'] : '',
        ])->validated();

        $link = FriendLink::where('id', '=', $input['linkId'])->first();
         
        if($link){
            $link->status = "Usado";
            $link->save();
        }
 
        return User::create([
            'name' => Str::title($input['nome']),
            'email' => $input['email'],
            'bio' => Str::title($input['bio']),
            'role' => Str::title($input['atuacao']),
            'phone' => $input['cod_area'] . $input['numero_celular'],
            'birthday' => $input['ano_nascimento'] . "-" . $input['mes_nascimento'] . "-" .$input['dia_nascimento'],
            'password' => Hash::make($input['password']),
            'isAllowedToLogin' => 1,
            'isAdmin' => 0,
        ]);
    }
}
