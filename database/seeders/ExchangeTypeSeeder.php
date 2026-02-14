<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExchangeTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('exchange_types')->insert([
            ['name' => 'CBN'],
            ['name' => 'Black Market'],
            ['name' => 'Fintech'],
        ]);
    }
}
