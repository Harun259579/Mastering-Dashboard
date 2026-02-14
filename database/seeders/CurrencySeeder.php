<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('currencies')->insert([
            ['name' => 'US Dollar', 'code' => 'USD'],
            ['name' => 'British Pound', 'code' => 'GBP'],
            ['name' => 'Euro', 'code' => 'EUR'],
            ['name' => 'Canadian Dollar', 'code' => 'CAD'],
            ['name' => 'South African Rand', 'code' => 'ZAR'],
            ['name' => 'Chinese Yuan', 'code' => 'CNY'],
            ['name' => 'Australian Dollar', 'code' => 'AUD'],
        ]);
    }
}
