<?php

namespace App\Actions\Fortify;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate and update the given user's profile information.
     *
     * @param  mixed  $user
     * @param  array  $input
     * @return void
     */
    public function update($user, array $input)
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'bio' => ['string', 'max:255'],
            'atuacao' => ['string', 'max: 11'],
            'cod_area' => ['required', 'numeric', 'min:11'],
            'numero_celular' => ['required', 'numeric', 'max:999999999'],
            'dia_nascimento' => ['required', 'numeric', 'min:1', 'max:31'],
            'mes_nascimento' => ['required', 'numeric', 'min:1', 'max:12'],
            'ano_nascimento' => ['required', 'numeric', 'min:1920', 'max:2010'],
            'photo' => ['nullable', 'mimes:jpg,jpeg,png', 'max:1024'],
        ])->validateWithBag('updateProfileInformation');

        if (isset($input['photo'])) {
            $user->updateProfilePhoto($input['photo']);
        }

        if ($input['email'] !== $user->email && $user instanceof MustVerifyEmail) {
            $this->updateVerifiedUser($user, $input);
        } else {
            $user->forceFill([
                'name' => Str::title($input['name']),
                'email' => $input['email'],
                'bio' => Str::title($input['bio']),
                'role' => Str::title($input['atuacao']),
                'phone' => $input['cod_area'] . $input['numero_celular'],
                'birthday' => $input['ano_nascimento'] . "-" . $input['mes_nascimento'] . "-" .$input['dia_nascimento'],
            ])->save();
        }
    }

    /**
     * Update the given verified user's profile information.
     *
     * @param  mixed  $user
     * @param  array  $input
     * @return void
     */
    protected function updateVerifiedUser($user, array $input)
    {
        $user->forceFill([
            'name' => Str::title($input['name']),
            'email' => $input['email'],
            'bio' => Str::title($input['bio']),
            'role' => Str::title($input['atuacao']),
            'phone' => $input['phone'],
            'birthday' => $input['birthday'],
            'email_verified_at' => null,
        ])->save();

        $user->sendEmailVerificationNotification();
    }
}
