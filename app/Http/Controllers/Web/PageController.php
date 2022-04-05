<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Forum;
use App\Models\Idea;
use App\Models\JoinRequest;
use App\Models\Partnership;
use App\Models\Post;
use App\Models\Notification\PostNotification;
use App\Models\Notification\PartnershipNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class PageController extends Controller
{
    static function welcome(){
        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            // 'laravelVersion' => Application::VERSION,
            // 'phpVersion' => PHP_VERSION,
        ]);
    }

    public function onboarding(){
        return Inertia::render('Onboarding');
    }

    public function home(Request $request){
        /*
            User intention: What the userLogged is looking for inside Suitless
            intention = 1: Looking for ideas
            intention = 2: Looking for people
            intention = 3: Looking for both
        */

        $records = null;

        if(Auth::user()->intention){
            switch (Auth::user()->intention) {
                // Looking for ideas
                case 1: {
                    $posts = Post::with([
                        'user', 
                        'idea' => function ($query) {
                            $query->where('showable', '=', 0);
                        },
                        'join_requests',
                    ])->select(
                        'id',
                        'user_id',
                        'content',
                        'idea_id',
                        'created_at',
                        'updated_at',
                    )->orderBy(
                        'posts.created_at', 'DESC'
                    )->paginate(6);
    
                    $data = $posts;
    
                    break;
                }
    
                // Looking for people
                case 2: {
                    $users = User::with(
                        'graduations',
                        'experiences',
                        'occupationAreas',
                    )->select(
                        'id',
                        'name',
                        'bio',
                        'role',
                        'intention',
                        'profile_photo_path',
                    )->where(
                        'id', '!=', Auth::user()->id
                    )->paginate(8);                    
                    
                    $data = $users;
    
                    break;
                }
                
                // Looking for both
                case 3: {
                    $posts = Post::with([
                        'user', 
                        'idea' => function ($query) {
                            $query->where('showable', '=', 0);
                        },
                        'join_requests',
                    ])->select(
                        'id',
                        'user_id',
                        'content',
                        'idea_id',
                        'created_at',
                        'updated_at',
                    )->orderBy(
                        'posts.created_at', 'DESC'
                    )->get();
    
                    $users = User::with(
                        'graduations',
                        'experiences',
                        'occupationAreas',
                    )->select(
                        'id',
                        'name',
                        'bio',
                        'role',
                        'intention',
                        'profile_photo_path',
                    )->where(
                        'id', '!=', Auth::user()->id
                    )->get();
    
                    $data = $users->merge($posts)->paginate(6);
    
                    break;
                }
            }

            $records = $data;

            if($request->wantsJson()){
                return $records;
            }
        }

        return Inertia::render('Home', [
            'records' => $records,
        ]);
    }

    public function seePost($post_id){
        $postFound = Post::with([
            'user',
            'idea',
            'join_requests.user'
        ])->select(
            'id',
            'user_id',
            'content',
            'idea_id',
            'created_at',
            'updated_at',
        )->where(
            'id', '=', $post_id
        )->first();

        $url = url()->previous();
        $route = app('router')->getRoutes($url)->match(app('request')->create($url))->getName();

        return Inertia::render('SeePost', [
            'postFound' => $postFound,
            'previousRoute' => $route
        ]);
    }

    public function chat(Request $request){
        $users = User::select(
            'users.id',
            'users.name',
            'users.profile_photo_path'
        )->join('partnerships', function ($join) {
            $join->on('users.id', '=', 'partnerships.user_from')->orOn('users.id', '=', 'partnerships.user_to');
        })->where(function ($query) {
            $query->where('partnerships.user_from', '=', Auth::user()->id)
                ->orWhere('partnerships.user_to', '=', Auth::user()->id);
        })->where(
            'status', '=', "0"
        )->where(
            'users.id', '!=', Auth::user()->id
        )->paginate(7);

        if($request->wantsJson()){
            return $users;
        }

        return Inertia::render('Chat', [
            'users' => $users
        ]);
    }

    public function sendInvitePage($userName){
        $userNameExploded = explode("_", $userName);
        $userName = implode(" ", $userNameExploded);
        
        if($userName == Auth::user()->name){
            return redirect()->route('my-profile');
        } else {
            $userFound = User::select(
                'id',
                'name',
                'profile_photo_path',
                'bio',
                'role'
            )->where(
                'users.name', '=', $userName
            )->first();
    
            if($userFound){    
                $partnership = Partnership::where(
                    function ($query) use ($userFound) {
                        $query->where([
                            'user_from' => $userFound->id,
                            'user_to' => Auth::user()->id,
                        ]);
                    }
                )->orWhere(
                    function ($query) use ($userFound) {
                        $query->where([
                            'user_from' => Auth::user()->id,
                            'user_to' => $userFound->id,
                        ]);
                    }
                )->first();

                if(!$partnership){
                    return Inertia::render('PartnerInvites/SendInvitePage', [
                        'userFound' => $userFound,
                    ]);
                } else {
                    return redirect()->route('get-userPage', $userName);
                }
            } else {
                return redirect()->route('home');
            }
        }
    }

    public function findPartner(Request $request){
        if($request->has('busca')){
            Validator::make($request->all(), [
                'busca' => ['required', 'string', 'max:40'],
            ])->validate();

            $timestamps = date('Y-m-d H:i:s');
    
            DB::table('generalized_searches')->insert([
                'user_from' => Auth::id(), 
                'content' => $request->input('busca'),
                'created_at' => $timestamps,
                'updated_at' => $timestamps
            ]);

            $users = User::select(
                'id',
                'name',
                'bio',
                'role',
                'profile_photo_path',
            )->where(
                'name', 'LIKE', "%{$request->input('busca')}%"
            )->paginate(7);

            if($request->has('users') && $request->wantsJson()){
                return $users;
            }

            $experiences = User::select(
                'users.id',
                'users.name',
                'users.bio',
                'users.role',
                'users.profile_photo_path',
                'user_experiences.locale',
                'user_experiences.experience',
                'user_experiences.experience_date',
            )->join(
                'user_experiences', 'user_experiences.user_id', '=', 'users.id'
            )->where(
                'user_experiences.experience', 'LIKE', "%{$request->input('busca')}%"
            )->where(
                'users.id', '!=', Auth::user()->id
            )->paginate(7);

            if($request->has('experiences') && $request->wantsJson()){
                return $experiences;
            }

            $occupation_areas = User::select(
                'users.id',
                'users.name',
                'users.bio',
                'users.role',
                'users.profile_photo_path',
                'user_occupation_areas.area',
            )->join(
                'user_occupation_areas', 'user_occupation_areas.user_id', '=', 'users.id'
            )->where(
                'user_occupation_areas.area', 'LIKE', "%{$request->input('busca')}%"
            )->where(
                'users.id', '!=', Auth::user()->id
            )->paginate(7);

            if($request->has('occupation_areas') && $request->wantsJson()){
                return $occupation_areas;
            }

            return Inertia::render('FindPartner', [
                'users' => $users,
                'experiences' => $experiences,
                'occupation_areas' => $occupation_areas,
            ]);
        }

        return Inertia::render('FindPartner', [
            'users' => null,
            'experiences' => null,
            'occupation_areas' => null,
        ]);
    }

    public function showPartners(Request $request){
        $partners = User::select(
            'users.id',
            'users.name',
            'users.profile_photo_path',
            'users.bio',
            'users.role',
            'partnerships.created_at as partners_since'
        )->join('partnerships', function ($join) {
            $join->on('users.id', '=', 'partnerships.user_from')->orOn('users.id', '=', 'partnerships.user_to');
        })->where(function ($query) {
            $query->where('partnerships.user_from', '=', Auth::user()->id)
                ->orWhere('partnerships.user_to', '=', Auth::user()->id);
        })->where(
            'status', '=', "0"
        )->where(
            'users.id', '!=', Auth::user()->id
        )->paginate(6);

        if($request->wantsJson()){
            return $partners;
        }

        return Inertia::render('ShowPartners', [
            'partners' => $partners,
        ]);
    }

    public function showReceivedInvites(Request $request){
        PartnershipNotification::where(
            'content', '=', 'partner request'
        )->where(
            'user_to', '=', Auth::user()->id
        )->delete();

        $received_invites = User::select(
            'users.id',
            'users.name',
            'users.profile_photo_path',
            'users.bio',
            'users.role',
            'partnerships.created_at as received_at',
            'partnerships.message as invite_message'
        )->join('partnerships', function ($join) {
            $join->on('users.id', '=', 'partnerships.user_from')->orOn('users.id', '=', 'partnerships.user_to');
        })->where(function ($query) {
            $query->where('partnerships.user_to', '=', Auth::user()->id);
        })->where(
            'status', '=', "1"
        )->where(
            'users.id', '!=', Auth::user()->id
        )->paginate(6);

        if($request->wantsJson()){
            return $received_invites;
        }

        return Inertia::render('PartnerInvites/ReceivedInvites', [
            'received_invites' => $received_invites,
        ]);
    }

    public function showSentInvites(Request $request){
        $sent_invites = User::select(
            'users.id',
            'users.name',
            'users.profile_photo_path',
            'users.bio',
            'users.role',
            'partnerships.created_at as sent_at',
            'partnerships.message as invite_message'
        )->join('partnerships', function ($join) {
            $join->on('users.id', '=', 'partnerships.user_from')->orOn('users.id', '=', 'partnerships.user_to');
        })->where(function ($query) {
            $query->where('partnerships.user_from', '=', Auth::user()->id);
        })->where(
            'status', '=', "1"
        )->where(
            'users.id', '!=', Auth::user()->id
        )->paginate(6);

        if($request->wantsJson()){
            return $sent_invites;
        }

        return Inertia::render('PartnerInvites/SentInvites', [
            'sent_invites' => $sent_invites,
        ]);
    }

    public function forumPage(){
        $forums = Forum::select(
            'id',
            'name',
            'created_at'
        )->paginate(8);

        return Inertia::render('Forum', [
            'forums' => $forums
        ]);
    }

    public function myProfile(){
        $userLogged = User::with([
            'ideas' => function ($query) {
                $query->orderBy('created_at', 'DESC');
            },
            'ideas.post',
            'ideas.post.join_requests'
        ],
        )->where(
            'id', '=', Auth::user()->id
        )->first();

        return Inertia::render('Profile/MyProfile', [
            'user' => $userLogged,
        ]);
    }

    public function myIdeas(){
        $myIdeas = Idea::with(
            'post', 'post.user', 'post.idea', 'post.join_requests'
        )->where(
            'user_id', '=', Auth::user()->id
        )->orderBy('created_at', 'DESC')->paginate(8);

        //Ideas that I'd like to work on (from other users)
        $joinRequests = JoinRequest::with(
            'post', 'post.user', 'post.idea', 'post.join_requests'
        )->where(
            'user_id', '=', Auth::user()->id
        )->paginate(6);

        return Inertia::render('Profile/MyIdeas', [
            'ideas' => $myIdeas,
            'joinRequests' => $joinRequests
        ]);
    }

    public function getUserPage($userName){

        $userNameExploded = explode("_", $userName);

        $userFound = User::with([
            'ideas' => function ($query) {
                $query->where('showable', '=', 0);
            },
            'ideas.post',
            'ideas.post.join_requests',
            'experiences', 
            'graduations', 
            'occupationAreas', 
        ])->select(
            'id',
            'name',
            'profile_photo_path',
            'bio',
            'role'
        )->where(
            'users.id', '=', end($userNameExploded)
        )->first();

        if($userFound->id == Auth::user()->id){
            return redirect()->route('my-profile');
        }

        return Inertia::render('Users/UserProfile', [
            'userFound' => $userFound,
        ]);
    }

    public function getSuggestionsPage(){
        return Inertia::render('Suggestion');
    }

    public function getFeedbackPage(){
        return Inertia::render('Feedback');
    }

    public function getFeedNotificationsPage(){
        $notifications = PostNotification::with(
            'userFrom',
            'post'
        )->where(
            'user_to', '=', Auth::user()->id
        )->orderBy(
            'created_at', 'DESC'    
        )->paginate(8);

        return Inertia::render('Notifications/FeedNotifications', [
            'notifications' => $notifications,
        ]);
    }
}
