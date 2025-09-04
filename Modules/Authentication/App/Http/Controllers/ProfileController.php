<?php

namespace Modules\Authentication\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Authentication\App\Services\ProfileService;
use Modules\Users\App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;


class ProfileController extends Controller
{

    protected ProfileService $profileService;

    public function __construct(ProfileService $profileService)
    {
        $this->profileService = $profileService;
    }

    public function show()
    {
        try {
            $user = $this->profileService->getProfile();

            return $this->successResponse(
                'data_reterived_successfully',
                new UserResource($user)
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                $e->getMessage()
            );
        }
    }

    public function update(Request $request)
    {

        try {
            $validated = $request->validate([
                'first_name' => 'sometimes|string|max:255',
                'last_name' => 'sometimes|string|max:255',
                'email' => 'sometimes|email|max:255|unique:users,email',
                'phone' => 'sometimes|string|min:10|max:10|unique:users,phone',
                'birthday' => 'sometimes|string',
                'image' => 'nullable|mimes:jpeg,jpg,png,gif,svg|max:2048',
            ]);

            $user = $this->profileService->updateProfile($validated);

            return $this->successResponse(
                'updated_successfully',
                new UserResource($user)
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                $e->getMessage()
            );
        }
    }

    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse( 'Data verification failed',
              $validator->errors());
        }

        try {
            $this->profileService->updatePassword(
                $request->input('old_password'),
                $request->input('new_password')
            );

            return $this->successResponse('updated_successfully');
        } catch (\Exception $e) {
            return $this->errorResponse(
                $e->getMessage()
            );
        }
    }
}
