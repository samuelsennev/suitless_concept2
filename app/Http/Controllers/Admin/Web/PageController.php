<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\FriendLink;
use App\Models\Idea;
use App\Models\Partnership;
use App\Models\Post;
use App\Models\Suggestion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PageController extends Controller
{
    public function getIndexPage(){
        $usersAllowedToLogin = User::select(
            'id', 
            'name', 
            'profile_photo_path'
        )->where(
            'isAllowedToLogin', '=', 1
        )->where(
            'isAdmin', '=', 0
        )->orderBy(
            'email_verified_at', 'DESC'
        )->limit(
            7
        )->get();

        $usersAllowedCounter = User::all()->where('isAllowedToLogin', '=', '1')->groupBy('id')->count();

        $usersOnRegisterQueue = User::select(
            'id', 
            'name', 
            'profile_photo_path'
        )->where(
            'isAllowedToLogin', '=', '0'
        )->where(
            'isAdmin', '=', '0'
        )->orderBy(
            'created_at', 'DESC'
        )->limit(
            7
        )->get();

        $usersOnQueueCounter = User::all()->where('isAllowedToLogin', '=', '0')->groupBy('id')->count();

        $user_generalized_searches = User::select(
            'users.id as user_id',
            'users.name as user_name',
            'users.profile_photo_path',
            'users.phone',
            'generalized_searches.content',
            'generalized_searches.created_at'
        )->join(
            'generalized_searches', 'generalized_searches.user_from', '=', 'users.id'
        )->where(
            'users.isAllowedToLogin', '=', '1'
        )->where(
            'users.isAdmin', '=', '0'
        )->orderBy(
            'generalized_searches.created_at', 'DESC'
        )->limit(
            7
        )->get();

        $generalized_searches_counter = DB::table(
            'generalized_searches'
        )->join(
            'users', 'users.id', '=', 'generalized_searches.user_from'
        )->where(
            'users.isAdmin', '=', '0'
        )->count();

        $feedbacks = User::select(
            'users.id as user_id',
            'users.name as user_name',
            'users.profile_photo_path as user_profile_photo_path',
            'users.phone as user_phone',
            'feedback.experience',
            'feedback.about_finder',
            'feedback.about_partners',
            'feedback.finder_result',
            'feedback.about_chat',
            'feedback.recommendation',
            'feedback.created_at'
        )->join(
            'feedback', 'feedback.user_from', '=', 'users.id'
        )->where(
            'users.isAllowedToLogin', '=', '1'
        )->where(
            'users.isAdmin', '=', '0'
        )->orderBy(
            'feedback.created_at', 'DESC'
        )->limit(
            4
        )->get();

        $suggestions = User::select(
            'users.id as user_id',
            'users.name as user_name',
            'users.profile_photo_path as user_profile_photo_path',
            'users.phone as user_phone',
            'suggestions.content',
            'suggestions.created_at'
        )->join(
            'suggestions', 'suggestions.user_from', '=', 'users.id'
        )->where(
            'users.isAllowedToLogin', '=', '1'
        )->where(
            'users.isAdmin', '=', '0'
        )->orderBy(
            'suggestions.created_at', 'DESC'
        )->limit(
            4
        )->get();

        return Inertia::render('Admin/Index', [
            'usersAllowedToLogin' => $usersAllowedToLogin,
            'usersAllowedCounter' => $usersAllowedCounter,
            'usersOnRegisterQueue' => $usersOnRegisterQueue,
            'usersOnQueueCounter' => $usersOnQueueCounter,
            'user_generalized_searches' => $user_generalized_searches,
            'generalized_searches_counter' => $generalized_searches_counter,
            'feedbacks' => $feedbacks,
            'suggestions' => $suggestions,
        ]);
    }

    public function getUsersWithAccessPage(Request $request){
        $userCounter = User::all()->where('isAllowedToLogin', '=', '1')->where('isAdmin', '=', '0')->count();

        $users = User::with(
            'friendsLinks'
        )->select(
            'id', 
            'name',
            'bio',
            'role',
            'intention',
            'email',
            'phone',
            'birthday',
            'profile_photo_path',
        )->where(
            'isAllowedToLogin', '=', '1'
        )->where(
            'isAdmin', '=', '0'
        )->paginate(5);

        if($request->wantsJson()){
            return $users;
        }

        return Inertia::render('Admin/UsersWithAccess', [
            'users' => $users,
            'userCounter' => $userCounter,
        ]);
    }

    public function getUsersWithouAccessPage(Request $request){
        $userCounter = User::all()->where('isAllowedToLogin', '=', '0')->where('isAdmin', '=', '0')->count();

        $users = User::with(
            'friendsLinks'
        )->select(
            'id', 
            'name',
            'bio',
            'role',
            'email',
            'phone',
            'birthday',
            'profile_photo_path',
        )->where(
            'isAllowedToLogin', '=', '0'
        )->where(
            'isAdmin', '=', '0'
        )->paginate(5);

        if($request->wantsJson()){
            return $users;
        }

        return Inertia::render('Admin/UsersWithoutAccess', [
            'users' => $users,
            'userCounter' => $userCounter
        ]);
    }

    public function getUserGeneralizedSearchesPage(Request $request){

        $searchCounter = DB::table(
            'generalized_searches'
        )->join(
            'users', 'users.id', '=', 'generalized_searches.user_from'
        )->where(
            'users.isAdmin', '=', '0'
        )->count();

        $users = User::select(
            'users.id',
            'users.name',
            'users.bio',
            'users.role',
            'users.intention',
            'users.profile_photo_path',
            'generalized_searches.content as search',
            'generalized_searches.created_at as search_date'
        )->join(
            'generalized_searches', 'generalized_searches.user_from', '=', 'users.id'
        )->where(
            'users.isAllowedToLogin', '=', '1'
        )->where(
            'users.isAdmin', '=', '0'
        )->orderBy(
            'generalized_searches.created_at', 'DESC'
        )->paginate(5);

        if($request->wantsJson()){
            return $users;
        }

        return Inertia::render('Admin/UserGeneralizedSearches', [
            'users' => $users,
            'searchCounter' => $searchCounter
        ]);
    }

    public function getFeedbacksPage(Request $request){
        $feedbackCounter = Feedback::join(
            'users', 'feedback.user_from', '=', 'users.id'
        )->where(
            'users.isAdmin', '!=', '1'
        )->count();

        $users = User::select(
            'users.id',
            'users.name',
            'users.bio',
            'users.role',
            'users.profile_photo_path',
            'feedback.experience as feedback_experience',
            'feedback.about_finder as feedback_about_finder',
            'feedback.about_partners as feedback_about_partners',
            'feedback.finder_result as feedback_finder_result',
            'feedback.about_chat as feedback_about_chat',
            'feedback.recommendation as feedback_recomendation',
            'feedback.created_at as feedback_date'
        )->join(
            'feedback', 'feedback.user_from', '=', 'users.id'
        )->where(
            'users.isAllowedToLogin', '=', '1'
        )->where(
            'users.isAdmin', '=', '0'
        )->orderBy(
            'feedback.created_at', 'DESC'
        )->paginate(5);

        if($request->wantsJson()){
            return $users;
        }

        return Inertia::render('Admin/Feedbacks', [
            'users' => $users,
            'feedbackCounter' => $feedbackCounter,
        ]);
    }

    public function getSuggestionsPage(Request $request){
        $suggestionCounter = Suggestion::join(
            'users', 'suggestions.user_from', '=', 'users.id'
        )->where(
            'users.isAdmin', '!=', '1'
        )->count();

        $users = User::select(
            'users.id as id',
            'users.name as name',
            
            'users.profile_photo_path',
            'suggestions.content as suggestion',
            'suggestions.created_at as suggestion_date'
        )->join(
            'suggestions', 'suggestions.user_from', '=', 'users.id'
        )->where(
            'users.isAllowedToLogin', '=', '1'
        )->where(
            'users.isAdmin', '=', '0'
        )->orderBy(
            'suggestions.created_at', 'DESC'
        )->paginate(5);

        if($request->wantsJson()){
            return $users;
        }

        return Inertia::render('Admin/Suggestions', [
            'users' => $users,
            'suggestionCounter' => $suggestionCounter
        ]);
    }

    public function getDashboardPage(){
        
        // Users
        $totalUsers = User::all()->count();
        $usersWithAccess = User::where('isAllowedToLogin', 1)->count();
        $usersWithoutAccess = User::where('isAllowedToLogin', 0)->count();
        $usersLookingForIdeas = User::where('intention', 1)->count();
        $usersLookingForPeople = User::where('intention', 2)->count();
        $usersLookingForBoth = User::where('intention', 3)->count();
        $usersWithIdeas = User::has('ideas')->count();

        // Ideas and Posts
        $totalIdeas = Idea::all()->count();
        $publicIdeas = Idea::where('showable', 0)->count();
        $privateIdeas = Idea::where('showable', 1)->count();

        $totalPosts = Post::all()->count();

        $ideasWithInterestedUsers = Idea::has('post.join_requests')->where('showable', 0)->count();
        $postsWithInterestedUsers = Post::has('join_requests')->count();

        // Média enter usuários interessados pela quantidade de ideias públicas criadas
        if($totalIdeas > 0 && $totalPosts > 0){
            $ideasAverage = $ideasWithInterestedUsers / $totalIdeas;
            $postsAverage = $postsWithInterestedUsers / $totalPosts;
        } else {
            $ideasAverage = 0;
            $postsAverage = 0;
        }

        // Parnterships
        $totalPartnerships = Partnership::where('status', '0')->count();
        $usersWithIdeas = User::select('id')->whereHas('ideas')->get();

        $usersWithIdeasId = [];

        foreach($usersWithIdeas as $user){
            array_push($usersWithIdeasId, $user->id);
        }

        $partnershipsBetweenUsersWithIdeas = Partnership::select(
            'user_from', 'user_to'
        )->whereIn(
            'user_from', $usersWithIdeasId
        )->whereIn(
            'user_to', $usersWithIdeasId
        )->count();

        $partnershipsBetweenUsersWithoutIdeas = Partnership::whereNotIn(
            'user_from', $usersWithIdeasId
        )->whereNotIn(
            'user_to', $usersWithIdeasId
        )->count();

        $data = [
            'users' => [
                'total' => $totalUsers,
                'withAccess' => $usersWithAccess,
                'withoutAccess' => $usersWithoutAccess,
                'lookingForIdeas' => $usersLookingForIdeas,
                'lookingForPeople' => $usersLookingForPeople,
                'lookingForBoth' => $usersLookingForBoth,
                'withoutIntention' => $totalUsers - (($usersLookingForIdeas + $usersLookingForPeople) + $usersLookingForBoth),
                'withIdeas' => count($usersWithIdeasId),
            ],
            'ideas' => [
                'total' => $totalIdeas,
                'public' => $publicIdeas,
                'private' => $privateIdeas,
                'ideasWithInterestedUsers' => $ideasWithInterestedUsers,
                'ideasAverage' => $ideasAverage,

                'totalPosts' => $totalPosts,
                'postsWithInterestedUsers' => $postsWithInterestedUsers,
                'postsAverage' => $postsAverage
            ],
            'partnerships' => [
                'total' => $totalPartnerships,
                'betweenUsersWithoutIdeas' => $partnershipsBetweenUsersWithoutIdeas,
                'betweenUsersWithIdeas' => $partnershipsBetweenUsersWithIdeas,
                'betweenUsersWithAndWithoutIdeas' => $totalPartnerships - ($partnershipsBetweenUsersWithIdeas + $partnershipsBetweenUsersWithoutIdeas),
            ],
            'mostVisitedPage' => [
                //pensar em algo
            ]
        ];
        return Inertia::render('Admin/Dashboard', [
            'data' => $data
        ]);
    }
}
