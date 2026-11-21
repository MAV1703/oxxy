<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class categoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([['name'=>'Разное'], ['name'=>'Профессиональные праздники'], ['name'=>'Малышам, крошкам'], ['name'=>'Пенсия'], ['name'=>'1 мая'], ['name'=>'Обложки книг'], ['name'=>'Новый год']]);
    }
}
