<?php

namespace Modules\Users\App\Services;

use Illuminate\Support\Facades\Auth;

class ParentService{

    public function getParentChildren()
    {
        $user = Auth::user();

        $parent = $user->parent;

        if (!$parent) {
            throw new \Exception('هذا المستخدم ليس ولي أمر.');
        }

        return $parent->students()->with('user')->get();
    }


}