<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PasienTemplateExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return collect([]);
    }

    public function headings(): array
    {
        return [
            'id',
            'no_rm',
            'nama',
            'umur',
            'tanggal_lahir',
            'jenis_kelamin',
            'penyakit',
            'diet',
            'alergi',
            'kalori',
            'protein',
            'lemak',
            'karbo',
            'gula',
            'natrium',
            'serat',
        ];
    }
}
