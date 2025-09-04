<?php

namespace Modules\Users\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Users\App\Services\RoleService;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    protected $roleService;
    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }
    public function upgradeUserRole(Request $request, $userId)
    {
        $roleName = $request->input('role_name');

        try {
            $result = $this->roleService->assignRoleToUser($userId, $roleName);

            return $this->successResponse(['message' => 'User has been successfully upgraded'],$result, 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'User or role does not exist'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while upgrading the user.'], 500);
        }
    }

    public function index()
    {
        $roles =$this->roleService->getAllRoles();

        return $this->successResponse('Roles retrived successufly', $roles);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('users::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('users::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
