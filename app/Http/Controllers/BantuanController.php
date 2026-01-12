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
        $query = Bantuan::latest();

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
    // 1. Validasi tetap sama
    $request->validate([
        'email' => 'required|email',
        'nama' => 'required',
        'bagian_unit' => 'required|exists:units,id',
        'topik_bantuan' => 'required|exists:topics,id',
    ]);

    // 2. Logic upload file tetap sama
    $filePaths = [];
    if ($request->hasFile('attachment')) {
        foreach ($request->file('attachment') as $file) {
            $path = $file->store('attachments', 'public');
            $filePaths[] = $path;
        }
    }

    // 3. SIMPAN KE MODEL TICKET (Bukan Bantuan)
    Ticket::create([
        'ticket_number' => 'SAP' . str_pad(Ticket::count() + 1, 5, '0', STR_PAD_LEFT), // Generate no tiket otomatis
        'unit_id'       => $request->bagian_unit,
        'topic_id'      => $request->topik_bantuan,
        'user_name'     => $request->nama,
        'user_email'    => $request->email,
        'user_phone'    => $request->no_hp,
        'description'   => $request->deskripsi,
        'status'        => 'Belum Selesai',
    ]);

    return back()->with('success', 'Permintaan terkirim!');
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
}