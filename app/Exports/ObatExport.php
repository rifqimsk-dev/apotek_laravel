<?php

namespace App\Exports;

use App\Models\Obat;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ObatExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Obat::select('no_batch','nama','harga','harga_ppn','harga_medis','harga_eceran','stok','merk','jenis','expired')->get();
    }

    public function headings(): array
    {
        return [
            'No Batch',
            'Nama',
            'Harga',
            'Harga PPN',
            'Harga Medis',
            'Harga Eceran',
            'Stok',
            'Merk',
            'Jenis',
            'Expired'
        ];
    }
}
