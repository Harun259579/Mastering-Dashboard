<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('providers')->insert([
            ['name' => 'Grey'],
            ['name' => 'Geegpay'],
            ['name' => 'Payoneer'],
            ['name' => 'Wise'],
            ['name' => 'Cleva'],
        ]);
    }
}
