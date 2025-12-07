<?php

namespace App\Exports;

use App\Models\Koordinator;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KoordinatorExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        // Ambil semua koordinator beserta relasi user & wilayah
        return Koordinator::with(['province', 'city', 'district', 'village', 'user'])
            ->get()
            ->map(function($koor) {
                return [
                    'Email' => $koor->user->email ?? '',
                    'Password' => $koor->user->plain_password ?? '',
                ];
            });
    }

    public function headings(): array
    {
        return ['Email','Password'];
    }
}
