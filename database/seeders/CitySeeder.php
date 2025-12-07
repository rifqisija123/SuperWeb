<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;
use Illuminate\Support\Facades\Http;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $url = "https://www.emsifa.com/api-wilayah-indonesia/api/regencies/31.json";

        $response = Http::get($url);

        if (!$response->successful()) {
            return;
        }

        foreach ($response->json() as $city) {
            City::create([
                'id'          => $city['id'],
                'province_id' => $city['province_id'],
                'nama'        => $city['name'],
            ]);
        }
    }
}
