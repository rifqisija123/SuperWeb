<?php

namespace App\Imports;

use App\Models\City;
use App\Models\District;
use App\Models\Koordinator;
use App\Models\Province;
use App\Models\User;
use App\Models\Village;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class KoordinatorImport implements ToCollection, WithHeadingRow
{
    public $successCount = 0;
    public $failedRows = [];
    public $createdAccounts = [];

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            // Skip empty rows
            if (!isset($row['nama']) && !isset($row['nik'])) {
                continue;
            }

            // 1. Validation
            $validator = Validator::make($row->toArray(), [
                'nama' => 'required|string|max:255',
                'nik' => 'required|digits:16|unique:koordinators,nik',
                'no_hp' => 'required|digits_between:10,13|unique:koordinators,no_hp',
                'tps' => 'required|max:3',
                'alamat' => 'required|string|max:255',
                'province_id' => 'required', // We accept name here, so just required
                'city_id' => 'required',
                'district_id' => 'required',
                'village_id' => 'required',
            ]);

            if ($validator->fails()) {
                $this->failedRows[] = [
                    'row' => $index + 2, // +2 because Excel header is row 1, and index starts at 0
                    'nama' => $row['nama'] ?? 'Unknown',
                    'errors' => $validator->errors()->all()
                ];
                continue;
            }

            // 2. Resolve Locations (Fuzzy Matching)
            $province = $this->findLocation(Province::class, $row['province_id']);
            $city = $this->findLocation(City::class, $row['city_id'], 'province_id', $province ? $province->id : null);
            $district = $this->findLocation(District::class, $row['district_id'], 'city_id', $city ? $city->id : null);
            $village = $this->findLocation(Village::class, $row['village_id'], 'district_id', $district ? $district->id : null);

            $locationErrors = [];
            if (!$province) $locationErrors[] = "Provinsi '{$row['province_id']}' tidak ditemukan.";
            if ($province && !$city) $locationErrors[] = "Kota '{$row['city_id']}' tidak ditemukan di Provinsi '{$province->nama}'.";
            if ($city && !$district) $locationErrors[] = "Kecamatan '{$row['district_id']}' tidak ditemukan di Kota '{$city->nama}'.";
            if ($district && !$village) $locationErrors[] = "Desa/Kelurahan '{$row['village_id']}' tidak ditemukan di Kecamatan '{$district->nama}'.";

            if (!empty($locationErrors)) {
                $this->failedRows[] = [
                    'row' => $index + 2,
                    'nama' => $row['nama'],
                    'errors' => $locationErrors
                ];
                continue;
            }

            // 3. Create Account & Koordinator
            try {
                $nameClean = strtolower(str_replace(' ', '', $row['nama']));
                $email = $nameClean . rand(1000, 9999) . "@koordinator.com";
                $passwordPlain = Str::random(8);
                $passwordHash = Hash::make($passwordPlain);

                $user = User::create([
                    'name'     => $row['nama'],
                    'nik'      => $row['nik'],
                    'email'    => $email,
                    'password' => $passwordHash,
                    'plain_password' => $passwordPlain,
                    'role'     => 'koordinator',
                    'status'   => 'inactive',
                ]);

                Koordinator::create([
                    'user_id'     => $user->id,
                    'province_id' => $province->id,
                    'city_id'     => $city->id,
                    'district_id' => $district->id,
                    'village_id'  => $village->id,
                    'nama'        => $row['nama'],
                    'nik'         => $row['nik'],
                    'no_hp'       => $row['no_hp'],
                    'alamat'      => $row['alamat'],
                    'tps'         => $row['tps'],
                    'status'      => 'inactive',
                ]);

                $this->createdAccounts[] = [
                    'nama' => $row['nama'],
                    'email' => $email,
                    'password' => $passwordPlain
                ];
                $this->successCount++;
            } catch (\Exception $e) {
                $this->failedRows[] = [
                    'row' => $index + 2,
                    'nama' => $row['nama'],
                    'errors' => ['Terjadi kesalahan sistem saat menyimpan data: ' . $e->getMessage()]
                ];
            }
        }
    }

    private function findLocation($modelClass, $inputName, $parentColumn = null, $parentId = null)
    {
        if (empty($inputName)) return null;

        $inputName = trim($inputName);

        // Handle specific shortenings requested by user
        $searchName = $inputName;
        $lowerInput = strtolower($inputName);

        if ($modelClass === City::class) {
            if (str_contains($lowerInput, 'jaktim')) $searchName = 'JAKARTA TIMUR';
            elseif (str_contains($lowerInput, 'jakbar')) $searchName = 'JAKARTA BARAT';
            elseif (str_contains($lowerInput, 'jaksel')) $searchName = 'JAKARTA SELATAN';
            elseif (str_contains($lowerInput, 'jakut')) $searchName = 'JAKARTA UTARA';
            elseif (str_contains($lowerInput, 'jakpus')) $searchName = 'JAKARTA PUSAT';
        }

        $query = $modelClass::query();

        if ($parentColumn && $parentId) {
            $query->where($parentColumn, $parentId);
        }

        // 1. Exact Match
        $result = (clone $query)->where('nama', $searchName)->first();
        if ($result) return $result;

        // 2. Like Match (start)
        $result = (clone $query)->where('nama', 'LIKE', $searchName . '%')->first();
        if ($result) return $result;

        // 3. Like Match (contains) - only if original input is long enough to avoid bad matches
        if (strlen($searchName) > 3) {
            $result = (clone $query)->where('nama', 'LIKE', '%' . $searchName . '%')->first();
            if ($result) return $result;
        }

        return null;
    }
}
