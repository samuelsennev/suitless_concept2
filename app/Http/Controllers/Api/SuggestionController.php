<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Suggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class SuggestionController extends Controller
{
    public function store(Request $request){
        $errors = Validator::make($request->all(), [
            'suggestion' => ['required', 'string', 'max:100'],
        ])->errors();

        if(json_decode($errors) != []) {
            return response()->json([
                'errors' => $errors,
            ], Response::HTTP_OK);
        } else {
            $suggestion = new Suggestion();
            $suggestion->user_from = Auth::user()->id;
            $suggestion->suggestion = $request->input('suggestion');

            $suggestion->save();
            return response()->json([
                'message' => 'Sugestão salva! Agradecemos de coração, ' . explode(' ', Auth::user()->name)[0] . '! ;)'
            ], Response::HTTP_OK);
        }
    }
}
