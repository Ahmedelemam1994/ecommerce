<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // /** 
        //  * 1️⃣ إنشاء الصلاحيات العامة
        //  */
        // $permissions = [
        //     // صلاحيات الأدمن
        //     'manage users',
        //     'manage products',
        //     'manage orders',

        //     // صلاحيات المستخدم العادي
        //     'view products',
        //     'make orders',
        // ];

        // foreach ($permissions as $perm) {
        //     Permission::firstOrCreate(['name' => $perm]);
        // }

        // /** 
        //  * 2️⃣ إنشاء الأدوار
        //  */
        // $adminRole = Role::firstOrCreate(['name' => 'admin']);
        // $userRole  = Role::firstOrCreate(['name' => 'user']);

        // /** 
        //  * 3️⃣ ربط الصلاحيات بالأدوار
        //  */
        // $adminRole->syncPermissions(Permission::all());
        // $userRole->syncPermissions(['view products', 'make orders']);

        /** 
         * 4️⃣ إنشاء مستخدم الأدمن
         */
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole('admin');

        /** 
         * 5️⃣ إنشاء مستخدم عادي
         */
        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Regular User',
                'password' => Hash::make('password'),
            ]
        );
        $user->assignRole('user');

        /** 
         * ✅ إخراج نتيجة في التيرمنال
         */
        // $this->command->info('✅ Roles & Permissions created successfully.');
        $this->command->info('Admin: admin@example.com / password');
        $this->command->info('User : user@example.com / password');
    }
}
