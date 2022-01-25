<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Partnership;
use App\Models\User;
use App\Models\UserExperience;
use App\Models\UserGraduation;
use App\Models\UserOccupationArea;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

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

    public function home(){
        return Inertia::render('Home');
    }

    public function chat(){
        return Inertia::render('Chat');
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

    public function myProfile(){
        $userLogged = Auth::user();

        return Inertia::render('Profile/MyProfile', [
            'user' => $userLogged,
        ]);
    }

    public function getUserPage($userId){
        if($userId == Auth::user()->id){
            return redirect()->route('my-profile');
        } else {
            $userFound = User::select(
                'id',
                'name',
                'profile_photo_path',
                'bio'
            )->where(
                'users.id', '=', $userId
            )->first();
    
            if($userFound){
                $userFoundOccupationAreas = UserOccupationArea::select(
                    'area',
                )->where(
                    'user_id', '=', $userId
                )->get();
    
                $userFoundExperiences = UserExperience::select(
                    'locale',
                    'experience',
                    'experience_date',
                )->where(
                    'user_id', '=', $userId
                )->get();
    
                $userFoundGraduations = UserGraduation::select(
                    'locale',
                    'course',
                    'graduation_date',
                )->where(
                    'user_id', '=', $userId
                )->get();
    
                return Inertia::render('Users/UserProfile', [
                    'userFound' => $userFound,
                    'userFoundOccupationAreas' => $userFoundOccupationAreas,
                    'userFoundExperiences' => $userFoundExperiences,
                    'userFoundGraduations' => $userFoundGraduations,
                ]);
            } else {
                return 'esse usuário não existe...';
            }
        }
    }

    public function getSuggestionsPage(){
        return Inertia::render('Suggestion');
    }

    public function getFeedbackPage(){
        return Inertia::render('Feedback');
    }
}
