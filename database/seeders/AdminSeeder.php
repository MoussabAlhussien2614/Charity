<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'email' => 'Admin1@tasharok.com',
            'password' => Hash::make('tasharok!@#$%^&*()')
        ]);

        $admin = Admin::create([
            'user_id' => $user->id,
            'user_name' => 'admin1'
        ]);

        $role = Role::query()->where('name' , 'admin')->first();
        $user -> assignRole($role);
        $user->load('roles');

    }
}
