<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification\PartnershipNotification;
use App\Models\Partnership;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class PartnershipController extends Controller
{
    public function getPartnership($userId) {
        $partnership = Partnership::select(
            'id',
            'status', // 0 = partners; 1 = pendent
            'user_to'
        )->where(
            function($query) use ($userId) {
                $query->where([
                    'user_from' => $userId,
                    'user_to' => Auth::user()->id
                ]);
            }
        )->orWhere(
            function($query) use ($userId) {
                $query->where([
                    'user_from' => Auth::user()->id,
                    'user_to' => $userId,
                ]);
            }
        )->first();

        if($partnership) {
            return response()->json([
                'partnership' => $partnership
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'partnership' => null
            ]);
        }
    }

    public function sendInvite($userId, Request $request){
        Validator::make($request->all(), [
            'invite_message' => ['required', 'string', 'max:255'],
            // 'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['required', 'accepted'] : '',
        ])->validate();

        $user = User::find($userId);

        if($user){
            $partnership = new Partnership();
            $partnership->user_from = Auth::user()->id;
            $partnership->user_to = $userId;
            $partnership->message = $request->input('invite_message');
            $partnership->status = 1;

            $partnership->save();

            $user_name = explode(" ", $user->name);
            $user_name = implode("_", $user_name);
            $user_name = "{$user_name}_{$user->id}";

            return response()->json([
                'success' => 'sent.'
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'error' => 'Usuário não existe...'
            ], Response::HTTP_OK);
        }
    }

    public function update($partnershipId){
        $partnership = Partnership::find($partnershipId);

        if($partnership){
            $partnership->status = 0;
            $partnership->save();

            PartnershipNotification::where('partnership_id', '=', $partnershipId)->delete();

            return response()->json([
                'success' => [
                    'message' => 'Boa!! Vocês são parceiros agora hehe...',
                ]
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'error' => [
                    'message' => 'Esse convite de parceria não existe...'
                ]
            ], Response::HTTP_OK);
        }
    }

    public function destroy($userId){
        $partnership = Partnership::where(
            function($query) use ($userId){
                $query->where([
                    'user_from' => Auth::user()->id,
                    'user_to' => $userId,
                ])->orWhere([
                    'user_to' => Auth::user()->id,
                    'user_from' => $userId,
                ]);
            }
        )->first();

        $partnershipNotification = PartnershipNotification::where(
            function($query) use ($userId){
                $query->where([
                    'user_from' => Auth::user()->id,
                    'user_to' => $userId,
                ])->orWhere([
                    'user_to' => Auth::user()->id,
                    'user_from' => $userId,
                ]);
            }
        )->delete();

        if($partnership){
            $partnership->delete();
            
            return response()->json([
                'status' => 'success'
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'error' => 'Esse convite de parceria não existe...'
            ], Response::HTTP_OK);
        }
    }
}
