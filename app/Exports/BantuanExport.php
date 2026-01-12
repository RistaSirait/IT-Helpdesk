<?php

namespace App\Exports;

use App\Models\Bantuan;
use Maatwebsite\Excel\Concerns\FromCollection; 
use Maatwebsite\Excel\Concerns\WithHeadings;  
use Maatwebsite\Excel\Concerns\WithMapping;    

class BantuanExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Bantuan::all();
    }

    public function headings(): array
    {
        return [
            'No Tiket',
            'Bagian/Unit',
            'Nama',
            'Email',
            'Topik',
            'Deskripsi',
            'Status',
            'Tanggal Masuk',
        ];
    }

    public function map($laporan): array
    {
        return [
            'SAP' . str_pad($laporan->id, 5, '0', STR_PAD_LEFT), // Format: SAP00001
            $laporan->bagian_unit,
            $laporan->nama,
            $laporan->email,
            $laporan->topik_bantuan,
            $laporan->deskripsi,
            $laporan->status ?? 'Belum Selesai',
            $laporan->created_at->format('d/m/Y H:i'),
        ];
    }
}