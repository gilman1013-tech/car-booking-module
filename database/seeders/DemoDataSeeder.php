<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('car_bookings')->truncate();
        DB::table('cars')->truncate();
        DB::table('drivers')->truncate();
        DB::table('car_models')->truncate();
        DB::table('comfort_categories')->truncate();
        DB::table('positions')->truncate();
        DB::table('position_allowed_categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');


        $category1 = DB::table('comfort_categories')->insertGetId([
            'name' => 'Первая',
            'rank' => 1
        ]);
        $category2 = DB::table('comfort_categories')->insertGetId([
            'name' => 'Вторая',
            'rank' => 2
        ]);
        $category3 = DB::table('comfort_categories')->insertGetId([
            'name' => 'Третья',
            'rank' => 3
        ]);


        $manager = DB::table('positions')->insertGetId(['name' => 'Менеджер']);
        $director = DB::table('positions')->insertGetId(['name' => 'Директор']);


        DB::table('position_allowed_categories')->insert([
            ['position_id' => $manager, 'category_id' => $category1],
            ['position_id' => $manager, 'category_id' => $category2],
            ['position_id' => $director, 'category_id' => $category3],
        ]);


        $driver1 = DB::table('drivers')->insertGetId([
            'full_name' => 'Иван Петров',
            'phone' => '+7 (900) 123-45-67'
        ]);
        $driver2 = DB::table('drivers')->insertGetId([
            'full_name' => 'Сергей Смирнов',
            'phone' => '+7 (901) 555-77-88'
        ]);


        $bmw = DB::table('car_models')->insertGetId([
            'brand' => 'BMW',
            'model' => 'X5',
            'comfort_category_id' => $category3
        ]);
        $kia = DB::table('car_models')->insertGetId([
            'brand' => 'Kia',
            'model' => 'Rio',
            'comfort_category_id' => $category1
        ]);


        DB::table('cars')->insert([
            [
                'model_id' => $bmw,
                'driver_id' => $driver1,
                'plate_number' => 'А001АА123',
                'vin' => 'VIN0001',
                'is_active' => true
            ],
            [
                'model_id' => $kia,
                'driver_id' => $driver2,
                'plate_number' => 'В777ВВ456',
                'vin' => 'VIN0002',
                'is_active' => true
            ],
        ]);
    }
}
