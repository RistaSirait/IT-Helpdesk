<?php

namespace App\Exports;

use App\Models\Bantuan; // Menggunakan model Bantuan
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
        // Mengambil semua data dari tabel bantuans
        return Bantuan::all();
    }

    /**
     * Mengatur Header (Judul Kolom) di Excel
     */
    public function headings(): array
    {
        return [
            'No Tiket',
            'Bagian/Unit',
            'Nama',
            'Email',
            'No. HP',
            'Topik',
            'Deskripsi',
            'Status',
            'Tanggal Masuk',
        ];
    }

    /**
     * Memetakan data dari database ke kolom Excel
     * @param mixed $bantuan
     */
    public function map($bantuan): array
{
    return [
        $bantuan->ticket_number,
        $bantuan->unit->name ?? 'Unit Tidak Ditemukan',   // Mengambil kolom 'name' dari tabel units
        $bantuan->nama,
        $bantuan->email,
        $bantuan->no_hp,
        $bantuan->topic->name ?? 'Topik Tidak Ditemukan', // Mengambil kolom 'name' dari tabel topics
        $bantuan->deskripsi,
        $bantuan->status ?? 'Belum Selesai',
        $bantuan->created_at ? $bantuan->created_at->format('d/m/Y H:i') : '-',
    ];
}
}