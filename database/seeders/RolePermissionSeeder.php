<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'Dashboard' => ['view dashboard'],
            'User Management' => ['view user', 'create user', 'edit user', 'delete user'],
            'Role & Permission' => ['view role', 'create role', 'edit role', 'delete role'],
            'Course Management' => ['view course', 'create course', 'edit course', 'delete course'],
            'Batch Management' => ['view batch', 'create batch', 'edit batch', 'delete batch'],
            'Subject Management' => ['view subject', 'create subject', 'edit subject', 'delete subject'],
            'Admission Management' => ['view admission', 'create admission', 'edit admission', 'delete admission', 'approve admission', 'cancel admission'],
            'Order Management' => ['view order', 'create order', 'edit order', 'delete order', 'update order status'],
            'Book Order Management' => ['view book order', 'create book order', 'edit book order', 'delete book order'],
            'Handnote Management' => ['view handnote', 'create handnote', 'edit handnote', 'delete handnote'],
            'Handnote Book Management' => ['view handnote book', 'create handnote book', 'edit handnote book', 'delete handnote book'],
            'Video Lecture Management' => ['view video lecture', 'create video lecture', 'edit video lecture', 'delete video lecture'],
            'Video Lecture Order Management' => ['view video lecture order', 'create video lecture order'],
            'Library Management' => ['view library', 'create library', 'edit library', 'delete library'],
            'Routine Management' => ['view routine', 'create routine', 'edit routine', 'delete routine'],
            'Class Routine Management' => ['view class routine', 'create class routine', 'edit class routine', 'delete class routine'],
            'Material Management' => ['view material', 'create material', 'edit material', 'delete material'],
            'Video Management' => ['view video', 'create video', 'edit video', 'delete video'],
            'Resource Person Management' => ['view resource person', 'create resource person', 'edit resource person', 'delete resource person'],
            'Question Bank' => [
                'view question category',
                'create question category',
                'edit question category',
                'delete question category',
                'view question',
                'create question',
                'edit question',
                'delete question'
            ],
            'Service Management' => ['view service', 'create service', 'edit service', 'delete service'],
            'Service Request' => ['view service request', 'edit service request', 'delete service request'],
            'Free Resource' => ['view free resource', 'create free resource', 'edit free resource', 'delete free resource'],
            'Contact Message' => ['view contact message', 'delete contact message'],
            'Newsletter' => ['view newsletter', 'delete newsletter'],
            'Contact Management' => ['view contact', 'create contact', 'edit contact', 'delete contact'],
            'Settings' => [
                'view site setting',
                'edit site setting',
                'view charge setting',
                'edit charge setting',
                'view payment setting',
                'edit payment setting',
                'view sms setting',
                'edit sms setting',
                'view marquee setting',
                'edit marquee setting',
                'view social link',
                'edit social link',
                'view seo',
                'edit seo'
            ],
            'Page Management' => [
                'view home page',
                'edit home page',
                'view about page',
                'edit about page',
                'view page',
                'create page',
                'edit page',
                'delete page'
            ],
            'UI Components' => [
                'view slide',
                'create slide',
                'edit slide',
                'delete slide',
                'view advertisement',
                'create advertisement',
                'edit advertisement',
                'delete advertisement',
                'view marquee',
                'create marquee',
                'edit marquee',
                'delete marquee',
                'view navigation',
                'create navigation',
                'edit navigation',
                'delete navigation'
            ],
            'Reports' => ['view reports'],
        ];

        foreach ($permissions as $group => $perms) {
            foreach ($perms as $permission) {
                \Spatie\Permission\Models\Permission::updateOrCreate(
                    ['name' => $permission, 'guard_name' => 'web'],
                    ['group_name' => $group]
                );
            }
        }

        $superAdminRole = \Spatie\Permission\Models\Role::updateOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $allPermissions = \Spatie\Permission\Models\Permission::all();
        $superAdminRole->syncPermissions($allPermissions);

        // Assign Super Admin role to the first user if exists
        $user = \App\Models\User::where('role', 'admin')->first();
        if ($user) {
            $user->assignRole($superAdminRole);
        }
    }
}
