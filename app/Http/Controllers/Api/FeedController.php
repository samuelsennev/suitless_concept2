<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JoinRequest;
use App\Models\Post;
use App\Models\User;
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

            $post->push([$post->user, $post->join_requests]);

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
            JoinRequest::where('post_id', '=', $post_id)->delete();
            $post->delete();

            $postCounter = Post::all()->count();

            return response()->json([
                'message' => 'Post excluído! ;)',
                'postCounter' => $postCounter
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'error' => 'Esse post não existe ou não é seu...'
            ], Response::HTTP_OK);
        }
    }

    public function joinRequest($post_id){
        $post = Post::with(
            'user'
        )->select(
            'id',
            'user_id'
        )->where(
            'id', '=', $post_id
        )->first();

        if($post){
            $joinRequest = JoinRequest::with(
                'user'
            )->select(
                'id'
            )->where(
                'post_id', '=', $post_id
            )->where(
                'user_id', '=', Auth::id()
            )->first();

            if($joinRequest){
                $joinRequest->delete();

                return response()->json([
                    'cancelJoinRequest' => 'Pedido cancelado!',
                    'join_request_updated' => $joinRequest,
                ], Response::HTTP_OK);

            } else {
                $joinRequest = new JoinRequest();
                $joinRequest->post_id = $post_id;
                $joinRequest->user_id = Auth::user()->id;
    
                $joinRequest->save();
                
                $joinRequest->setAttribute('user', $joinRequest->user);
    
                return response()->json([
                    'joinRequest' => 'Pedido feito!',
                    'join_request_updated' => $joinRequest
                ], Response::HTTP_OK);
            }
        } else {
            return response()->json([
                'error' => 'Esse post não existe...'
            ], Response::HTTP_OK);
        }
    }
}
