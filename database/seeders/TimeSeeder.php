<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TimeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $times = [
            'Morning',
            'Midday',
            'Evening'
        ];


        foreach ($times as $time) {
            DB::table('times')->insert([
                'time' => $time
            ]);
        }
    }
}
