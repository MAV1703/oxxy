<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class usersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert(['name'=>'Оксана', 'email'=>'fov14092013@yandex.ru', 'password'=>Hash::make('29032018Arbuz!'), 'status'=>'admin']);
    }
}
