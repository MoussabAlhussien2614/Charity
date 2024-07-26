<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            'المرجة', 'الحميدية', 'الميدان', 'الشاغور', 'البرامكة',
            'ركن الدين', 'الصالحية', 'المزة', 'المالكي', 'كفرسوسة',
            'جرمانا', 'جوبر', 'القابون', 'برزة', 'ساحة الأمويين',
            'باب توما', 'القصاع', 'باب شرقي', 'المهاجرين', 'العدوي',
            'عش الورور', 'الربوة', 'الزاهرة', 'القدم', 'السبع بحرات',
            'اليرموك', 'المزرعة', 'مساكن برزة', 'الحجر الأسود',
            'السيدة زينب', 'جرمانا الجديدة', 'صحنايا', 'داريا',
            'معضمية الشام', 'القصور', 'أبو رمانة', 'الشيخ محي الدين',
            'التجارة', 'الجسر الأبيض', 'ساحة المرجة'
        ];

        foreach ($regions as $region) {
            DB::table('addresses')->insert([
                'address' => $region
            ]);
        }
    }
}
