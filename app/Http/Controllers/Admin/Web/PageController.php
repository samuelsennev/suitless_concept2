<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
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

        $user_personalized_searches = User::select(
            'users.id as user_id',
            'users.name as user_name',
            'users.profile_photo_path as user_profile_photo_path',
            'users.phone',
            'personalized_searches.occupation_area',
            'personalized_searches.experience',
            'personalized_searches.graduation',
            'personalized_searches.created_at'
        )->join(
            'personalized_searches', 'personalized_searches.user_from', '=', 'users.id'
        )->where(
            'users.isAllowedToLogin', '=', '1'
        )->where(
            'users.isAdmin', '=', '0'
        )->orderBy(
            'personalized_searches.created_at', 'DESC'
        )->limit(
            7
        )->get();

        $personalized_searches_counter = DB::table(
            'personalized_searches'
        )->join(
            'users', 'users.id', '=', 'personalized_searches.user_from'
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
            'user_personalized_searches' => $user_personalized_searches,
            'personalized_searches_counter' => $personalized_searches_counter,
            'feedbacks' => $feedbacks,
            'suggestions' => $suggestions,
        ]);
    }

    public function getUsersWithAccessPage(){
        $users = User::select(
            'id', 
            'name', 
            'profile_photo_path',
            (DB::raw('count(users.id) as counter'))
        )->where(
            'isAllowedToLogin', '=', 1
        )->where(
            'isAdmin', '=', 0
        )->orderBy(
            'email_verified_at', 'DESC'
        )->groupBy(
            'users.id', 'users.name', 'users.profile_photo_path'
        )->limit(
            7
        )->get();

        return Inertia::render('Admin/UsersWithAccess', [
            'users' => $users,
        ]);
    }

    public function getUsersWithouAccessPage(){
        $users = User::select(
            'id', 
            'name', 
            'profile_photo_path',
            (DB::raw('count(users.id) as counter'))
        )->where(
            'isAllowedToLogin', '=', '0'
        )->where(
            'isAdmin', '=', '0'
        )->orderBy(
            'created_at', 'DESC'
        )->groupBy(
            'users.id', 'users.name', 'users.profile_photo_path'
        )->limit(
            7
        )->get();
        
        dd($users);
        return Inertia::render('Admin/UsersWithoutAccess');
    }

    public function getUserGeneralizedSearchesPage(){
        $searches = User::select(
            'users.id as user_id',
            'users.name as user_name',
            'users.profile_photo_path',
            'users.phone',
            'generalized_searches.content',
            'generalized_searches.created_at',
            (DB::raw('count(generalized_searches.id) as counter'))
        )->join(
            'generalized_searches', 'generalized_searches.user_from', '=', 'users.id'
        )->where(
            'users.isAllowedToLogin', '=', '1'
        )->where(
            'users.isAdmin', '=', '0'
        )->orderBy(
            'generalized_searches.created_at', 'DESC'
        )->groupBy(
            'users.id',
            'users.name',
            'users.profile_photo_path',
            'users.phone',
            'generalized_searches.content',
            'generalized_searches.created_at',
        )->limit(
            7
        )->get();

        dd($searches);
        return Inertia::render('Admin/UserGeneralizedSearches');
    }

    public function getUserPersonalizedSearchesPage(){
        $searches = User::select(
            'users.id as user_id',
            'users.name as user_name',
            'users.profile_photo_path as user_profile_photo_path',
            'users.phone',
            'personalized_searches.occupation_area',
            'personalized_searches.experience',
            'personalized_searches.graduation',
            'personalized_searches.created_at',
            (DB::raw('count(personalized_searches.id) as counter'))
        )->join(
            'personalized_searches', 'personalized_searches.user_from', '=', 'users.id'
        )->where(
            'users.isAllowedToLogin', '=', '1'
        )->where(
            'users.isAdmin', '=', '0'
        )->orderBy(
            'personalized_searches.created_at', 'DESC'
        )->groupBy(
            'users.id',
            'users.name',
            'users.profile_photo_path',
            'users.phone',
            'personalized_searches.occupation_area',
            'personalized_searches.experience',
            'personalized_searches.graduation',
            'personalized_searches.created_at',
        )->limit(
            7
        )->get();

        dd($searches);

        return Inertia::render('Admin/UserPersonalizedSearches');
    }

    public function getFeedbacksPage(){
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
            'feedback.created_at',
            (DB::raw('count(feedback.id) counter'))
        )->join(
            'feedback', 'feedback.user_from', '=', 'users.id'
        )->where(
            'users.isAllowedToLogin', '=', '1'
        )->where(
            'users.isAdmin', '=', '0'
        )->orderBy(
            'feedback.created_at', 'DESC'
        )->groupBy(
            'users.id',
            'users.name',
            'users.profile_photo_path',
            'users.phone',
            'feedback.experience',
            'feedback.about_finder',
            'feedback.about_partners',
            'feedback.finder_result',
            'feedback.about_chat',
            'feedback.recommendation',
            'feedback.created_at',
        )->limit(
            4
        )->get();

        dd($feedbacks);

        return Inertia::render('Admin/Feedbacks');
    }

    public function getSuggestionsPage(){
        $suggestions = User::select(
            'users.id as user_id',
            'users.name as user_name',
            'users.profile_photo_path as user_profile_photo_path',
            'users.phone as user_phone',
            'suggestions.content',
            'suggestions.created_at',
            (DB::raw('count(suggestions.id) as counter '))
        )->join(
            'suggestions', 'suggestions.user_from', '=', 'users.id'
        )->where(
            'users.isAllowedToLogin', '=', '1'
        )->where(
            'users.isAdmin', '=', '0'
        )->orderBy(
            'suggestions.created_at', 'DESC'
        )->groupBy(
            'users.id',
            'users.name',
            'users.profile_photo_path',
            'users.phone',
            'suggestions.content',
            'suggestions.created_at',
        )->limit(
            4
        )->get();

        dd($suggestions);

        return Inertia::render('Admin/Suggestions');
    }
}
