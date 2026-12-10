<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    
    public function run(): void
    {
        $province = Province::where('code', 'LAMPUNG')->firstOrFail();

        City::create(['province_id' => $province->id, 'code' => '18.71', 'name' => 'Kota Bandar Lampung']);
        City::create(['province_id' => $province->id, 'code' => '18.72', 'name' => 'Kota Metro']);
        City::create(['province_id' => $province->id, 'code' => '18.01', 'name' => 'Kabupaten Lampung Selatan']);
        City::create(['province_id' => $province->id, 'code' => '18.02', 'name' => 'Kabupaten Lampung Tengah']);
    }
}
