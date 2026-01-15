<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bantuan;
use App\Models\Ticket;
use App\Exports\BantuanExport;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class BantuanController extends Controller
{
    // Halaman Dashboard Admin
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $query = Bantuan::with(['unit', 'topic'])->latest();

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%$search%")
                  ->orWhere('bagian_unit', 'like', "%$search%")
                  ->orWhere('topik_bantuan', 'like', "%$search%")
                  ->orWhere('id', 'like', "%$search%");
            });
        }

        $laporans = $query->paginate($perPage)->withQueryString();

        // Statistik
        $totalData = Bantuan::count();
        $belumSelesai = Bantuan::where('status', '!=', 'Selesai')->count();
        $selesai = Bantuan::where('status', 'Selesai')->count();

        return view('admin.dashboard', compact('laporans', 'totalData', 'belumSelesai', 'selesai'));
    }

    // Simpan data dari form user
public function store(Request $request)
{
    // 1. Validasi
    $request->validate([
        'email' => 'required|email',
        'nama' => 'required',
        'bagian_unit' => 'required',
        'topik_bantuan' => 'required',
        'penjelasan' => 'nullable',
    ]);

    // 2. Simpan data ke tabel bantuans
    Bantuan::create([
        // Pastikan nama kolom di kiri (database) sama dengan di Model $fillable
        'ticket_number' => 'SAP' . str_pad(Bantuan::count() + 1, 5, '0', STR_PAD_LEFT),
        'bagian_unit'   => $request->bagian_unit, // Sesuaikan dengan database (bukan unit_id)
        'topik_bantuan' => $request->topik_bantuan, // Sesuaikan dengan database (bukan topic_id)
        'nama'          => $request->nama,        // Sesuaikan dengan database (bukan user_name)
        'email'         => $request->email,       // Sesuaikan dengan database (bukan user_email)
        'no_hp'         => $request->no_hp,       // Sesuaikan dengan database (bukan user_phone)
        'deskripsi'     => $request->deskripsi,
        'penjelasan'    => $request->penjelasan,
        'status'        => 'Belum Selesai',
    ]);

    return back()->with([
        'success' => true,
        'email' => $request->email
    ]);
}
    public function show($id)
    {
        $laporan = Bantuan::findOrFail($id);
        return view('admin.detail', compact('laporan'));
    }

    public function prosesStatus($id)
    {
        $laporan = Bantuan::findOrFail($id);
        $laporan->status = 'Sudah Dikerjakan';
        $laporan->save();
        return back()->with('status_updated', 'Laporan Berhasil Diproses');
    }

    public function updateStatus($id)
    {
        $laporan = Bantuan::findOrFail($id);
        $laporan->status = 'Selesai';
        $laporan->save();
        return back()->with('status_updated', 'Pekerjaan Telah Ditandai Selesai');
    }

    public function export() 
{
    return Excel::download(new BantuanExport, 'laporan-bantuan-' . date('Y-m-d') . '.xlsx');
}
// app/Http/Controllers/BantuanController.php
public function create()
{
    // Mengambil data unit dan dikelompokkan berdasarkan kategori
    $units = \App\Models\Unit::all()->groupBy('category');
    
    // Mengambil data topik dari database
    $topics = \App\Models\Topic::all(); 

    // Pastikan view yang dipanggil adalah 'welcome'
    return view('welcome', compact('units', 'topics'));
}
public function uploadImage(Request $request)
{
    if ($request->hasFile('file')) {
        // 1. Simpan gambar ke folder 'public/uploads'
        $path = $request->file('file')->store('uploads', 'public');

        // 2. Froala WAJIB menerima link dalam format JSON seperti ini:
        return response()->json([
            'link' => asset('storage/' . $path)
        ]);
    }

    return response()->json(['error' => 'File tidak ditemukan'], 400);
}
}