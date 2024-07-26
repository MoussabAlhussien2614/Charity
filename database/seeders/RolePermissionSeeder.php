<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class  RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::create(['name' => 'admin']) ;
        $volunteer = Role::create(['name' => 'volunteer']);
        $p2p = Role::create(['name' => 'p2p']);

        $adminUser1 = User::factory()->create([
            'email'=> 'admin1@gmail.com',
            'password'=> bcrypt('12345678')
        ]);
        $adminUser2 = User::factory()->create([
            'email'=> 'admin2@gmail.com',
            'password'=> bcrypt('12345678')
        ]);
        $adminUser3 = User::factory()->create([
            'email'=> 'admin3@gmail.com',
            'password'=> bcrypt('12345678')
        ]);

        $adminUser1->assignRole($admin);
        $adminUser2->assignRole($admin);
        $adminUser3->assignRole($admin);

    }
}
