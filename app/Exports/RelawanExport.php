<?php

namespace App\Exports;

use App\Models\Relawan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RelawanExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        // Ambil semua relawan beserta relasi user & wilayah
        return Relawan::with(['province', 'city', 'district', 'village', 'user'])
            ->get()
            ->map(function($relawan) {
                return [
                    'Email' => $relawan->user->email ?? '',
                    'Password' => $relawan->user->plain_password ?? '',
                ];
            });
    }

    public function headings(): array
    {
        return ['Email','Password'];
    }
}
