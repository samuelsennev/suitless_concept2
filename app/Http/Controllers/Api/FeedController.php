<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class FeedController extends Controller
{
    public function storePost(Request $request){
        $errors = Validator::make($request->all(), [
            'conteudo_post' => ['required', 'string', 'min:1', 'max:200'],
        ])->errors();

        if(json_decode($errors) != []){
            return response()->json([
                'errors' => $errors
            ]);
        } else {
            $post = new Post();
            $post->user_id = Auth::user()->id;
            $post->content = $request->input('conteudo_post');
            $post->forum_id = 1;
            $post->save();

            $post->push([$post->user, $post->comments]);

            return response()->json([
                'post' => $post
            ], Response::HTTP_OK);
        }
    }

    public function editPost(Request $request, $post_id){
        $errors = Validator::make($request->all(), [
            'conteudo_editado' => ['required', 'string', 'min:1', 'max:200'],
        ])->errors();

        if(json_decode($errors) != []){
            return response()->json([
                'errors' => $errors
            ]);
        } else {
            $post = Post::where('id', '=', $post_id)->where('user_id', '=', Auth::user()->id)->first();

            if($post){
                $post->content = $request->input('conteudo_editado');
                $post->updated_at = time();
                $post->save();

                return response()->json([
                    'message' => 'Post editado!',
                ], Response::HTTP_OK);
            } else {
                return response()->json([
                    'errors' => 'Esse post não existe ou não é seu...'
                ], Response::HTTP_OK);
            }
        }
    }

    public function destroyPost($post_id){
        $post = Post::where('id', '=', $post_id)->where('user_id', '=', Auth::user()->id)->first();

        if($post){
            Comment::where('post_id', '=', $post_id)->delete();
            $post->delete();

            return response()->json([
                'message' => 'Post excluído! ;)'
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'error' => 'Esse post não existe ou não é seu...'
            ], Response::HTTP_OK);
        }
    }

    // public function likePost($post_id){

    // }

    public function storeComment(Request $request, $post_id){
        $post = Post::find($post_id)->get();

        if($post){
            $comment = new Comment();
            $comment->post_id = $post_id;
            $comment->user_id = Auth::user()->id;
            $comment->content = $request->content;
            $comment->save();

            $comment->user = Auth::user();

            return response()->json([
                'comment' => $comment
            ]);
        }
    }

    // public function editComment(Request $request, $comment_id){

    // }

    // public function destroyComment($comment_id){

    // }
}
