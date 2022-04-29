<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Idea;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class SearchController extends Controller
{
    public function search(Request $request){
        if(!$request->has('loadMoreUsers') && !$request->has('loadMoreIdeas')){
            $errors = Validator::make($request->all(), [
                'busca' => ['required', 'string', 'max:40'],
            ])->errors();

            $timestamps = date('Y-m-d H:i:s');

            DB::table('generalized_searches')->insert([
                'user_from' => Auth::id(), 
                'content' => $request->input('busca'),
                'created_at' => $timestamps,
                'updated_at' => $timestamps
            ]);

            if(json_decode($errors) != []){
                return response()->json([
                    'errors' => $errors
                ], Response::HTTP_OK);
            }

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
                'last_seen'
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
            )->paginate(3);

            $ideas = Idea::with(
                'author',
                'join_requests'
            )->where(
                function($query) use ($request) {
                    $query->where(
                        'title', 'LIKE', "%{$request->busca}%"
                    )->orWhere(
                        'description', 'LIKE', "%{$request->busca}%"
                    );
                }
            )->paginate(3);
            
            return response()->json([
                'results' => [
                    'users' => $users,
                    'ideas' => $ideas
                ]
            ]);
        }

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
            'last_seen'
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
        )->paginate(3);

        $ideas = Idea::with(
            'author',
            'join_requests'
        )->where(
            function($query) use ($request) {
                $query->where(
                    'title', 'LIKE', "%{$request->busca}%"
                )->orWhere(
                    'description', 'LIKE', "%{$request->busca}%"
                );
            }
        )->paginate(3);
        
        if($request->has('loadMoreUsers')){
            return $users;
        }

        return $ideas;
    }
}
