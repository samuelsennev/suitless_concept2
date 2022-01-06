<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Partnership;
use App\Models\Suggestion;
use App\Models\User;
use App\Models\UserExperience;
use App\Models\UserGraduation;
use App\Models\UserOccupationArea;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    // USER SECTION
    public function me()
    {
        $userLogged = Auth::user();

        return response()->json([
            'user' => $userLogged
        ], Response::HTTP_OK);
    }

    //For CHAT feature
    public function index()
    {
        $users = User::select(
            'users.id',
            'users.name',
            'users.profile_photo_path'
        )->join('partnerships', function ($join) {
            $join->on('users.id', '=', 'partnerships.user_from')->orOn('users.id', '=', 'partnerships.user_to');
        })->where(function ($query) {
            $query->where('partnerships.user_from', '=', Auth::user()->id)
                ->orWhere('partnerships.user_to', '=', Auth::user()->id);
        })->where(
            'status', '=', "0"
        )->where(
            'users.id', '!=', Auth::user()->id
        )->get();

        $chat_notification = Notification::select('user_from', 'created_at')->where('user_to', '=', Auth::user()->id)->where('content', '=', 'chat')->get();
        $partner_notification = Notification::select('user_from')->where('user_to', '=', Auth::user()->id)->where('content', '=', 'partner request')->get();

        if(count($users) > 0){
            return response()->json([
                'users' => $users,
                'chat_notification' => $chat_notification,
                'partner_notification' => $partner_notification,
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'users' => null,
                'message' => "Você ainda não possui nenhuma parceria...",
                'chat_notification' => null,
                'partner_notification' => $partner_notification,
            ]);
        }
    }

    public function show(User $user)
    {
        return response()->json(['user' => $user], Response::HTTP_OK);
    }

    // EXPERIENCE SECTION
    public function getExp() {
        $userExperiences = DB::table('user_experiences')->select('id', 'locale', 'experience', 'experience_date')->where('user_id', '=', Auth::user()->id)->orderBy('created_at', 'DESC')->get();
        return response()->json([
            'userExperiences' => $userExperiences
        ], Response::HTTP_OK);
    }

    public function storeExp(Request $request){
        $errors = Validator::make($request->all(), [
            'onde' => ['required', 'string', 'max:50'],
            'experiência' => ['required', 'string', 'max:100'],
            'quando' => ['required', 'string', 'max:30']
        ])->errors();

        if(json_decode($errors) != []) {
            return response()->json([
                'errors' => $errors,
            ], Response::HTTP_OK);
        } else {
            $experience = new UserExperience();
            $experience->user_id = Auth::user()->id;
            $experience->locale = $request->onde;
            $experience->experience = $request->experiência;
            $experience->experience_date = $request->quando;
            $experience->save();
            return response()->json([
                'experience' => [
                    'id' => $experience->id,
                    'locale' => $experience->locale,
                    'experience' => $experience->experience,
                    'experience_date' => $experience->experience_date,
                ], 
                'message' => 'Experiência adicionada, ' . explode(' ', Auth::user()->name)[0] . '! ;)'
            ], Response::HTTP_OK);
        }
    }

    public function updateExp(UserExperience $experience, Request $request){
        $errors = Validator::make($request->all(), [
            'onde' => ['required', 'string', 'max:50'],
            'experiência' => ['required', 'string', 'max:100'],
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
                $experience->locale = $request->onde;
                $experience->experience = $request->experiência;
                $experience->experience_date = $request->quando;
                $experience->save();
                return response()->json([
                    'locale' => $experience->locale,
                    'experience' => $experience->experience,
                    'experience_date' => $experience->experience_date,
                    'message' => 'Experiência atualizada, ' . explode(' ', Auth::user()->name)[0] . '! ;)'
                ], Response::HTTP_OK);
            } else {
                return response()->json([
                    'message' => 'Você não é o criador dessa experiência! Portanto, não poderá alterá-la...',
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
        $userGraduations = DB::table('user_graduations')->select('id', 'locale', 'course', 'graduation_date')->where('user_id', '=', Auth::user()->id)->orderBy('created_at', 'DESC')->get();
        return response()->json([
            'userGraduations' => $userGraduations
        ], Response::HTTP_OK);
    }

    public function storeGrad(Request $request){
        $errors = Validator::make($request->all(), [
            'instituição' => ['required', 'string', 'max:50'],
            'formação' => ['required', 'string', 'max:50'],
            'data_da_formação' => ['required', 'string', 'max:30'],
        ])->errors();

        if(json_decode($errors) != []) {
            return response()->json([
                'errors' => $errors,
            ], Response::HTTP_OK);
        } else {
            $graduation = new UserGraduation();
            $graduation->user_id = Auth::user()->id;
            $graduation->locale = $request->instituição;
            $graduation->course = $request->formação;
            $graduation->graduation_date = $request->data_da_formação;

            $graduation->save();
            return response()->json([
                'graduation' => [
                    'id' => $graduation->id,
                    'locale' => $graduation->locale,
                    'course' => $graduation->course,
                    'graduation_date' => $graduation->graduation_date
                ], 
                'message' => 'Formação adicionada, ' . explode(' ', Auth::user()->name)[0] . '! ;)'
            ], Response::HTTP_OK);
        }
    }

    public function updateGrad(UserGraduation $graduation, Request $request){
        $errors = Validator::make($request->all(), [
            'instituição' => ['required', 'string', 'max:50'],
            'formação' => ['required', 'string', 'max:50'],
            'data_da_formação' => ['required', 'string', 'max:30'],
        ])->errors();

        if(json_decode($errors) != []) {
            return response()->json([
                'form' => [$graduation->id => [
                    'errors' => $errors
                ]]
            ], Response::HTTP_OK);
        } else {
            if($graduation->user_id == Auth::user()->id){
                $graduation->locale = $request->instituição;
                $graduation->course = $request->formação;
                $graduation->graduation_date = $request->data_da_formação;

                $graduation->save();
                return response()->json([
                    'locale' => $graduation->locale,
                    'course' => $graduation->course,
                    'graduation_date' => $graduation->graduation_date,
                    'message' => 'Formação atualizada, ' . explode(' ', Auth::user()->name)[0] . '! ;)'
                ], Response::HTTP_OK);
            } else {
                return response()->json([
                    'message' => 'Essa formação não é sua!'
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
        } else {
            return response()->json([
                'message' => 'Epa epa, essa formação não é sua... não pode não!'
            ], Response::HTTP_OK);
        }
    }

    // OCCUPATION AREA SECTION
    public function getOccupationArea(){
        $userOccupationArea = DB::table('user_occupation_areas')->select('id', 'area')->where('user_id', '=', Auth::user()->id)->orderBy('created_at', 'DESC')->get();
        return response()->json([
            'userOccupationArea' => $userOccupationArea
        ], Response::HTTP_OK);
    }

    public function storeOccupationArea(Request $request){
        $errors = Validator::make($request->all(), [
            'área' => ['required', 'string', 'max:255'],
        ])->errors();

        if(json_decode($errors) != []) {
            return response()->json([
                'errors' => $errors,
            ], Response::HTTP_OK);
        } else {
            $occupationArea = new UserOccupationArea();
            $occupationArea->user_id = Auth::user()->id;
            $occupationArea->area = $request->área;

            $occupationArea->save();
            return response()->json([
                'occupation' => [
                    'id' => $occupationArea->id,
                    'area' => $occupationArea->area,
                ], 
                'message' => 'Área de atuação adicionada, ' . explode(' ', Auth::user()->name)[0] . '! ;)'
            ], Response::HTTP_OK);
        }
    }

    public function destroyOccupationArea(UserOccupationArea $occupationArea){
        if($occupationArea->user_id == Auth::user()->id){
            $occupationArea->destroy($occupationArea->id);

            return response()->json([
                'message' => 'Formação excluída com maestria!'
            ], Response::HTTP_OK);
        } else {
            return response()->json([
                'message' => 'Epa epa, essa formação não é sua... não pode não!'
            ], Response::HTTP_OK);
        }
    }
}
