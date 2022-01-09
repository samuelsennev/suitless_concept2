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
            'phone' => ['required', 'string', 'min:11', 'max:11'],
            'birthday' => ['required', 'date'],
            'password' => $this->passwordRules(),
            // 'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['required', 'accepted'] : '',
        ])->validate();
 
        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'bio' => $input['bio'],
            'phone' => $input['phone'],
            'birthday' => $input['birthday'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
