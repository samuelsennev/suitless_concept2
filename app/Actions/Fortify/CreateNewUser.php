<?php

namespace App\Actions\Fortify;

use App\Models\FriendLink;
use App\Models\User;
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'bio' => ['required', 'string', 'max:255'],
            'prefixo' => ['required', 'numeric', 'min:11'],
            'celular' => ['required', 'numeric', 'max:999999999'],
            'dia_nascimento' => ['required', 'numeric', 'min:1', 'max:31'],
            'mes_nascimento' => ['required', 'numeric', 'min:1', 'max:12'],
            'ano_nascimento' => ['required', 'numeric', 'min:1920', 'max:2010'],
            'senha' => $this->passwordRules(),
            // 'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['required', 'accepted'] : '',
        ])->validate();
 
        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'bio' => $input['bio'],
            'phone' => $input['phone_prefix'] . $input['phone'],
            'birthday' => $input['birthday_year'] . "-" . $input['birthday_month'] . "-" .$input['birthday_day'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
