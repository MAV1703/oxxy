<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['id' => 1, 'name' => 'Принят', 'color' => 'bg-gray-200 text-gray-700'],
            ['id' => 2, 'name' => 'Ожидает оплаты', 'color' => 'bg-yellow-100 text-yellow-700'],
            ['id' => 3, 'name' => 'В работе', 'color' => 'bg-pink-100 text-pink-700'],
            ['id' => 4, 'name' => 'Согласование заказа', 'color' => 'bg-blue-100 text-blue-700'],
            ['id' => 5, 'name' => 'Выполнен', 'color' => 'bg-green-100 text-green-700'],
        ];

        foreach ($statuses as $status) {
            DB::table('statuses')->updateOrInsert(['id' => $status['id']], $status);
        }
    }
}
