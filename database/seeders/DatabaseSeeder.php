<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        DB::table('transactions')->insert([
            [
                'type' => 'income',
                'amount' => 50000.00,
                'category' => 'Зарплата',
                'description' => 'Основная зарплата',
                'date' => '2024-01-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'expense',
                'amount' => 15000.00,
                'category' => 'Аренда',
                'description' => 'Оплата аренды квартиры',
                'date' => '2024-01-10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
