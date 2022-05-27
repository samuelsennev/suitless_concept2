<?php

namespace App\Http\Controllers\Admin\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\AcessoLiberado;
use App\Notifications\AllowedToAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class AdminController extends Controller
{
    public function getAdmins(){
        $admins = User::select(
            'id', 'name', 'bio', 'profile_photo_path'
        )->where(
            'isAdmin', '=', 1
        )->get();

        return response()->json([
            'admins' => $admins
        ], Response::HTTP_OK);
    }

    public function addAdmin(Request $request){
        Validator::make($request->all(), [
            'email' => ['required', 'string', 'email', 'max:255'],
        ])->validate();

        $user = User::where('email', '=', $request->input('email'))->where('isAdmin', '=', '0')->first();
        
        if($user){
            $user->isAdmin = 1;
            $user->save();

            return response()->json([
                'user' => $user
            ], Response::HTTP_OK);
        } else {
            // return response()->json([
            //     'error' => 'Esse usuário já é administrador'
            // ], Response::HTTP_OK);
            return redirect()->back();
        }
    }

    public function removeAdmin(User $admin){
        if($admin){
            $admin->isAdmin = 0;
            $admin->save();

            return response()->json([
                'message' => 'Administrador removido!'
            ]);
        } else {
            return response()->json([
                'message' => 'Esse administrador não existe!'
            ]);
        }
    }

    public function accetpQueuedUser(User $user){
        if($user){
            $user->isAllowedToLogin = 1;
            $user->save();
            
            $accessData = [
                'body' => "Chegou a sua vez, " . explode(" ", $user->name)[0] . "!",
                'actionText' => 'O seu acesso foi liberado',
                'url' => url('/'),
                'lastmessage' => 'Agora você pode mostrar as suas ideias para o mundo... ou quem sabe participar de uma ;)'
            ];
            
            $user->notify(new AcessoLiberado($accessData));

            return redirect()->back();
        }
    }
}