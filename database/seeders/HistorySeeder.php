<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HistorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'body' => 'حملة طبية مجانية',
                'date' => '2024',
                'image' => 'https://images.unsplash.com/photo-1550831107-1553da8c8464',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'body' => 'إنشاء مساحة تشاركية',
                'date' => '2024',
                'image' => 'https://plus.unsplash.com/premium_photo-1661329859712-76d8a4500fdb?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'body' => 'توزيع مساعدات غذائية على العائلات المحتاجة',
                'date' => '2024',
                'image' => 'https://plus.unsplash.com/premium_photo-1683140538884-07fb31428ca6?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'body' => 'مساعدة في بناء بيوت مؤقتة للمتضررين من الزلزال',
                'date' => '2023',
                'image' => 'https://plus.unsplash.com/premium_photo-1695914233513-6f9ca230abdb?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'body' => 'بناء مدرسة جديدة في قرية نائية',
                'date' => '2023',
                'image' => 'https://images.unsplash.com/photo-1714466686999-9c75d128c176?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8YnVpbGRpbmclMjBhJTIwc2Nob29sJTIwaW4lMjBhJTIwdmlsbGFnZXxlbnwwfHwwfHx8MA%3D%3D',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'body' => 'حملة توعية حول النظافة الشخصية',
                'date' => '2023',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTX8bPmu0MgvFypV-bqOHP4aVUg0GGbFKBRNA&s',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'body' => 'ترميم دار الأيتام',
                'date' => '2022',
                'image' => 'https://plus.unsplash.com/premium_photo-1663089526462-3aa37ca1e903?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8b3JwaGFuc3xlbnwwfHwwfHx8MA%3D%3D',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'body' => 'توزيع كتب على المدارس المحلية',
                'date' => '2022',
                'image' => 'https://plus.unsplash.com/premium_photo-1687128298222-58bbeb8896b2?q=80&w=1374&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'body' => 'إقامة حدث لجمع التبرعات لدعم المشاريع المحلية',
                'date' => '2021',
                'image' => 'https://plus.unsplash.com/premium_photo-1664301488979-ce1230f43cd6?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTN8fERvbmF0aW9ufGVufDB8fDB8fHww',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'body' => 'إطلاق برنامج تمكين المرأة في المناطق الريفية',
                'date' => '2021',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR1C7XnNR7Kh9pcDLS_v1KNxWDk10EGeEJ8Kg&s',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'body' => 'حملة توعية حول النظافة الشخصية',
                'date' => '2020',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTX8bPmu0MgvFypV-bqOHP4aVUg0GGbFKBRNA&s',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'body' => 'حملة توزيع عبوات اكسجين للمتضررين من كوفيد-19',
                'date' => '2020',
                'image' => 'https://images.unsplash.com/photo-1627881960266-52ffbc47aaa9?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Q292aWQlMjAxOSUyMG94eWdlbnxlbnwwfHwwfHx8MA%3D%3D',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        
        

        DB::table('histories')->insert($data);
    }
}
