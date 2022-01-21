<?php

namespace App\Http\Controllers\Admin\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class AdminController extends Controller
{
    public function getAdmins(){
        $admins = User::select(
            'id', 'name', 'profile_photo_path'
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

            return redirect()->back();
        } else {
            return redirect()->back()->with('error', 'Esse usuário já é administrador');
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
}
