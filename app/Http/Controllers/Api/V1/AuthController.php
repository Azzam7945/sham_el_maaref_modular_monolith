<?php

namespace App\Http\Controllers\Api\V1;

use app\Helpers\FileHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\V1\UserResource;
use App\Mail\VerifactionEmail;
use App\Traits\baseApiResponse;

use App\Models\User;
use App\Models\UserOtp;
use Carbon\Carbon;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        try {
            $data = $request->validated();
            $data['phone'] = convert_to_english($data['phone']);
            $data['password'] = Hash::make($data['password']);

            if ($request->hasFile('image')) {
                $data['image'] = FileHelper::uploade('users', $request->file('image'));
            }
            User::create($data);

            $this->send($request->email);

            return $this->successResponse(__('registration_success'));
        } catch (ValidationException $e) {
            throw $e;
        }
    }

    public function send($email)
    {
        $code = mt_rand(1000, 9999);

        $existingCode = UserOtp::where('email', $email)->first();
        if ($existingCode) {
            $existingCode->delete();
        }
        $expire_at = Carbon::now()->addMinutes(5)->toDateTimeString();
        UserOtp::create([
            'email' => $email,
            'code' => $code,
            'expire_at' => $expire_at
        ]);
        return Mail::to($email)->send(new VerifactionEmail($email, $code));
    }



    public function sendCode(Request $request)
    {
        $email = $request->input('email');
        return $this->successResponse('success', ['email' => $this->send($request->email), 'email' => $email]);
    }



    public function verifyAccount(Request $request)
    {

        $request->validate([

            'email' => 'required',
            'code' => 'required'

        ]);
        try {
            $otp = $this->checkCode($request->input('email'), $request->input('code'));

            $user = User::where('email', $request->input('email'))->first();

            if (!$user) {
                return $this->errorResponse(__('user_not_found'), 404);
            }
            $user = User::where('email', $request->input('email'))->first();
            $user->email_verified_at = now();
            $user->save();
            $otp->delete();

            return $this->successResponse(__('account_verfied_success'));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }


    public function login(LoginRequest $request)
    {


        $data = $request->validated();
        try {
            if (!Auth::attempt($request->only(['email', 'password']))) {

                return $this->errorResponse(__('invalid_credentials'), 401);
            }

            $user = User::where('email', $data['email'])->first();
            if (!$user->is_active) {


                return $this->errorResponse(__('account_inactive'), 403);
            }

            if (is_null($user->email_verified_at)) {

                return $this->errorResponse(__('please_verfiy_your_account'), 403);
            }

            $token = $user->createToken($user->email)->plainTextToken;
            if ($request->has('device_token')) {
                $user->update(['device_token' => $request->input('device_token')]);
            }
            return $this->successResponse(__('login_success'), [

                'user' => new UserResource($user),
                'token' => $token


            ]);
        } catch (\Exception $e) {
            return $this->errorResponse(__('something_went_wrong'), 500);
        }
    }

    private function checkCode($email, $code)
    {

        $otp = UserOtp::where('email', $email)->where('code', $code)->first();
        if (!$otp) {

            throw new \Exception('Invalid verification code.');
        }


        $expire_at = $otp->expire_at;
        if ($expire_at < Carbon::now()) {

            throw new \Exception('Verification code has expired.');
        }
        return $otp;
    }


    public function verifyReset(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'code' => 'required'
        ]);

        $email = $request->input('email');
        try{
        $otp = $this->checkCode($email, $request->input('code'));
        $otp->delete();
        return $this->successResponse(__('code_checked_success'), ['email' => $email]);
    }catch (\Exception $e) {
        return response()->json([
            'message' => $e->getMessage()
        ], 400);
    }
}
public function resetPassword(Request $request){
    $request->validate([
        'new_password'=>'required|min:6|confirmed'
    ]);
    $email = $request->input('email');
    $user = User::where('email',$email)->first();
    $user->password = Hash::make($request->input('new_password'));
    $user->save();
    return $this->successResponse('Password Updated Successfully');

}

public function logout()
    {
        $user = auth()->user();
        if (!$user) {
            return $this->errorResponse(__('user_not_found'));
        }
        $user->currentAccessToken()->delete();
        return $this->successResponse(__('logout_successfully'));
    }

}
