<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class P_D_categorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'clothes',
            'medicine',
            'food',
            'Electrical Tools',
        ];


        foreach ($categories as $category) {
            DB::table('p_d_categories')->insert([
                'name' => $category
            ]);
        }
    }
}
