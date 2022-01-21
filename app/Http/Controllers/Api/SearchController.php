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
    public function getGenericResults(Request $request){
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

            $byName = User::select('id', 'name', 'bio', 'profile_photo_path')->where('name', 'LIKE', "%{$request->input('busca')}%")->get();
            $byExperience = UserExperience::select('user_id')->where('locale', 'LIKE', "%{$request->input('busca')}%")->orWhere('experience', 'LIKE', "%{$request->input('busca')}%")->get();
            $byGraduation = UserGraduation::select('user_id')->where('locale', 'LIKE', "%{$request->input('busca')}%")->orWhere('course', 'LIKE', "%{$request->input('busca')}%")->get();
            $byOccupationArea = UserOccupationArea::select('user_id')->where('area', 'LIKE', "%{$request->input('busca')}%")->get();

            $usersFound = array();
            if(count($byName) > 0){
                foreach($byName as $user){
                    array_push($usersFound, $user->id);
                }
            }

            if(count($byExperience) > 0){
                foreach($byExperience as $grad){
                    if(!in_array($grad->user_id, $usersFound)){
                        array_push($usersFound, $grad->user_id);
                    }
                }
            }

            if(count($byGraduation) > 0){
                foreach($byGraduation as $grad){
                    if(!in_array($grad->user_id, $usersFound)){
                        array_push($usersFound, $grad->user_id);
                    }
                }
            }

            if(count($byOccupationArea) > 0){
                foreach($byOccupationArea as $grad){
                    if(!in_array($grad->user_id, $usersFound)){
                        array_push($usersFound, $grad->user_id);
                    }
                }
            }

            $results = User::select('id', 'name', 'bio', 'profile_photo_path')->whereIn('id', $usersFound)->get();
            
            if(count($results) > 0){
                return response()->json([
                    'message' => "Encontrei essas pessoas com a pesquisa: {$request->input('busca')}",
                    'results' => $results
                ]);
            } else {
                return response()->json([
                    'message' => "Não encontrei ninguém com a pesquisa: {$request->input('busca')}"
                ]);
            }
        }
    }

    public function getCustomResults(Request $request){
        $errors = Validator::make($request->all(), [
            'atuação' => ['required', 'string', 'max:40'],
            'experiência' => ['required', 'string', 'max:40'],
            'certificado' => ['required', 'string', 'max:40']
        ])->errors();

        if(json_decode($errors) != []){
            return response()->json([
                'errors' => $errors
            ], Response::HTTP_OK);
        } else {

            $timestamps = date('Y-m-d H:i:s');

            DB::table('personalized_searches')->insert([
                'user_from' => Auth::id(),
                'occupation_area' => strip_tags($request->input('atuação')),
                'experience' => strip_tags($request->input('experiência')),
                'graduation' => strip_tags($request->input('certificado')),
                'created_at' => $timestamps,
                'updated_at' => $timestamps
            ]);

            $results = User::select(
                'users.id',
                'users.name',
                'users.bio',
                'users.profile_photo_path',
                'user_experiences.experience',
                'user_graduations.course',
                'user_occupation_areas.area'
            )->leftJoin(
                'user_experiences', 'users.id', '=', 'user_experiences.user_id'
            )->leftJoin(
                'user_graduations', 'users.id', '=', 'user_graduations.user_id'
            )->leftJoin(
                'user_occupation_areas', 'users.id', '=', 'user_occupation_areas.user_id'
            )->where(
                'users.name', 'LIKE', "%{$request->input('busca')}%"
            )->where(
                'user_experiences.experience', 'LIKE', "%{$request->input('experiência')}%"
            )->where(
                'user_graduations.course', 'LIKE', "%{$request->input('certificado')}%"
            )->where(
                'user_occupation_areas.area', 'LIKE', "%{$request->input('atuação')}%"
            )->where(
                'users.id', '!=', Auth::user()->id
            )->limit(
                10
            )->get();
            
            if(count($results) > 0){
                return response()->json([
                    'message' => "Encontrei essas pessoas:",
                    'results' => $results
                ]);
            } else {
                $similarResults = User::select(
                    'users.id',
                    'users.name',
                    'users.bio',
                    'users.profile_photo_path',
                    'user_experiences.experience',
                    'user_graduations.course',
                    'user_occupation_areas.area'
                )->join(
                    'user_experiences', 'users.id', '=', 'user_experiences.user_id'
                )->join(
                    'user_graduations', 'users.id', '=', 'user_graduations.user_id'
                )->join(
                    'user_occupation_areas', 'users.id', '=', 'user_occupation_areas.user_id'
                )->where(
                    'users.name', 'LIKE', "%{$request->input('busca')}%"
                )->orWhere(
                    'user_experiences.experience', 'LIKE', "%{$request->input('experiência')}%"
                )->orWhere(
                    'user_graduations.course', 'LIKE', "%{$request->input('certificado')}%"
                )->orWhere(
                    'user_occupation_areas.area', 'LIKE', "%{$request->input('atuação')}%"
                )->limit(
                    10
                )->get();

                if(count($similarResults) > 0){
                    return response()->json([
                        'message' => "Olha, não consegui encontrar exatamente o que você procurava, mas encontrei algumas pessoas que possivelmente serão muito bem-vindas, dê uma olhada:",
                        'results' => $similarResults
                    ]);
                } else {
                    return response()->json([
                        'message' => "Não encontrei consegui encontrar ninguém :(... tenta mudar algumas das palavras usadas para pesquisar."
                    ]);
                }
            }
        }
    }
}
