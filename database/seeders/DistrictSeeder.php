<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\District;
use App\Models\City;
use Illuminate\Support\Facades\Http;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = City::where('province_id', 31)->get();

        foreach ($cities as $city) {

            $url = "https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$city->id}.json";

            $response = Http::get($url);

            if (!$response->successful()) {
                continue;
            }

            foreach ($response->json() as $district) {
                District::create([
                    'id'      => $district['id'],
                    'city_id' => $district['regency_id'],
                    'nama'    => $district['name'],
                ]);
            }
        }
    }
}
