<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification\ChatNotification;
use App\Models\Notification\PartnershipNotification;
use App\Models\Notification\IdeaNotification;
use App\Models\User;
use App\Models\UserExperience;
use App\Models\UserGraduation;
use App\Models\UserOccupationArea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    // USER SECTION
    public function me(){
        $userLogged = Auth::user();

        $userLogged->chat_notifications = ChatNotification::where('user_to', $userLogged->id)->count();
        $userLogged->partnership_notifications = PartnershipNotification::where('readed', 0)->where('user_to', $userLogged->id)->count();
        $userLogged->feed_notifications = IdeaNotification::where('readed', 0)->where('user_to', $userLogged->id)->count();

        return response()->json([
            'user' => $userLogged
        ], Response::HTTP_OK);
    }

    public function storeIntention(User $user, Request $request){
        $errors = Validator::make($request->all(), [
            'user_intention' => ['required', 'string', 'max:100'],
            'found_us_from' => ['required', 'string', 'max:255'],
        ])->errors();

        if(json_decode($errors) != []){
            return response()->json([
                'errors' => $errors
            ]);
        } elseif($user->id == Auth::user()->id){
            $user->intention = $request->user_intention;
            $user->foundUsFrom = $request->found_us_from;

            $user->save();
        }
    }

    public function updateIntention(User $user, Request $request){
        $error = Validator::make($request->all(), [
            'user_intention' => ['required', 'string', 'max:100'],
        ])->errors();

        if(json_decode($error) != []){
            return response()->json([
                'error' => $error
            ]);
        } elseif($user->id == Auth::user()->id){
            $user->intention = $request->user_intention;

            $user->save();
        }
    }

    public function show(User $user){
        return response()->json(['user' => $user], Response::HTTP_OK);
    }

    // EXPERIENCE SECTION
    public function getExp() {
        $userExperiences = Auth::user()->experiences;

        return response()->json([
            'userExperiences' => $userExperiences
        ], Response::HTTP_OK);
    }

    public function storeExp(Request $request){
        $errors = Validator::make($request->all(), [
            'onde' => ['required', 'string', 'max:50'],
            'experiencia' => ['required', 'string', 'max:100'],
            'quando' => ['required', 'string', 'max:30']
        ])->errors();

        if(json_decode($errors) != []) {
            return response()->json([
                'errors' => $errors,
            ], Response::HTTP_OK);
        } else {
            $experience = new UserExperience();
            $experience->user_id = Auth::user()->id;
            $experience->locale = Str::title($request->onde);
            $experience->experience = Str::title($request->experiencia);
            $experience->experience_date = $request->quando;
            $experience->save();

            return response()->json([
                'experience' => [
                    'id' => $experience->id,
                    'locale' => $experience->locale,
                    'experience' => $experience->experience,
                    'experience_date' => $experience->experience_date,
                    'created_at' => $experience->created_at,
                    'updated_at' => $experience->updated_at
                ],
                'message' => 'Experiência adicionada, ' . explode(' ', Auth::user()->name)[0] . '! ;)'
            ], Response::HTTP_OK);
        }
    }

    public function updateExp(UserExperience $experience, Request $request){
        $errors = Validator::make($request->all(), [
            'onde' => ['required', 'string', 'max:50'],
            'experiencia' => ['required', 'string', 'max:100'],
            'quando' => ['required', 'string', 'max:30']
        ])->errors();

        if(json_decode($errors) != []) {
            return response()->json([
                'form' => [$experience->id => [
                    'errors' => $errors
                ]]
            ], Response::HTTP_OK);
        } else {
            if($experience->user_id == Auth::user()->id){
                $experience->locale = Str::title($request->onde);
                $experience->experience = Str::title($request->experiencia);
                $experience->experience_date = $request->quando;
                $experience->save();

                return response()->json([
                    'locale' => $experience->locale,
                    'experience' => $experience->experience,
                    'experience_date' => $experience->experience_date,
                    'message' => 'Experiência atualizada, ' . explode(' ', Auth::user()->name)[0] . '! ;)'
                ], Response::HTTP_OK);
            }
        }
    }

    public function destroyExp(UserExperience $experience){
        if($experience->user_id == Auth::user()->id){
            $experience->destroy($experience->id);

            return response()->json([
                'message' => 'Experiência excluída com maestria!'
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'message' => 'Epa epa, essa experiência não é sua... não pode não!'
            ], Response::HTTP_OK);
        }
    }

    // GRADUATION SECTION
    public function getGrad() {
        $userGraduations = Auth::user()->graduations;

        return response()->json([
            'userGraduations' => $userGraduations
        ], Response::HTTP_OK);
    }

    public function storeGrad(Request $request){
        $errors = Validator::make($request->all(), [
            'instituicao' => ['required', 'string', 'max:50'],
            'formacao' => ['required', 'string', 'max:50'],
            'data_da_formacao' => ['required', 'string', 'max:30'],
        ])->errors();

        if(json_decode($errors) != []) {
            return response()->json([
                'errors' => $errors,
            ], Response::HTTP_OK);
        } else {
            $graduation = new UserGraduation();
            $graduation->user_id = Auth::user()->id;
            $graduation->locale = Str::title($request->instituicao);
            $graduation->course = Str::title($request->formacao);
            $graduation->graduation_date = $request->data_da_formacao;

            $graduation->save();
            return response()->json([
                'graduation' => [
                    'id' => $graduation->id,
                    'locale' => $graduation->locale,
                    'course' => $graduation->course,
                    'graduation_date' => $graduation->graduation_date,
                    'created_at' => $graduation->created_at,
                    'updated_at' => $graduation->updated_at
                ],
                'message' => 'Formação adicionada, ' . explode(' ', Auth::user()->name)[0] . '! ;)'
            ], Response::HTTP_OK);
        }
    }

    public function updateGrad(UserGraduation $graduation, Request $request){
        $errors = Validator::make($request->all(), [
            'instituicao' => ['required', 'string', 'max:50'],
            'formacao' => ['required', 'string', 'max:50'],
            'data_da_formacao' => ['required', 'string', 'max:30'],
        ])->errors();

        if(json_decode($errors) != []) {
            return response()->json([
                'errors' => $errors
            ], Response::HTTP_OK);
        } else {
            if($graduation->user_id == Auth::user()->id){
                $graduation->locale = $request->instituicao;
                $graduation->course = $request->formacao;
                $graduation->graduation_date = $request->data_da_formacao;

                $graduation->save();
                return response()->json([
                    'locale' => $graduation->locale,
                    'course' => $graduation->course,
                    'graduation_date' => $graduation->graduation_date,
                    'message' => 'Formação atualizada, ' . explode(' ', Auth::user()->name)[0] . '! ;)'
                ], Response::HTTP_OK);
            }
        }
    }

    public function destroyGrad(UserGraduation $graduation){
        if($graduation->user_id == Auth::user()->id){
            $graduation->destroy($graduation->id);

            return response()->json([
                'message' => 'Formação excluída com maestria!'
            ], Response::HTTP_OK);
        }

        return response()->json([
            'message' => 'Epa epa, essa formação não é sua... não pode não!'
        ], Response::HTTP_OK);
    }

    // OCCUPATION AREA SECTION
    public function getOccupationArea(){
        $userOccupationArea = Auth::user()->occupationAreas;

        return response()->json([
            'userOccupationAreas' => $userOccupationArea
        ], Response::HTTP_OK);
    }

    public function storeOccupationArea(Request $request){
        $errors = Validator::make($request->all(), [
            'area' => ['required', 'string', 'max:255'],
        ])->errors();

        if(json_decode($errors) != []) {
            return response()->json([
                'errors' => $errors,
            ], Response::HTTP_OK);
        } else {
            $occupationArea = new UserOccupationArea();
            $occupationArea->user_id = Auth::user()->id;
            $occupationArea->area = Str::title($request->area);

            $occupationArea->save();
            return response()->json([
                'occupation' => [
                    'id' => $occupationArea->id,
                    'area' => $occupationArea->area,
                ],
                'message' => 'Adicionada ;)'
            ], Response::HTTP_OK);
        }
    }

    public function updateOccupationArea(Request $request, UserOccupationArea $occupationArea){
        $errors = Validator::make($request->all(), [
            'area' => ['required', 'string', 'max:255'],
        ])->errors();

        if(json_decode($errors) != []) {
            return response()->json([
                'errors' => $errors,
            ], Response::HTTP_OK);
        } else {
            if($occupationArea->user_id == Auth::user()->id){
                $occupationArea->area = $request->area;

                $occupationArea->save();
                return response()->json([
                    'area' => $occupationArea->area,
                    'updated_at' => $occupationArea->updated_at,
                    'message' => 'Atualizada ;)'
                ], Response::HTTP_OK);
            }

            return response()->json([
                'message' => 'Epa epa, essa área de interesse não é sua... não pode não!'
            ], Response::HTTP_OK);
        }
    }

    public function destroyOccupationArea(UserOccupationArea $occupationArea){
        if($occupationArea->user_id == Auth::user()->id){
            $occupationArea->destroy($occupationArea->id);

            return response()->json([
                'message' => 'Área excluída com maestria!'
            ], Response::HTTP_OK);
        }

        return response()->json([
            'message' => 'Epa epa, essa área de interesse não é sua... não pode não!'
        ], Response::HTTP_OK);
    }
}
