<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Idea;
use App\Models\JoinRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class IdeaController extends Controller
{
    public function getIdeas(Request $request, $type){
        $response_data = null;

        switch ($type) {
            case 'all-ideas': {
                $ideas = Idea::with(
                    'author', 'join_requests'
                )->where(
                    'showable', 0
                )->latest()->paginate(6);
                
                $response_data = $ideas;

                break;
            }

            case 'my-public-ideas': {
                $ideas = Idea::with(
                    'author', 'join_requests'
                )->where(
                    'showable', 0
                )->where(
                    'user_id', Auth::user()->id
                )->latest()->paginate(6);

                $response_data = $ideas;

                break;
            }

            case 'my-private-ideas': {
                $ideas = Idea::with(
                    'author', 'join_requests'
                )->where(
                    'showable', 1
                )->where(
                    'user_id', Auth::user()->id
                )->latest()->paginate(6);
                
                $response_data = $ideas;

                break;
            }

            case 'ideas-im-interested-in': {
                $ideas = JoinRequest::with(
                    'idea', 'idea.author', 'idea.join_requests'
                )->where(
                    'user_id', '=', Auth::user()->id
                )->paginate(6);
                
                $response_data = $ideas;

                break;
            }

            return $response_data;
        }

        return response()->json($response_data, Response::HTTP_OK);
    }

    public function store(Request $request){
        $errors = Validator::make($request->all(), [
            'title' => 'required|string|min:1|max:40',
            'description' => 'required|string|min:1|max:200',
            'problem' => 'nullable|string|max:200',
            'solution' => 'nullable|string|max:200',
            'market' => 'nullable|string|max:200',
            'monetizing' => 'nullable|string|max:200',
            'dream_team' => 'nullable|string|max:200',
            'showable' => 'required|integer|min:0|max:1',
        ])->errors();
        
        if(!count($errors) > 0){
            $idea = new Idea();
            $idea->user_id = Auth::user()->id;
            $idea->title = $request->title;
            $idea->description = $request->description;
            $idea->problem = $request->problem;
            $idea->solution = $request->solution;
            $idea->market = $request->market;
            $idea->monetizing = $request->monetizing;
            $idea->dream_team = $request->dream_team;
            $idea->showable = $request->showable;
            $idea->save();

            $idea->author;
            $idea->join_requests;

            return response()->json([
                'idea' => $idea
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'errors' => $errors
            ], Response::HTTP_OK);
        }
    }

    public function update(Request $request, Idea $idea){
        $response = [];

        switch ($request->from) {
            case 'addMissingInfo': {
                Validator::make($request->all(), [
                    'problem' => 'nullable|string|max:200',
                    'solution' => 'nullable|string|max:200',
                    'market' => 'nullable|string|max:200',
                    'monetizing' => 'nullable|string|max:200',
                    'dream_team' => 'nullable|string|max:200',
                ])->validated();
    
                if($idea){
                    $dream_team = Arr::where($request->dream_team, function ($value) {
                        if($value['selected'] == true){
                            return $value['name'];
                        }
                    });
    
                    $skills = [];
                    foreach($dream_team as $skill){
                        array_push($skills, $skill['name']);
                    }
    
                    $skills = implode(', ', $skills);
    
                    $idea->problem = $request->problem;
                    $idea->solution = $request->solution;
                    $idea->market = $request->market;
                    $idea->monetizing = $request->monetizing;
                    $idea->dream_team = $skills;
                    $idea->save();
    
                    $response = ['success' => 'Informações atualizadas!'];
                    break;
                }

                $response = ['errors' => 'Essa ideia não existe...'];
                break;
            }

            case 'updateMissingInfo': {
                Validator::make($request->all(), [
                    'field_name' => 'required|string',
                    'field_value' => 'required|string|max:200',
                ])->validate();

                if($idea){
                    // field_name = 'new_[idea_attribute]' -> example (idea's problem attribute): field_name = 'new_problem' 
                    $attribute = explode('new_', $request->field_name)[1];

                    $value = $request->field_value;

                    if($idea->$attribute){
                        $idea->$attribute = $value;
                        $idea->save();

                        $response = [
                            'success' => 'Salvei ;)', 
                            'data' => ['field' => $attribute, 'new_value' => $value]
                        ];
                    } else {
                        $response = ['error' => 'Não consegui achar o registro :('];
                    }

                    break;
                }

                $response = ['error' => 'Essa ideia não existe...'];
                break;
            }

            case null: {
                Validator::make($request->all(), [
                    'title' => 'required|string|min:1|max:40',
                    'description' => 'required|string|min:1|max:200',
                    'isPrivate' => 'nullable|required|boolean',
                ])->validated();
        
                if($idea){
                    $idea->title = $request->title;
                    $idea->description = $request->description;
                    $idea->showable = $request->isPrivate;
                    $idea->save();

                    $idea->author;
                    $idea->join_requests;
        
                    $response = ['message' => 'Ideia atualizada!', 'idea' => $idea];
                    break;
                }
        
                $response = ['errors' => 'Essa ideia não existe...'];
                break;
            }
        }

        return response()->json($response, Response::HTTP_OK);
    }

    public function destroy(Idea $idea){
        if($idea){
            $idea->delete();

            return response()->json([
                'message' => 'Ideia excluída...'
            ]);
        }
    }
}
