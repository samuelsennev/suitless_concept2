<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FriendLink;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class LinkController extends Controller
{
    public function getLinks(){
        $links = Auth::user()->friendsLinks;

        if(count($links) > 0){
            return response()->json([
                'links' => $links
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'message' => 'Você ainda não possui nenhum link :('
            ], Response::HTTP_OK);
        }
    }

    public function storeLink(Request $request, User $user){

        if($user->isAdmin == 1){
            $links = array();

            for($i = 0; $i < $request->input('qtd_links'); $i++){
                $link = new FriendLink();
                $link->user_from = $user->id;
                $code = time();
                $link->url = config('app.url') . '/register/with-link/' . $code;
                $link->status = 'Novo';
                $link->save();

                array_push($links, $link);
            }

            return response()->json([
                'links' => $links
            ], Response::HTTP_OK);
        } else {
            // How many links the user can generate
            $numberOfLinksAvailable = 3 - (count($user->friendsLinks) + $request->input('qtd_links'));
    
            if($user && ($numberOfLinksAvailable <= 3 && $numberOfLinksAvailable >= 0)){
                $links = array();
    
                for($i = 0; $i < $request->input('qtd_links'); $i++){
                    $link = new FriendLink();
                    $link->user_from = $user->id;
                    $code = time();
                    $link->url = config('app.url') . '/register/with-link/' . $code;
                    $link->status = 'Novo';
                    $link->save();
    
                    array_push($links, $link);
                }
    
                return response()->json([
                    'links' => $links
                ], Response::HTTP_OK);
    
            } else {
                return response()->json([
                    'error' => explode(" ", $user->name)[0] . ', você ultrapassou a quantidade máxima de links...'
                ], Response::HTTP_OK);
            }
        }
    }

    public function isLinkvalid(Request $request){
        $link = FriendLink::select('id', 'user_from', 'url', 'status', 'created_at')->where(
            'url', '=', $request->input('link')
        )->where('status', '=', 'Novo')->first();

        if($link){
            // get the user that generated this link
            $user = User::select('name', 'profile_photo_path')->where('id', '=', $link->user_from)->first();

            if($user){
                return response()->json([
                    'link_data' => [
                        'id' => $link->id,
                        'status' => $link->status,
                        'created_at' => $link->created_at,
                        'user_from' => $user->name,
                        'user_from_profile_photo_url' => $user->profile_photo_url
                    ]
                ], Response::HTTP_OK);
            } else {
                return response()->json([
                    'error' => 'Olá, visitante! Esse link foi corrompido pelo remetente. Portanto, já o destruímos.'
                ], Response::HTTP_OK);
            }

        }
    }

    public function updateLink(){

    }
}
