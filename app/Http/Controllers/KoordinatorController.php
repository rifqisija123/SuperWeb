<?php

namespace App\Http\Controllers;

use App\Models\Province;
use App\Models\Koordinator;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Response;
use App\Exports\KoordinatorExport;
use App\Exports\KoordinatorDetailExport;
use Maatwebsite\Excel\Facades\Excel;
use Flasher\Laravel\Facade\Flasher;
use App\Imports\KoordinatorImport;

class KoordinatorController extends Controller
{
    public function index(Request $request)
    {
        $query = Koordinator::with(['province', 'city', 'district', 'village']);

        if ($request->nik) {
            $query->where('nik', 'like', '%' . $request->nik . '%');
        }

        if ($request->city_id) {
            $query->where('city_id', $request->city_id);
        }

        if ($request->district_id) {
            $query->where('district_id', $request->district_id);
        }

        if ($request->village_id) {
            $query->where('village_id', $request->village_id);
        }

        if ($request->tps) {
            $query->where('tps', 'like', '%' . $request->tps . '%');
        }

        $koordinators = $query->get();

        return view('koordinator.index', compact('koordinators'));
    }

    public function create()
    {
        return view('koordinator.create', [
            'provinces' => Province::all(),
            'cities' => [],
            'districts' => [],
            'villages' => [],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'       => 'required|string|max:255',
            'nik'        => 'required|digits:16|unique:koordinators,nik',
            'no_hp'      => 'required|digits_between:10,13|unique:koordinators,no_hp',
            'alamat'     => 'required|string|max:255',
            'tps'        => 'required|string|max:3',
            'province_id' => 'required|exists:provinces,id',
            'city_id'    => 'required|exists:cities,id',
            'district_id' => 'required|exists:districts,id',
            'village_id' => 'required|exists:villages,id',
        ], [
            'nama.required' => 'Nama wajib diisi',
            'nik.required' => 'NIK wajib diisi',
            'nik.unique' => 'NIK sudah terdaftar',
            'no_hp.required' => 'No HP wajib diisi',
            'alamat.required' => 'Alamat wajib diisi',
            'tps.required' => 'TPS wajib diisi',
            'province_id.required' => 'Provinsi wajib diisi',
            'city_id.required' => 'Kota wajib diisi',
            'district_id.required' => 'Kecamatan wajib diisi',
            'village_id.required' => 'Desa wajib diisi',
        ]);

        $nameClean = strtolower(str_replace(' ', '', $request->nama));

        $email = $nameClean . rand(1000, 9999) . "@koordinator.com";
        $passwordPlain = Str::random(8);
        $passwordHash = Hash::make($passwordPlain);

        $user = User::create([
            'name'     => $request->nama,
            'nik'      => $request->nik,
            'email'    => $email,
            'password' => $passwordHash,
            'plain_password' => $passwordPlain,
            'role'     => 'koordinator',
            'status'   => 'inactive',
        ]);

        Koordinator::create([
            'user_id'     => $user->id,
            'province_id' => $request->province_id,
            'city_id'     => $request->city_id,
            'district_id' => $request->district_id,
            'village_id'  => $request->village_id,
            'nama'        => $request->nama,
            'nik'         => $request->nik,
            'no_hp'       => $request->no_hp,
            'alamat'      => $request->alamat,
            'tps'         => $request->tps,
            'status'      => 'inactive',
        ]);

        Flasher::addSuccess("
        Koordinator berhasil dibuat! <br><br>
        <b>Email:</b> {$email} <br>
        <b>Password:</b> {$passwordPlain}
        ");

        return redirect()->route('koordinator.index');
    }

    public function detail($id)
    {
        $koordinator = Koordinator::with([
            'province',
            'city',
            'district',
            'village',
            'user'
        ])->findOrFail($id);

        return view('koordinator.detail', compact('koordinator'));
    }

    public function exportXlsx()
    {
        $fileName = 'koordinator_accounts_' . date('Ymd_His') . '.xlsx';
        return Excel::download(new KoordinatorExport, $fileName);
    }

    public function exportDetailXlsx($id)
    {
        $koordinator = Koordinator::findOrFail($id);
        $fileName = 'koordinator_account_' . str_replace(' ', '_', strtolower($koordinator->nama)) . '_' . date('Ymd_His') . '.xlsx';
        return Excel::download(new KoordinatorDetailExport($id), $fileName);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        $import = new KoordinatorImport();

        try {
            Excel::import($import, $request->file('file'));
        } catch (\Exception $e) {
            Flasher::addError('Terjadi kesalahan saat membaca file: ' . $e->getMessage());
            return back();
        }

        if ($import->successCount > 0) {
            $message = "<b>Berhasil import {$import->successCount} data koordinator.</b><br><br>";
            $message .= "Akun yang dibuat:<br><ul>";
            foreach ($import->createdAccounts as $account) {
                $message .= "<li>{$account['nama']} - Email: {$account['email']} <br>Password: {$account['password']}</li>";
            }
            $message .= "</ul>";
            Flasher::addSuccess($message);
        }

        if (count($import->failedRows) > 0) {
            $errorMessage = "<b>Gagal import " . count($import->failedRows) . " baris:</b><br><ul>";
            foreach ($import->failedRows as $fail) {
                $errorMessage .= "<li>Baris {$fail['row']} ({$fail['nama']}): " . implode(', ', $fail['errors']) . "</li>";
            }
            $errorMessage .= "</ul>";
            Flasher::addError($errorMessage);
        }

        return redirect()->route('koordinator.index');
    }
}
