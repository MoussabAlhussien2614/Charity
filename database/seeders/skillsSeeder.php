<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class skillsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            'التصوير',
            'التفكير الابداعي',
            'ادخال البيانات',
            'التواصل',
            'التصميم',
            'التدريس',
            'كتابة محتوى',
            'مونتاج'
        ];


        foreach ($skills as $skill) {
            DB::table('skills')->insert([
                'skill' => $skill
            ]);
        }
    }
}
