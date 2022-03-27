<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Idea;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class IdeaController extends Controller
{
    public function store(Request $request){
        $errors = Validator::make($request->all(), [
            'title' => ['required', 'string', 'min:1', 'max:40'],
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

            if($idea->showable == 0){
                $post = new Post();
                $post->user_id = Auth::user()->id;
                $post->content = $request->title;
                $post->idea_id = $idea->id;
                $post->forum_id = 1;

                $post->save();
            }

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
            'title' => ['required', 'string', 'min:1', 'max:40'],
            'content' => ['required', 'string', 'min:1', 'max:200'],
            'showable' => ['required', 'string', 'min:0', 'max:1'],
        ])->errors();

        if(!count($errors) > 0){
            if($idea){
                $idea->title = $request->title;
                $idea->content = $request->content;

                if($idea->showable != $request->showable){
                    switch ($request->showable){
                        case "0":
                            $post = new Post();
                            $post->user_id = Auth::user()->id;
                            $post->content = $request->title;
                            $post->idea_id = $idea->id;
                            $post->forum_id = 1;

                            $post->save();

                            break;
                        case "1":
                            $post = Post::where('idea_id', '=', $idea->id)->first();

                            if($post){
                                $post->delete();
                            }
                            break;
                    }
                }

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
            $post = Post::where('idea_id', '=', $idea->id)->first();

            if($post) {
                $post->delete();
            }

            $idea->delete();

            return response()->json([
                'message' => 'Ideia excluída...'
            ]);
        }
    }
}
