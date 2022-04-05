<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Cashier\Billable;

class User extends Authenticatable implements MustVerifyEmail
{
    use Billable;
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'birthday',
        'phone',
        'role',
        'intention',
        'foundUsFrom',
        'isAdmin',
        'isAllowedToLogin',
        'profile_photo_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'isAdmin',
        'isAllowedToLogin',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
        'pm_last_four',
        'pm_type',
        'stripe_id',
        'trial_ends_at',
        'current_team_id',
        'created_at',
        'updated_at',
    ];

    protected $guarded = [
        'id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'profile_photo_url'
    ];

    protected function defaultProfilePhotoUrl()
    {
        return asset('storage/profile-photos/default_no_gender.jpg');
    }

    public function ideas() {
        return $this->hasMany(Idea:: class, 'user_id', 'id');
    }

    public function feedbacks() {
        return $this->hasMany(Feedback::class, 'user_from', 'id');
    }

    public function forums(){
        return $this->hasMany(Forum::class, 'user_id', 'id');
    }

    public function posts(){
        return $this->hasMany(Post::class, 'user_id', 'id');
    }

    public function post_join_requests(){
        return $this->hasMany(Like::class, 'user_id', 'id');
    }

    public function friendsLinks() {
        return $this->hasMany(FriendLink::class, 'user_from', 'id');
    }

    public function messages() {
        return $this->hasMany(Message::class, 'user_from' || 'user_to', 'id');
    }

    public function notifications() {
        return $this->hasMany(Notification::class, 'user_to', 'id');
    }

    public function partnerships() {
        return $this->hasMany(Partnership::class, 'user_from' || 'user_to', 'id');
    }

    public function suggestions() {
        return $this->hasMany(Suggestion::class, 'user_from', 'id');
    }

    public function experiences() {
        return $this->hasMany(UserExperience::class, 'user_id', 'id');
    }

    public function graduations() {
        return $this->hasMany(UserGraduation::class, 'user_id', 'id');
    }

    public function occupationAreas() {
        return $this->hasMany(UserOccupationArea::class, 'user_id', 'id');
    }
}
