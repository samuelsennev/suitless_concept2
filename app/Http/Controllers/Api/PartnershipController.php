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
            'status',
            'user_from',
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
                'message' => $partnership
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'unknownPartnership' => 'true'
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

            return redirect()->route('get-userPage', $user_name);
        } else {
            return redirect()->back();
        }
    }

    // Store partnership function is inside Web/UserController because it redirects back to the user's page... (API Impossible)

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

    public function destroy($partnershipId){
        $partnership = Partnership::find($partnershipId);
        $partnershipNotification = PartnershipNotification::where('partnership_id', '=', $partnershipId)->delete();

        if($partnership){
            $partnership->delete();
            
            return response()->json([
                'success' => [
                    'message' => 'Poxa, que pena... qualquer coisa é só enviar outro convite!'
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
}
