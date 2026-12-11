<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            '18.71' => ['18.71.01' => 'Kedaton', '18.71.13' => 'Kemiling'],
            '18.72' => ['18.72.01' => 'Metro Pusat', '18.72.02' => 'Metro Utara'],
            '18.01' => ['18.01.04' => 'Natar', '18.01.06' => 'Kalianda'],
            '18.02' => ['18.02.01' => 'Kalirejo', '18.02.02' => 'Bangun Rejo'],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as $code => $name) {
                District::create(['city_id' => $city->id, 'code' => $code, 'name' => $name]);
            }
        }
    }
}
