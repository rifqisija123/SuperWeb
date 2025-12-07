<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Village;
use Illuminate\Support\Facades\Http;
use App\Models\District;

class VillageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $districts = District::all();

        foreach ($districts as $district) {

            $url = "https://www.emsifa.com/api-wilayah-indonesia/api/villages/{$district->id}.json";

            $response = Http::get($url);

            if (!$response->successful()) {
                continue;
            }

            foreach ($response->json() as $kel) {
                Village::create([
                    'id'          => $kel['id'],
                    'district_id' => $district->id,
                    'nama'        => $kel['name'],
                ]);
            }
        }
    }
}
