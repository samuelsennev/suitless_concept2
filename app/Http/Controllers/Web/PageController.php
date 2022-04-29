<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Forum;
use App\Models\Idea;
use App\Models\Notification\IdeaNotification;
use App\Models\Notification\PartnershipNotification;
use App\Models\JoinRequest;
use App\Models\Message;
// use App\Models\Notification\ChatNotification;
use App\Models\Partnership;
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
                    $ideas = Idea::with(
                        'author',
                        'join_requests'
                    )->orderBy(
                        'created_at', 'DESC'
                    )->where(
                        'showable', 0
                    )->paginate(6);
    
                    $data = $ideas;
    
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
                        'last_seen'
                    )->where(
                        'id', '!=', Auth::user()->id
                    )->where(
                        'last_seen', '!=', null
                    )->orderBy(
                        'last_seen', 'DESC'
                    )->paginate(8);                    
                    
                    $data = $users;
    
                    break;
                }
                
                // Looking for both
                case 3: {
                    $ideas = Idea::with(
                        'author',
                        'join_requests'
                    )->where(
                        'showable', 0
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
                        'last_seen'
                    )->where(
                        'id', '!=', Auth::user()->id
                    )->where(
                        'last_seen', '!=', null
                    )->get();

                    $collection = $users->merge($ideas);
                    $allData = $collection->all();

                    usort($allData, function($a, $b) {
                        return strtotime($b['created_at']) - strtotime($a['last_seen']);
                    });

                    $data = collect($allData)->paginate(4);
                    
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

    public function allPages(){
        return Inertia::render('AllPagesList');
    }

    public function searchPage(Request $request){
        $lastSearch = DB::table(
            'generalized_searches'
        )->select(
            'id', 
            'content'
        )->where(
            'user_from', '=', Auth::user()->id
        )->orderByDesc(
            'created_at'
        )->first();

        // dd($lastSearch);

        return Inertia::render('SearchPage', [
            'last_search' => $lastSearch
        ]);
    }

    public function seeIdea(Idea $idea){
        if($idea){
            $idea->author;
            $idea->join_requests;
            
            $usersAssigned = [];

            foreach($idea->join_requests as $join_request){
                $user = User::where('id', $join_request->user_id)->first();

                array_push($usersAssigned, $user);
            }

            $url = url()->previous();
            $route = app('router')->getRoutes($url)->match(app('request')->create($url))->getName();
    
            return Inertia::render('SeePost', [
                'ideaFound' => $idea,
                'usersAssigned' => $usersAssigned,
                'previousRoute' => $route,
            ]);
        }
    }

    public function chatTalkersPage(Request $request){
        // from chatters table, get the users that are talking with me
        $chatters = User::select(
            'users.id',
            'users.name',
            'users.profile_photo_path'
        )->addSelect([
            'last_message' => Message::select(
                    'content'
                )->whereColumn(
                    'users.id', 'messages.user_from'
                )->orWhereColumn(
                    'users.id', 'messages.user_to'
                )->orderByDesc(
                    'created_at'
                )->limit(1),
            'last_message_sent_at' => Message::select(
                    'created_at'
                )->whereColumn(
                    'users.id', 'messages.user_from'
                )->orWhereColumn(
                    'users.id', 'messages.user_to'
                )->orderByDesc(
                    'created_at'
                )->limit(1),
            'last_message_sent_from' => Message::select(
                    'user_from'
                )->where(
                    'messages.user_from', Auth::user()->id
                )->orWhereColumn(
                    'users.id', 'messages.user_from'
                )->orderByDesc(
                    'created_at'
                )->limit(1),
        ])->join('chatters', function($join){
            $join->on('chatters.user_from', '=', 'users.id')->orOn('chatters.user_to', '=', 'users.id');
        })->where(
            function($query){
                $query->where([
                    'chatters.user_from' => Auth::user()->id
                ])->orWhere([
                    'chatters.user_to' => Auth::user()->id
                ]);
            }
        )->where(
            'users.id', '!=', Auth::user()->id
        )->orderByDesc(
            'last_message_sent_at'
        )->paginate(5);

        if($request->wantsJson()){
            return $chatters;
        }

        return Inertia::render('Chat/Talkers', [
            'chatters' => $chatters,
        ]);
    }

    public function chatTalkBoxPage($user_name){
        $userNameExploded = explode("_", $user_name);
        $user_to_id = end($userNameExploded);

        array_pop($userNameExploded);

        $userToName = implode(' ', $userNameExploded);

        $user = User::select(
            'id',
            'name',
            'profile_photo_path',
            'bio',
            'role'
        )->where(
            'users.id', '=', $user_to_id
        )->where(
            'name', '=', $userToName
        )->first();

        if(!$user){
            return redirect()->back()->with(['message' => 'Não encontramos esse usuário...']);
        }

        $user_from_id = Auth::user()->id;

        $messages = Message::where(
            function($query) use ($user_from_id, $user_to_id) {
                $query->where([
                    'user_from' => $user_from_id,
                    'user_to' => $user_to_id,
                ]);
            }
        )->orWhere(
            function($query) use ($user_from_id, $user_to_id) {
                $query->where([
                    'user_from' => $user_to_id,
                    'user_to' => $user_from_id,
                ]);
            }
        )->orderBy('created_at', 'ASC')->get();

        return Inertia::render('Chat/TalkBox', [
            'userFound' => $user,
            'messages' => $messages
        ]);
    }

    public function newChatRoom(){
        $users = User::select(
            'id',
            'name',
            'profile_photo_path',
            'role',
            'bio',
            'last_seen'
        )->where(
            'id', '!=', Auth::user()->id
        )->paginate(5);
        
        return Inertia::render('Chat/NewChatRoom', [
            'users' => $users
        ]);
    }

    public function sendInvitePage($userName){
        $userNameExploded = explode("_", $userName);

        if(end($userNameExploded) == Auth::user()->id){
            return redirect()->route('my-profile');
        } else {
            $userFound = User::select(
                'id',
                'name',
                'profile_photo_path',
                'bio',
                'role'
            )->where(
                'id', '=', end($userNameExploded)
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
                return redirect()->back();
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

    public function myProfile(Request $request){
        $userLogged = User::with([
            'ideas' => function ($query) {
                $query->orderBy('created_at', 'DESC');
            },
            'ideas',
            'ideas.join_requests'
        ],
        )->where(
            'id', '=', Auth::user()->id
        )->first();

        $userIdeas = Idea::with(
            'join_requests'
        )->where(
            'user_id', Auth::user()->id
        )->orderBy(
            'created_at', 'DESC'
        )->paginate(3);

        $userJoinRequests = JoinRequest::with(
            'idea', 'idea.author', 'idea.join_requests'
        )->where(
            'user_id', '=', Auth::user()->id
        )->paginate(3);

        return Inertia::render('Profile/MyProfile', [
            'user' => $userLogged,
            'userIdeas' => $userIdeas,
            'userJoinRequests' => $userJoinRequests
        ]);
    }

    public function myIdeas(Request $request){
        if(!$request->wantsJson()){

            $myPublicIdeas = Idea::with([
                'join_requests',
            ])->select(
                'id',
                'user_id',
                'title',
                'description',
                'created_at',
                'updated_at',
            )->where(
                'user_id', Auth::user()->id
            )->where(
                'showable', 0
            )->orderBy(
                'created_at', 'DESC'
            )->paginate(3);

            $myPrivateIdeas = Idea::where(
                'user_id', Auth::user()->id
            )->where(
                'showable', 1
            )->orderBy(
                'created_at', 'DESC'
            )->paginate(3);

            //Ideas that I'd like to work on (from other users)
            $joinRequests = JoinRequest::with(
                'idea', 'idea.author', 'idea.join_requests'
            )->where(
                'user_id', '=', Auth::user()->id
            )->paginate(3);

            return Inertia::render('Profile/MyIdeas', [
                'publicIdeas' => $myPublicIdeas,
                'privateIdeas' => $myPrivateIdeas,
                'joinRequests' => $joinRequests
            ]);
        }

        $records = null;

        switch ($request->input('loadMore')) {
            case 1: {
                // Load more public ideas
                $myPublicIdeas = Idea::with([
                    'join_requests',
                ])->select(
                    'id',
                    'title',
                    'description',
                    'created_at',
                    'updated_at',
                )->where(
                    'user_id', Auth::user()->id
                )->where(
                    'showable', 0
                )->orderBy(
                    'created_at', 'DESC'
                )->paginate(3);

                $data = $myPublicIdeas;

                break;
            }

            case 2: {
                // Load more private ideas
                $myPrivateIdeas = Idea::where(
                    'user_id', Auth::user()->id
                )->where(
                    'showable', 1
                )->orderBy(
                    'created_at', 'DESC'
                )->paginate(3);

                $data = $myPrivateIdeas;

                break;
            }

            case 3: {
                // Load more Join requests sent from "me"
                // Ideas I'd like to work on (from other users)
                $joinRequests = JoinRequest::with(
                    'idea', 'idea.author', 'idea.join_requests'
                )->where(
                    'user_id', '=', Auth::user()->id
                )->paginate(3);              
                
                $data = $joinRequests;

                break;
            }
        }

        $records = $data;

        return $records;
    }

    public function getUserPage(Request $request, $userName){
        $userNameExploded = explode("_", $userName);
        
        if(!$request->wantsJson()){
            $userFound = User::with([
                'ideas' => function ($query) {
                    $query->where('showable', '=', 0);
                },
                'ideas',
                'ideas.join_requests',
                'experiences', 
                'graduations', 
                'occupationAreas', 
            ])->select(
                'id',
                'name',
                'profile_photo_path',
                'bio',
                'role',
                'last_seen'
            )->where(
                'users.id', '=', end($userNameExploded)
            )->firstOrFail();

            if($userFound->id == Auth::user()->id){
                return redirect()->route('my-profile');
            }

            $userIdeas = Idea::with(
                'join_requests'
            )->where(
                'user_id', $userFound->id
            )->orderBy(
                'created_at', 'DESC'
            )->paginate(3);

            $userJoinRequests = JoinRequest::with(
                'idea', 'idea.author', 'idea.join_requests'
            )->where(
                'user_id', '=', $userFound->id
            )->paginate(3);

            return Inertia::render('Users/UserProfile', [
                'userFound' => $userFound,
                'userIdeas' => $userIdeas,
                'userJoinRequests' => $userJoinRequests
            ]);
        }

        $records = null;

        switch ($request->input('loadMore')) {
            case 1: {
                // Load more user ideas
                $userIdeas = Idea::with(
                    'join_requests'
                )->where(
                    'user_id', end($userNameExploded)
                )->orderBy(
                    'created_at', 'DESC'
                )->paginate(3);

                $data = $userIdeas;

                break;
            }

            case 2: {
                // Load more user joinRequest's ideas
                $userJoinRequests = JoinRequest::with(
                    'idea', 'idea.author', 'idea.join_requests'
                )->where(
                    'user_id', '=', end($userNameExploded)
                )->paginate(3);

                $data = $userJoinRequests;

                break;
            }
        }

        $records = $data;

        return $records;
    }

    public function getSuggestionsPage(){
        return Inertia::render('Suggestion');
    }

    public function getFeedbackPage(){
        return Inertia::render('Feedback');
    }

    public function getFeedNotificationsPage(){
        $notifications = IdeaNotification::with(
            'userFrom',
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
