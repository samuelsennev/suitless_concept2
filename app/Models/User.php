<?php

namespace App\Models;

use App\Models\Chat\ChatRoom;
use App\Models\Chat\ChatRoomAllowedUser;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Models\Notification\ChatNotification;
use App\Models\Notification\PartnershipNotification;
use App\Models\Notification\IdeaNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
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
        'last_seen'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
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
        'password',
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
        'chat_rooms'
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
        'profile_photo_url',
    ];

    protected function defaultProfilePhotoUrl()
    {
        return asset('storage/profile-photos/default_no_gender.jpg');
    }

    public function canJoinRoom($room_key){
        $isAllowed = false;
        $room = ChatRoom::where('key', $room_key)->first();

        if($room){
            $isAllowed = $room->allowed_users->where('id', Auth::user()->id)->first() ? true : false;
        }

        return $isAllowed;
    }

    protected function chatRooms(): Attribute {
        return new Attribute(
            get: fn() => $this->chat_rooms(),
        );
    }

    /**
     * List $this user chat_rooms
     *
     * 1: all $rooms $user->id == 'admin' && $user->id == 'member'
     *
     * 2: only those $user->id == 'admin'
     *
     * 3: only those $user->id == 'member'
     * @param [type] $type_of_listing -> 1, 2 or 3?
     * @return void
     */
    public function chat_rooms($type_of_listing = 1){
        $chat_rooms = null;

        switch ($type_of_listing) {
            case 1: {
                $rooms = ChatRoom::select(
                    'chat_rooms.key',
                    'chat_rooms.title',
                    'chat_rooms.description',
                    'chat_rooms.profile_photo_path',
                    'chat_rooms.created_at'
                )->leftJoin(
                    'chat_room_allowed_users', function($join){
                        $join->on(
                            'chat_room_allowed_users.room_key', 'chat_rooms.key'
                        )->where(
                            'chat_room_allowed_users.user_allowed', $this->id
                        );
                    }
                )->where(
                    function($query){
                        $query->where([
                            'chat_room_allowed_users.user_allowed' => $this->id,
                            'chat_room_allowed_users.show_chat_room' => 0
                        ]);
                    }
                )->orWhere(
                    'chat_rooms.user_host', $this->id
                )->orderByDesc(
                    'chat_rooms.created_at'
                )->get();

                $chat_rooms = $rooms;
                break;
            }

            case 2: {
                $rooms = ChatRoom::select(
                    'chat_rooms.key',
                    'chat_rooms.title',
                    'chat_rooms.description',
                    'chat_rooms.profile_photo_path',
                    'chat_rooms.created_at'
                )->where(
                    'chat_rooms.user_host', $this->id
                )->orderByDesc(
                    'chat_rooms.created_at'
                )->get();

                $chat_rooms = $rooms;
                break;
            }

            case 3: {
                $rooms = ChatRoom::select(
                    'chat_rooms.key',
                    'chat_rooms.title',
                    'chat_rooms.description',
                    'chat_rooms.profile_photo_path',
                    'chat_rooms.created_at'
                )->leftJoin(
                    'chat_room_allowed_users', function($join){
                        $join->on(
                            'chat_room_allowed_users.room_key', 'chat_rooms.key'
                        )->where(
                            'chat_room_allowed_users.user_allowed', $this->id
                        );
                    }
                )->where(
                    function($query){
                        $query->where([
                            'chat_room_allowed_users.user_allowed' => $this->id,
                            'chat_room_allowed_users.show_chat_room' => 0
                        ]);
                    }
                )->orderByDesc(
                    'chat_rooms.created_at'
                )->get();

                $chat_rooms = $rooms;
                break;
            }
        }

        return $chat_rooms;
    }

    public function ideas() {
        return $this->hasMany(Idea:: class, 'user_id', 'id');
    }

    public function interested_ideas(){
        return $this->hasMany(JoinRequest::class, 'user_id', 'id');
    }

    public function forums(){
        return $this->hasMany(Forum::class, 'user_id', 'id');
    }

    // User's Direct Interaction With Others Section
    public function messages() {
        return $this->hasMany(Message::class, 'user_from', 'id');
    }

    public function partnerships() {
        return $this->hasMany(Partnership::class, 'user_from', 'id');
    }

    // Invite Links Section
    public function friendsLinks() {
        return $this->hasMany(FriendLink::class, 'user_from', 'id');
    }

    // User's Recommendation Section
    public function feedbacks() {
        return $this->hasMany(Feedback::class, 'user_from', 'id');
    }

    public function suggestions() {
        return $this->hasMany(Suggestion::class, 'user_from', 'id');
    }

    // Additional Info Section
    public function experiences() {
        return $this->hasMany(UserExperience::class, 'user_id', 'id')->orderByDesc('created_at');
    }

    public function graduations() {
        return $this->hasMany(UserGraduation::class, 'user_id', 'id')->orderByDesc('created_at');
    }

    public function occupationAreas() {
        return $this->hasMany(UserOccupationArea::class, 'user_id', 'id')->orderByDesc('created_at');
    }

    // Notifications Section
    public function chat_notifications() {
        return $this->hasMany(ChatNotification::class, 'user_to', 'id');
    }

    public function partnership_notifications() {
        return $this->hasMany(PartnershipNotification::class, 'user_to', 'id');
    }

    public function feed_notifications() {
        return $this->hasMany(IdeaNotification::class, 'user_to', 'id');
    }
}
