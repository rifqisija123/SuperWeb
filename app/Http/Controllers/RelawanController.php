<?php

namespace App\Http\Controllers;

use App\Models\Koordinator;
use App\Models\Province;
use App\Models\Relawan;
use App\Models\User;
use App\Models\Ormas;
use App\Exports\KoordinatorExport;
use App\Exports\RelawanExport;
use App\Exports\RelawanDetailExport;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Flasher\Laravel\Facade\Flasher;

class RelawanController extends Controller
{

    public function index(Request $request)
    {
        $query = Relawan::with(['koordinator','province','city','district','village', 'ormas']);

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

        $relawans = $query->get();
        return view('relawan.index', compact('relawans'));
    }

    public function create()
    {
        return view('relawan.create', [
            'provinces'  => Province::all(),
            'cities'     => [],
            'districts'  => [],
            'villages'   => [],
            'ormas'      => Ormas::all(),
            'koordinators' => Koordinator::select('id', 'nama', 'tps')->get(),
        ]);
    }

    public function store(Request $request)
    {
        // 1. Validasi lengkap
        $request->validate([
            'koordinator_id' => 'required|exists:koordinators,id',
            'nama'           => 'required|string|max:255',
            'nik'            => 'required|digits:16|unique:relawans,nik',
            'no_hp'          => 'required|digits_between:10,13|unique:relawans,no_hp',
            'alamat'         => 'required|max:255',
            'tps'            => 'required|string|max:3',
            'province_id'    => 'required|exists:provinces,id',
            'city_id'        => 'required|exists:cities,id',
            'district_id'    => 'required|exists:districts,id',
            'village_id'     => 'required|exists:villages,id',
            'ormas_id'       => 'nullable|exists:ormas,id',

        ]);

        // 2. Generate email
        $email = 'relawan_' . Str::lower(Str::random(10)) . '@relawan.id';

        // 3. Generate password
        $passwordPlain = Str::random(8);
        $passwordHash = Hash::make($passwordPlain);

        // 4. Insert User
        $user = User::create([
            'name'     => $request->nama,
            'nik'      => $request->nik,
            'email'    => $email,
            'password' => $passwordHash,
            'plain_password' => $passwordPlain,
            'role'     => 'relawan',
            'status'   => 'inactive',
        ]);

        // 5. Insert Relawan
        Relawan::create([
            'koordinator_id' => $request->koordinator_id,
            'user_id'        => $user->id,
            'province_id'    => $request->province_id,
            'city_id'        => $request->city_id,
            'district_id'    => $request->district_id,
            'village_id'     => $request->village_id,
            'nama'           => $request->nama,
            'nik'            => $request->nik,
            'no_hp'          => $request->no_hp,
            'alamat'         => $request->alamat,
            'tps'            => $request->tps,
            'ormas_id'       => $request->ormas_id,
            'status'         => 'inactive',
        ]);

        Flasher::addSuccess("
        Relawan berhasil dibuat! <br><br>
        <b>Email:</b> {$email} <br>
        <b>Password:</b> {$passwordPlain}
        ");

        return back();
    }

    //     public function exportCsv()
    // {
    //     $email = session('login_email');
    //     $password = session('login_password');

    //     if (!$email || !$password) {
    //         return back()->with('error', 'Tidak ada data akun untuk diexport.');
    //     }

    //     $filename = 'akun_relawan_' . now()->format('Ymd_His') . '.csv';

    //     $headers = [
    //         'Content-Type' => 'text/csv',
    //         'Content-Disposition' => "attachment; filename=\"$filename\"",
    //     ];

    //     $callback = function () use ($email, $password) {
    //         $file = fopen('php://output', 'w');

    //         fputcsv($file, ['Email', 'Password']);
    //         fputcsv($file, [$email, $password]);

    //         fclose($file);
    //     };

    //     return response()->stream($callback, 200, $headers);
    // }


    public function detail($id)
    {
        $relawan = Relawan::with([
            'province', 'city', 'district', 'village', 'user'
        ])->findOrFail($id);

        return view('relawan.detail', compact('relawan'));
    }

    public function exportXlsx()
    {
        $fileName = 'relawan_accounts_' . date('Ymd_His') . '.xlsx';
        return Excel::download(new RelawanExport, $fileName);
    }

    public function exportDetailXlsx($id)
    {
        $relawan = Relawan::findOrFail($id);
        $fileName = 'relawan_account_' . str_replace(' ', '_', strtolower($relawan->nama)) . '_' . date('Ymd_His') . '.xlsx';
        return Excel::download(new RelawanDetailExport($id), $fileName);
    }

}
