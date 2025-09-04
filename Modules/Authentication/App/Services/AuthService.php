<?php

namespace Modules\Authentication\App\Services;

use App\Exceptions\ServiceException;
use App\Helpers\FileHelper;
use App\Models\UserFcmToken;
use App\Models\UserOtp;
use App\Traits\baseApiResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\Authentication\App\Models\Admin;
use Modules\Authentication\App\Models\ParentModel;
use Modules\Authentication\App\Models\Student;
use Modules\Core\App\Models\Status;
use Modules\Users\App\Models\User;
use Spatie\Permission\Models\Role;



class AuthService
{
    use baseApiResponse;

    public function register($data)
    {
        $data['phone'] = convert_to_english($data['phone']);
        $data['password'] = Hash::make($data['password']);

        if (isset($data['image'])) {
            $data['image'] = FileHelper::uploade('users', $data['image']);
        }

        $data['username'] = $this->generateUniqueUsername($data['first_name']);


        $role = Role::where('name', 'guest')->firstOrFail();

        $user = User::create($data);

        $user->assignRole($role->name);
        $user->syncPermissions($role->permissions);

        $user->load('roles', 'permissions');

        $code = $this->generateCode($data['phone']);

        return [
            'user' => $user,
            'code' => $code
        ];
    }


    protected function generateUniqueUsername($firstName): string
    {
        do {
            $username = strtolower($firstName) . rand(1000, 9999);
        } while (User::where('username', $username)->exists());

        return $username;
    }





    private function appendRolesAndPermissions($user)
    {
        $roles = [];
        foreach ($user->roles as $role) {
            $roles[] = $role->name;
        }
        unset($user['roles']);
        $user['roles'] = $roles;
        $permissions = [];
        foreach ($user->permissions as $permission) {
            $permissions[] = $permission->name;
        }
        unset($user['permissions']);
        $user['permissions'] = $permissions;

        return $user;
    }
    public function login(array $data)
    {

        $loginKey = is_numeric($data['login']) ? 'phone' : 'username';

        $loginValue = $loginKey === 'phone'
        ? convert_to_english($data['login'])
        : $data['login'];

        if (!Auth::attempt([$loginKey => $loginValue, 'password' => $data['password']])) {
            throw new ServiceException(__('invalid_credentials'), 401);
        }

        $user = User::where($loginKey, $loginValue)
        ->with('roles.permissions')
        ->firstOrFail();


        if (!$user->is_active) {
            throw new ServiceException(__('account_inactive'), 403);
        }

        if (is_null($user->email_verified_at)) {
            throw new ServiceException(__('please_verify_your_account'), 403);
        }

        //$user = $this->appendRolesAndPermissions($user);
        $token = $user->createToken($user->email)->plainTextToken;

        if (isset($data['device_token'])) {
            $user->update(['device_token' => $data['device_token']]);
        }

        if (isset($data['fcm_token'])) {

            UserFcmToken::where('user_id', $user->id)->delete();
            UserFcmToken::Create([
                'user_id' => $user->id,
                'fcm_token' => $data['fcm_token'],
            ]);
        }
        return [
            'user' => $user,
            'token' => $token
        ];
    }

    public function sendVerificationCode($phone)
    {
        return ['code' => $this->generateCode($phone), 'phone' => $phone];
    }

    public function generateCode($phone)
    {
        $code = mt_rand(1000, 9999);
        $existingCode = UserOtp::where('phone', $phone)->first();

        if ($existingCode) {
            $existingCode->delete();
        }

        $expire_at = Carbon::now()->addMinutes(5)->toDateTimeString();
        UserOtp::create([
            'phone' => $phone,
            'code' => $code,
            'expire_at' => $expire_at
        ]);

        return $code;
    }

    public function verifyAccount($phone, $code)
    {
        $otp = $this->checkCode($phone, $code);
        $user = User::where('phone', $phone)->first();

        if (!$user) {
            throw new \Exception(__('user_not_found'), 404);
        }

        $user->email_verified_at = now();
        $user->save();
        $otp->delete();

        return __('account_verfied_success');
    }

    public function verifyReset($phone, $code)
    {
        $otp = $this->checkCode($phone, $code);
        $otp->delete();

        return [
            __('code_checked_success'),
            'email' => $phone

        ];
    }


    private function checkCode($phone, $code)
    {
        $otp = UserOtp::where('phone', $phone)->where('code', $code)->first();

        if (!$otp) {
            throw new \Exception('Invalid verification code.');
        }
        $expire_at = $otp->expire_at;


        if ($otp->expire_at < Carbon::now()) {
            throw new \Exception('Verification code has expired.');
        }

        return $otp;
    }


    public function resetPassword($phone, $new_password)
    {
        $user = User::where('phone', $phone)->first();
        $user->password = Hash::make($new_password);
        $user->save();

        return __('password_updated_successfully');
    }

    public function logout($user)
    {
        $user->currentAccessToken()->delete();

        if (request()->filled('fcm_token')) {
            UserFcmToken::where('user_id', $user->id)
                ->where('fcm_token', request('fcm_token'))
                ->delete();
        }

        return __('logout_successfully');
    }
}
