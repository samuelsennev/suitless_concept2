<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserExperience;
use App\Models\UserGraduation;
use App\Models\UserOccupationArea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class SearchController extends Controller
{
    public function search(Request $request){
        $errors = Validator::make($request->all(), [
            'busca' => ['required', 'string', 'max:40'],
        ])->errors();

        if(json_decode($errors) != []){
            return response()->json([
                'errors' => $errors
            ], Response::HTTP_OK);
        } else {
            $timestamps = date('Y-m-d H:i:s');

            DB::table('generalized_searches')->insert([
                'user_from' => Auth::id(), 
                'content' => $request->input('busca'),
                'created_at' => $timestamps,
                'updated_at' => $timestamps
            ]);

            $users = User::with([
                'experiences',
                'graduations',
                'occupationAreas'
            ])->select(
                'id',
                'name',
                'bio',
                'role',
                'intention',
                'profile_photo_path',
            )->where(
                'id', '!=', Auth::user()->id
            )->where(
                function($query) use ($request) {
                    $query->where(
                        'name', 'LIKE', "%{$request->busca}%"
                    )->orWhere(
                        'role', 'LIKE', "%{$request->busca}%"
                    );
                }
            )->paginate(6);

            // $experiences = User::select(
            //     'users.id',
            //     'users.name',
            //     'users.bio',
            //     'users.profile_photo_path',
            //     'user_experiences.locale',
            //     'user_experiences.experience',
            //     'user_experiences.experience_date',
            // )->join(
            //     'user_experiences', 'user_experiences.user_id', '=', 'users.id'
            // )->where(
            //     'user_experiences.experience', 'LIKE', "%{$request->input('busca')}%"
            // )->where(
            //     'users.id', '!=', Auth::user()->id
            // )->paginate(8);

            // $occupation_areas = User::select(
            //     'users.id',
            //     'users.name',
            //     'users.bio',
            //     'users.profile_photo_path',
            //     'user_occupation_areas.area',
            // )->join(
            //     'user_occupation_areas', 'user_occupation_areas.user_id', '=', 'users.id'
            // )->where(
            //     'user_occupation_areas.area', 'LIKE', "%{$request->input('busca')}%"
            // )->where(
            //     'users.id', '!=', Auth::user()->id
            // )->paginate(8);
            
            return response()->json([
                'results' => [
                    'users' => $users,
                    // 'experiences' => $experiences,
                    // 'occupation_areas' => $occupation_areas,
                ]
            ]);
        }
    }
}
