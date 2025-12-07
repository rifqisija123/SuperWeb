<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Province;

class KunjunganController extends Controller
{
    public function create()
    {
        return view('kunjungan.create', [
            'provinces' => Province::all(),
            'cities' => [],
            'districts' => [],
            'villages' => [],
        ]);
    }
}
