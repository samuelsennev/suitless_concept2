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

            $results = User::select(
                'users.id',
                'users.name',
                'users.bio',
                'users.profile_photo_path',
                'user_experiences.locale',
                'user_experiences.experience',
                'user_graduations.locale',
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
            )->orWhere(
                'user_experiences.locale', 'LIKE', "%{$request->input('busca')}%"
            )->orWhere(
                'user_experiences.experience', 'LIKE', "%{$request->input('busca')}%"
            )->orWhere(
                'user_graduations.locale', 'LIKE', "%{$request->input('busca')}%"
            )->orWhere(
                'user_graduations.course', 'LIKE', "%{$request->input('busca')}%"
            )->orWhere(
                'user_occupation_areas.area', 'LIKE', "%{$request->input('busca')}%"
            )->limit(
                10
            )->get();
            
            if(count($results) > 0){
                return response()->json([
                    'message' => "Encontrei essas pessoas com a palavra: {$request->input('busca')}",
                    'results' => $results
                ]);
            } else {
                return response()->json([
                    'message' => "Não encontrei ninguém com a palavra: {$request->input('busca')}"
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
