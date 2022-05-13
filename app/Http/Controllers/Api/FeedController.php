<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Idea;
use App\Models\JoinRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class FeedController extends Controller
{
    public function joinRequest(Idea $idea){
        if($idea){
            $joinRequest = JoinRequest::with(
                'userFrom'
            )->select(
                'id'
            )->where(
                'idea_id', '=', $idea->id
            )->where(
                'user_id', '=', Auth::id()
            )->first();

            if($joinRequest){
                $joinRequest->delete();

                return response()->json([
                    'cancelJoinRequest' => 'Pedido cancelado!',
                    'join_request_updated' => $joinRequest,
                ], Response::HTTP_OK);

            }

            $joinRequest = new JoinRequest();
            $joinRequest->idea_id = $idea->id;
            $joinRequest->user_id = Auth::user()->id;

            $joinRequest->save();
            
            $joinRequest->setAttribute('user', $joinRequest->user);

            return response()->json([
                'joinRequest' => 'Pedido feito!',
                'join_request_updated' => $joinRequest
            ], Response::HTTP_OK);
            
        }

        return response()->json([
            'error' => 'Essa ideia não existe...'
        ], Response::HTTP_OK);
    }
}
