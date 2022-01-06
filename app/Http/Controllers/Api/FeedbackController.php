<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Suggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class FeedbackController extends Controller
{
    public function store(Request $request){
        $errors = Validator::make($request->all(), [
            'experience' => ['required', 'string', 'max:100'],
            'ambiente_encontrar' => ['required', 'string', 'max:100'],
            'ambiente_parcerias' => ['required', 'string', 'max:100'],
            'resultado' => ['required', 'string', 'max:100'],
            'contato' => ['required', 'string', 'max:100'],
            'nivel_recomendacao' => ['required', 'string', 'max:1'],
        ])->errors();

        if(json_decode($errors) != []) {
            return response()->json([
                'errors' => $errors,
                'error_message' => 'Você precisa preencher todos os campos corretamente!'
            ], Response::HTTP_OK);
        } else {
            $feedback = new Feedback();
            $feedback->user_from = Auth::user()->id;
            $feedback->experience = $request->experience;
            $feedback->about_finder = $request->ambiente_encontrar;
            $feedback->about_partners = $request->ambiente_parcerias;
            $feedback->finder_result = $request->resultado;
            $feedback->about_chat = $request->contato;
            $feedback->recommendation = $request->nivel_recomendacao;
            $feedback->save();

            return response()->json([
                'success_message' => 'Feedback enviado! Você é incrível, ' . explode(' ', Auth::user()->name)[0] . '!'
            ], Response::HTTP_OK);
        }
    }
}
