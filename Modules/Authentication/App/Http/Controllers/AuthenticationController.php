<?php

namespace Modules\Authentication\App\Http\Controllers;

use App\Exceptions\ServiceException;
use App\Http\Controllers\Controller;
use Dotenv\Exception\ValidationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\Authentication\App\Http\Requests\LoginRequest;
use Modules\Authentication\App\Http\Requests\RegisterRequest;
use Modules\Authentication\App\Services\AuthService;
use Modules\Users\App\Http\Resources\UserResource;

class AuthenticationController extends Controller
{ protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(RegisterRequest $request)
   {
       $credentials = $request->validated();

       try{
       $result = $this->authService->register($credentials);
       return $this->successResponse(
           __('registration_success'),[
       'data'=>new UserResource($result['user']),
       'code'=> $result['code']
       ]);

   }
   catch (ValidationException $e) {
       throw $e;
   }


   }



   public function login(LoginRequest $request)
   {
       $credentials = $request->validated();

       try {
           $result = $this->authService->login($credentials);
           return $this->successResponse(__('login_success'), [
               'user' => new UserResource($result['user']),
               'token' => $result['token']
           ]);
       } catch (ServiceException $e) {
           return $this->errorResponse($e->getMessage(), $e->getStatusCode());
       } catch (\Exception $e) {
           return $this->errorResponse(__('something_went_wrong'), 500);
       }
   }


   // public function sendVerificationCode(Request $request)
   // {
   //     $result =$this->authService->sendVerificationCode($request->phone);
   //     return $this->successResponse(__('verification_code_sent'));

   // }


   public function verifyAccount(Request $request)
   {
       try{
       $request->validate(['phone' => 'required', 'code' => 'required']);
       $message = $this->authService->verifyAccount($request->phone, $request->code);
       return response()->json(['message' => $message]);
   }

       catch (\Exception $e) {
           return $this->errorResponse($e->getMessage(), 400);
       }

   }

   public function verifyReset( Request $request){

       $request->validate([

           'phone' => 'required',
           'code' => 'required'

       ]);
       try{
           return $this->successResponse($this->authService->verifyReset($request->input('phone'), $request->input('code')));

       }

       catch (\Exception $e) {
           return response()->json([
               'message' => $e->getMessage()
           ], 400);
       }


   }



   public function sendCode(Request $request)
    {
      $phone = $request->input('phone');
     $result=  $this->authService->sendVerificationCode($phone);

       return $this->successResponse('Code sent successfully', $result);
    }

   // public function verifyAccount(Request $request)
   // {
   //     $request->validate(['email' => 'required', 'code' => 'required']);

   //     return $this->successResponse($this->authService->verifyAccount($request->input('email'), $request->input('code')));
   // }





   public function resetPassword(Request $request)
   {
       $request->validate([
           'phone' => 'required',
           'new_password' => 'required|min:6|confirmed'
       ]);

       return $this->successResponse($this->authService->resetPassword($request->input('phone'), $request->input('new_password')));
   }

    public function logout()
    {
        $user = Auth::user();
        if (!$user) {
            return $this->errorResponse(__('user_not_found'));
        }

       return $this->successResponse($this->authService->logout($user));
    }
}
