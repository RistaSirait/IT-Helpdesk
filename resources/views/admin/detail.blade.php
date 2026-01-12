<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Permintaan Bantuan - PTPN IV</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen font-sans text-gray-800">

    <header class="bg-[#0F6D3B] text-white shadow-md px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="/images/logo-ptpn4.png" class="w-10 h-10 bg-white rounded-full p-1">
            <h1 class="font-bold uppercase tracking-tight text-sm sm:text-base">PT PERKEBUNAN NUSANTARA IV REG II</h1>
        </div>
        
        <div class="relative group">
            <button class="bg-[#F9BC0B] hover:bg-[#E5A800] text-black px-2 py-1 rounded-md transition duration-200 shadow-sm focus:outline-none">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>
            <div class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-xl hidden group-focus-within:block z-50">
                <a href="/" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 border-b">
                    <i class="fa-solid fa-rotate mr-2"></i> Switch ke User
                </a>
                <button onclick="window.print()" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 border-b">
                    <i class="fa-solid fa-file-export mr-2"></i> Export Data
                </button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                        <i class="fa-solid fa-right-from-bracket mr-2"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="py-10 px-4 flex justify-center">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl overflow-hidden border border-gray-200">
            <div class="bg-[#56C356] p-4 text-center text-white relative">
                <h2 class="font-bold text-lg">Detail Permintaan Bantuan</h2>
                <p class="text-xs opacity-90">No Tiket : SAP{{ str_pad($laporan->id, 5, '0', STR_PAD_LEFT) }}</p>
                <a href="{{ route('admin.dashboard') }}" class="absolute right-4 top-4 text-white hover:text-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>
            </div>

            <div class="p-0 text-sm">
                <table class="w-full border-collapse">
                    <tr class="border-b">
                        <td class="bg-[#56C356] text-white p-3 font-bold w-1/3">Lokasi</td>
                        <td class="p-3 text-gray-700">{{ $laporan->bagian_unit }}</td>
                    </tr>
                    <tr class="border-b">
                        <td class="bg-[#56C356] text-white p-3 font-bold">Email</td>
                        <td class="p-3 text-gray-700 italic underline">{{ $laporan->email }}</td>
                    </tr>
                    <tr class="border-b">
                        <td class="bg-[#56C356] text-white p-3 font-bold">Nama</td>
                        <td class="p-3 text-gray-700">{{ $laporan->nama }}</td>
                    </tr>
                    <tr class="border-b">
                        <td class="bg-[#56C356] text-white p-3 font-bold">No HP</td>
                        <td class="p-3 text-gray-700">{{ $laporan->no_hp }}</td>
                    </tr>
                    <tr class="border-b">
                        <td class="bg-[#56C356] text-white p-3 font-bold">Topik</td>
                        <td class="p-3 text-gray-700">{{ $laporan->topik_bantuan }}</td>
                    </tr>
                    <tr class="border-b">
                        <td class="bg-[#56C356] text-white p-3 font-bold">Deskripsi Singkat</td>
                        <td class="p-3 text-gray-700">{{ $laporan->deskripsi }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" class="p-4 bg-gray-50 prose prose-sm max-w-none">
                            <label class="block font-bold text-gray-600 mb-2 uppercase text-[10px]">Penjelasan Lengkap:</label>
                            <div class="bg-white border p-4 rounded-lg shadow-inner min-h-[150px]">
                                {!! $laporan->penjelasan !!}
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="p-4 bg-gray-50 flex flex-wrap gap-2 justify-end border-t">
                
                @php
                    $noTiket = 'SAP' . str_pad($laporan->id, 5, '0', STR_PAD_LEFT);
                    $subjek = rawurlencode("[IT Helpdesk PTPN IV] Update Tiket " . $noTiket);
                    $statusPesan = ($laporan->status == 'Selesai') ? 'telah selesai ditangani' : 'sedang dalam proses pengerjaan';
                    
                    $isiPesan = rawurlencode(
                        "Halo " . $laporan->nama . ",\n\n" .
                        "Kami menginformasikan bahwa permintaan bantuan Anda dengan nomor tiket " . $noTiket . " " . $statusPesan . ".\n\n" .
                        "Detail Masalah: " . $laporan->deskripsi . "\n\n" .
                        "Terma kasih atas kerja samanya.\n\n" .
                        "Salam,\n" .
                        "Tim IT PTPN IV REG II"
                    );
                @endphp

                <a href="mailto:{{ $laporan->email }}?subject={{ $subjek }}&body={{ $isiPesan }}" 
                   class="bg-[#00D028] hover:bg-[#00B020] text-white px-4 py-2 rounded-md text-xs font-bold transition flex items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-envelope"></i> Kirim Email Siap
                </a>

                @if($laporan->status == 'Belum Selesai' || $laporan->status == null)
                <form action="{{ route('admin.proses-status', $laporan->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-[#FF9800] text-white px-4 py-2 rounded-md text-xs font-bold transition hover:bg-[#F57C00]">
                        Proses Sekarang
                    </button>
                </form>
                @endif

                @if($laporan->status != 'Selesai')
                <form action="{{ route('admin.update-status', $laporan->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-[#1C69FF] text-white px-4 py-2 rounded-md text-xs font-bold transition hover:bg-[#0055FF]">
                        Tandai Selesai
                    </button>
                </form>
                @endif

                <a href="{{ route('admin.dashboard') }}" class="bg-white border border-gray-300 px-4 py-2 rounded-md text-xs font-bold text-gray-600">
                    Tutup
                </a>
            </div>
        </div>
    </main>

    <script>
        @if(session('status_updated'))
            Swal.fire({
                title: 'Oke',
                text: "{{ session('status_updated') }}",
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6'
            });
        @endif
    </script>
</body>
</html>