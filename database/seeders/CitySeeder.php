<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'BTN')->firstOrFail();

        City::create(['province_id' => $province->id, 'code' => '36.71', 'name' => 'Kota Tangerang']);
        City::create(['province_id' => $province->id, 'code' => '36.72', 'name' => 'Kota Cilegon']);
        City::create(['province_id' => $province->id, 'code' => '36.73', 'name' => 'Kota Serang']);
        City::create(['province_id' => $province->id, 'code' => '36.74', 'name' => 'Kota Tangerang Selatan']);
    }
}