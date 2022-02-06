<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class IdeaController extends Controller
{
    public function store(Request $request){
        $errors = Validator::make($request->all(), [
            'title' => ['required', 'string', 'min:1', 'max:100'],
            'content' => ['required', 'string', 'min:1', 'max:200'],
            'showable' => ['required', 'string', 'min:0', 'max:1'],
        ])->errors();
        
        if(!count($errors) > 0){
            $idea = new Idea();
            $idea->user_id = Auth::user()->id;
            $idea->title = $request->title;
            $idea->content = $request->content;
            $idea->showable = $request->showable;

            $idea->save();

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
        $errors = Validator::make($request->all(), [
            'title' => ['required', 'string', 'min:1', 'max:100'],
            'content' => ['required', 'string', 'min:1', 'max:200'],
            'showable' => ['required', 'string', 'min:0', 'max:1'],
        ])->errors();

        if(!count($errors) > 0){
            if($idea){
                $idea->title = $request->title;
                $idea->content = $request->content;
                $idea->showable = $request->showable;
                $idea->save();

                return response()->json([
                    'message' => 'Ideia atualizada!'
                ], Response::HTTP_OK);
            } else {
                return response()->json([
                    'errors' => 'Essa ideia não existe...'
                ], Response::HTTP_OK);
            }
        } else {
            return response()->json([
                'errors' => $errors
            ], Response::HTTP_OK);
        }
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
