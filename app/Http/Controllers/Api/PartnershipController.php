<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Partnership;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class PartnershipController extends Controller
{
    public function getPartners(Request $request){
        $partners = User::with(
            'experiences',
            'graduations',
            'occupationAreas'
        )->select(
            'users.id',
            'users.name',
            'users.profile_photo_path',
            'users.bio'
        )->join('partnerships', function ($join) {
            $join->on('users.id', '=', 'partnerships.user_from')->orOn('users.id', '=', 'partnerships.user_to');
        })->where(function ($query) {
            $query->where('partnerships.user_from', '=', Auth::user()->id)
                ->orWhere('partnerships.user_to', '=', Auth::user()->id);
        })->where(
            'status', '=', "0"
        )->where(
            'users.id', '!=', Auth::user()->id
        )->paginate(5);

        if($request->wantsJson()){
            return $partners;
        }

        if(count($partners) > 0){
            return response()->json([
                'partners' => $partners
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'message' => 'Você ainda não tem nenhuma parceria fechada :('
            ], Response::HTTP_OK);
        }
    }

    public function getInvitesSent(){
        $invites = User::select(
            'users.id',
            'users.name',
            'users.profile_photo_path',
            'users.bio'
        )->join('partnerships', function ($join) {
            $join->on('users.id', '=', 'partnerships.user_to');
        })->where(
            'partnerships.user_from', '=', Auth::user()->id
        )->where(
            'users.id', '!=', Auth::user()->id
        )->where(
            'status', '=', "1"
        )->get();

        if(count($invites) > 0){
            return response()->json([
                'invites' => $invites
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'message' => 'Você ainda não enviou nenhum convite :('
            ], Response::HTTP_OK);
        }
    }

    public function getInvitesReceived(){
        $invites = User::select(
            'users.id',
            'users.name',
            'users.profile_photo_path',
            'users.bio'
        )->join('partnerships', function ($join) {
            $join->on('users.id', '=', 'partnerships.user_from');
        })->where(function ($query) {
            $query->where('users.id', '!=', Auth::user()->id)
                ->where('partnerships.user_to', '=', Auth::user()->id);
        })->where(
            'status', '=', "1"
        )->get();

        if(count($invites) > 0){
            return response()->json([
                'invites' => $invites
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'message' => 'Você ainda não recebeu nenhum convite :('
            ], Response::HTTP_OK);
        }
    }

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

    public function store($userId){
        $user = User::find($userId);

        if($user){
            $partnership = new Partnership();
            $partnership->user_from = Auth::user()->id;
            $partnership->user_to = $userId;
            $partnership->status = 1;

            $partnership->save();

            $notification = new Notification();
            $notification->user_from = Auth::user()->id;
            $notification->user_to = $userId;
            $notification->content = 'partner request';

            $notification->save();

            return response()->json([
                'success' => [
                    'message' => 'É assim que parcerias se iniciam... com um convite ;)',
                    'partnershipId' => $partnership->id
                ]
            ]);
        } else {
            return response()->json([
                'error' => [
                    'message' => 'Esse usuário não existe...'
                ]
            ], Response::HTTP_OK);
        }
    }

    public function update($partnershipId){
        $partnership = Partnership::find($partnershipId);

        if($partnership){
            $partnership->status = 0;
            $partnership->save();
            
            return response()->json([
                'success' => [
                    'message' => 'Boa!! Vocês são parceiros agora hehe...'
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
