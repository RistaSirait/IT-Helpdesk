<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        // 1. Ambil input pencarian dan limit pagination
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        // 2. Query dasar
        $query = Laporan::query();

        // 3. Logika Pencarian (Nama, Lokasi, No Tiket)
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('bagian_unit', 'like', "%{$search}%")
                  // Mencari ID (karena No Tiket SAP00001 diambil dari ID)
                  ->orWhere('id', 'like', "%" . str_replace('SAP', '', $search) . "%");
            });
        }

        // 4. Hitung Statistik (Untuk Box Card di Atas)
        $totalData = Laporan::count();
        $belumSelesai = Laporan::where('status', '!=', 'Selesai')->count();
        $selesai = Laporan::where('status', 'Selesai')->count();

        // 5. Ambil data dengan pagination
        $laporans = $query->latest()->paginate($perPage)->withQueryString();

        return view('admin.dashboard', compact(
            'laporans', 
            'totalData', 
            'belumSelesai', 
            'selesai'
        ));
    }

    public function exportExcel()
    {
        return Excel::download(new LaporanExport, 'laporan-helpdesk.xlsx');
    }

    public function detail($id)
    {
        $laporan = Laporan::findOrFail($id);
        return view('admin.detail', compact('laporan'));
    }
}