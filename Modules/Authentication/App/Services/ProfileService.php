<?php

namespace Modules\Authentication\App\Services;

use App\Helpers\FileHelper;
use Exception;
use Illuminate\Support\Facades\Hash;

class ProfileService
{

    public function getProfile()
    {
        $user = auth()->user();
        if (!$user) {
            throw new \Exception('user_not_found');
        }
        return $user;
    }

    public function updateProfile(array $data)
    {
        $user = auth()->user();

        if (isset($data['phone'])) {
            $data['phone'] = convert_to_english($data['phone']);
        }
        if (!$user) {
            throw new \Exception('user_not_found');
        }
        $user->update([
            'first_name' => $data['first_name'] ?? $user->first_name,
            'last_name' => $data['last_name'] ?? $user->last_name,
            'email' => $data['email'] ?? $user->email,
            'phone' => $data['phone'] ?? $user->phone,
            'birthday' => $data['birthday'] ?? $user->birthday,
        ]);

        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            $newImagePath = FileHelper::update('users', $data['image'], $user->image);
            $user->update(['image' => $newImagePath]);
        }

        return $user->fresh();
    }

    public function updatePassword(string $oldPassword, string $newPassword)
    {
        $user = auth()->user();

        if (!$user) {
            throw new \Exception('user_not_found');
        }

        if (!Hash::check($oldPassword, $user->password)) {
            throw new \Exception("كلمة المرور الحالية غير صحيحة.");
        }

        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        return true;
    }
}
