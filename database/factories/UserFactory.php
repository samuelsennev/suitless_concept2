<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Laravel\Jetstream\Features;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $ddd_list = [
            11, 12, 13, 14, 15, 16, 17, 18, 19, 21, 22, 24, 27, 28, 31, 32, 33, 34, 35, 37, 38, 41, 42, 43, 44, 45, 46, 47, 48, 49, 51,
            53, 54, 55, 61, 62, 63, 64, 65, 66, 67, 68, 69, 71, 73, 74, 75, 77, 79, 81, 82, 83, 84, 85, 86, 87, 88, 89, 91, 92, 93, 94, 
            95, 96, 97, 98, 99,
        ];

        $roles = [
            'Executivo',
            'Programação',
            'Design',
            'Produto',
            'Marketing',
            'Financeiro',
            'Jurídico',
            'Inovador',
            'Empreendedor',
        ];

        return [
            'name' => $this->faker->name(),
            'bio' => 'Teste',
            'intention' => rand(1, 3),
            'foundUsFrom' => 'Instagram',
            'role' => $roles[array_rand($roles, 1)],
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'phone' => array_rand($ddd_list, 1) . rand(111111111, 999999999),
            'birthday' => Carbon::now()->subDays(rand(4380, 37220)),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // the password is 'password'
            'remember_token' => Str::random(10),
            'isAllowedToLogin' => 1,
            'isAdmin' => 0
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }

    /**
     * Indicate that the user should have a personal team.
     *
     * @return $this
     */
    public function withPersonalTeam()
    {
        if (! Features::hasTeamFeatures()) {
            return $this->state([]);
        }

        return $this->has(
            Team::factory()
                ->state(function (array $attributes, User $user) {
                    return ['name' => $user->name.'\'s Team', 'user_id' => $user->id, 'personal_team' => true];
                }),
            'ownedTeams'
        );
    }
}
