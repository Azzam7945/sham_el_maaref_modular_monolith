<?php

namespace Modules\Users\Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Users\App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Admin permissions
            // 'view users',
            // 'create users',
            // 'edit users',
            // 'delete users',
            // 'view students',
            // 'create students',
            // 'view teachers',
            // 'create teachers',
            // 'edit teachers',
            // 'delete teachers',

            //oragnize

            'create schedules',
            'view schedule day',
            'view my workday',
            'view student schedule',
            'view classroom',
            'assign classroom subjects',
            'view classroom subjects',
            'view classroom periods',



            'view subjects',
            'create subjects',
            'edit subjects',
            'delete subjects',

            // Teacher permissions
            'view schedules',
            'view assigned students',
            'update grades',
            'generate own reports',

            // Parent permissions
            'view own account',
            'edit own account',
            'view own children',
            'view child grades',
            'view child attendance',
            'view child schedule',

            // Student permissions
            'view own account',
            'edit own account',
            'view own schedule',
            'view own grades',
            'view own attendance',

            'view reports',
            'edit financial records',

            'manage department',
            'approve schedules',

            //بعد المقابلة

            //Admin

            'review purchase request',
            'view purchase request',
            'approve destruction request',


            //Warehouse Admin permissions

            'crud categories',
            'request to purchase',
            'crud items',
            'review purchase invoices',
            'view purchase invoices',
            'crud storage locations',
            'isuue items',
            'return items',
            'create destruction request',
            //Library Admin


            //Accountant

            'create purchase invoices',
            'view initial invoice',
            'create installments',
            'view student invoices',
            'view approved requests',



            //HR
            'crud job vacancy',
            'review job applications',
            'manage employees',
            'assign roles',
            'manage leave requests',
            'create leave request',
            'manage attendance',

            //studen and 2 role
            'view categories',

            //
            'process registration requests',
            'manage registration period',
            'create academic year',
            'create academic term',
            'create installment plan',
            'process student documents',
            'view student records',
            'view periods',
            'crud periods',
            'view subjects',
            'crud subjects',
            'crud sections',
            'transfer student section',
            'view active sections',
            'view active subjects',
            'view active periods',
            'view classroom teachers',
            'view my workday',
            'create actual attendance',

        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(
                [
                    'name' => $permissionName,
                    'guard_name' => 'web'
                ]
            );
        }

        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->syncPermissions($permissions);

        $mentorRole = Role::create(['name' => 'class_supervisor']);
        $mentorRole->givePermissionTo([
            'manage department',
            'approve schedules',


            //organize
            'create schedules',
            'view schedule day',
            'view classroom',
            'assign classroom subjects',
            'view classroom subjects',
            'view classroom periods',




            'create leave request',
            'view student records',

            'transfer student section',
            'view active sections',
            'view active subjects',
            'view active periods',
            'view classroom teachers',

        ]);
        $teacherRole = Role::create(['name' => 'teacher']);
        $teacherRole->givePermissionTo([
            //organize
            'view my workday',
            'view classroom',



            'view schedules',
            'view assigned students',
            'update grades',
            'generate own reports',
            'create leave request',
            'view classroom',



        ]);

        $parentRole = Role::create(['name' => 'parent']);
        $parentRole->givePermissionTo([

            //organize
            'view schedule day',
            'view student schedule',
            'view classroom',


            'view own children',
            'view child grades',
        ]);

        $studentRole = Role::create(['name' => 'student']);
        $studentRole->givePermissionTo([

            //organize
            'view schedule day',
            'view student schedule',
            'view classroom',




            'view categories',
        ]);

        // بعد المقابلة
        $warwhousAdminRole = Role::create(['name' => 'warehouse_admin']);
        $warwhousAdminRole->givePermissionTo([
            'crud categories',
            'view categories',
            'crud items',
            'request to purchase',
            'view purchase request',
            'view purchase invoices',
            'review purchase invoices',
            'crud storage locations',
            'isuue items',
            'return items',
            'create destruction request',
            'create leave request',
            'view classroom',

        ]);

        $libraryAdminRole = Role::create(['name' => 'librarian']);
        $libraryAdminRole->givePermissionTo([
            'crud categories',
            'view categories',
            'create leave request',
            'view classroom'

        ]);

        $accountantRole = Role::create(['name' => 'accountant']);
        $accountantRole->givePermissionTo([
            'view reports',
            'edit financial records',
            'create purchase invoices',
            'view purchase invoices',
            'view purchase request',
            'create leave request',
            'create installments',
            'view initial invoice',
            'view student records',
            'view student invoices',
            'view approved requests',

            //organize
            'view classroom'

        ]);

        $classSupervisorRole = Role::create(['name' => 'record_supervisor']);
        $classSupervisorRole->givePermissionTo([


            //organize
            'view classroom',

            'process registration requests',
            'create academic year',
            'create academic term',
            'create installment plan',
            'process student documents',
            'view student records',
            'crud sections',
            'view active sections',
            'manage registration period',
        ]);


        // 2. أضف الدور الجديد "مدير النقل"
        $transportManagerRole = Role::create(['name' => 'transport_manager']);
        $transportManagerRole->givePermissionTo([
            // 'crud transport routes',
            // 'view transport routes',
            // 'assign students to buses',
            // 'manage drivers',
            // 'manage vehicles',
            // 'track bus attendance',
            // 'create leave request',
            // 'view classroom', // اختياري مثل باقي الأدوار
        ]);

        // 3. أضف الدور الجديد "مشرف الباص"
        $busSupervisorRole = Role::create(['name' => 'bus_supervisor']);
        $busSupervisorRole->givePermissionTo([
            // 'view transport routes',
            // 'view assigned students bus',
            // 'track bus attendance',
            // 'create leave request',
            // 'view classroom',
        ]);


        $guestRole = Role::create(['name' => 'guest']);

        $guestRole->givePermissionTo([


            //organize
            'view classroom',


        ]);


        $adminUser = User::create([
            'first_name' => 'omar',
            'last_name' => 'sami',

            'email' => 'omar.dev@saham.com',
            'phone' => '0969616331',
            'username' => 'omar_admin',
            'password' => Hash::make('developer123'),
            'email_verified_at' => Carbon::now(),
            'image' => null,
            'birthday' => '1-1-1980',

        ]);

        $adminUser->assignRole($adminRole);
        $permissions = $adminRole->permissions()->pluck(column: 'name')->toArray();
        $adminUser->givePermissionTo($permissions);
    }
}
