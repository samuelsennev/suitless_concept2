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
            'phone_prefix' => ['required', 'number', 'min:2', 'max:3'],
            'phone' => ['required', 'number', 'min:11|max:11'],
            'birthday_day' => ['required', 'number', 'min|max:2'],
            'birthday_month' => ['required', 'number', 'min|max:2'],
            'birthday_year' => ['required', 'number', 'min|max:4'],
            'password' => $this->passwordRules(),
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
