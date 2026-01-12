<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PTPN IV</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
           <a href="{{ route('admin.export') }}" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 border-b flex items-center">
    <i class="fa-solid fa-file-excel mr-2 text-green-600"></i> Export Excel
</a>
            <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
        <i class="fa-solid fa-right-from-bracket mr-2"></i> Keluar
    </button>
</form>
        </div>
    </div>
</header>

<main class="max-w-7xl mx-auto p-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-[#4196D2] text-white p-6 rounded-xl shadow-md flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase mb-1">Semua Data</p>
                <p class="text-4xl font-extrabold">{{ $totalData }}</p>
            </div>
            <i class="fa-solid fa-database text-5xl opacity-20"></i>
        </div>
        <div class="bg-[#E95A68] text-white p-6 rounded-xl shadow-md flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase mb-1">Belum Selesai</p>
                <p class="text-4xl font-extrabold">{{ $belumSelesai }}</p>
            </div>
            <i class="fa-solid fa-clock text-5xl opacity-20"></i>
        </div>
        <div class="bg-[#F9BC0B] text-white p-6 rounded-xl shadow-md flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase mb-1">Selesai</p>
                <p class="text-4xl font-extrabold">{{ $selesai }}</p>
            </div>
            <i class="fa-solid fa-check-double text-5xl opacity-20"></i>
        </div>
    </div>

    <div class="mb-4 flex flex-wrap gap-3 items-center justify-between">
    <form action="{{ route('admin.dashboard') }}" method="GET" class="flex gap-2 w-full md:w-auto">
        <div class="relative w-full md:w-80">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="w-full border border-gray-300 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-1 focus:ring-green-500 outline-none"
                   placeholder="Cari Nama, Lokasi, atau No Tiket...">
        </div>
        <button type="submit" class="bg-[#0F6D3B] text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm hover:bg-[#0B5A30] transition">
            Cari
        </button>
        @if(request('search') || request('status'))
            <a href="{{ route('admin.dashboard') }}" class="bg-gray-200 text-gray-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-gray-300 transition">
                Reset
            </a>
        @endif
    </form>
</div>

<div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b border-gray-200 text-gray-600 text-xs uppercase font-bold">
                <tr>
                    <th class="p-4">No Tiket </th>
                    <th class="p-4">Bagian/Unit </th>
                    <th class="p-4">Nama </th>
                    <th class="p-4">Topik </th>
                    <th class="p-4">Deskripsi Singkat</th>
                    <th class="p-4">Status </th>
                    <th class="p-4 text-center">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($laporans as $laporan)
                <tr class="hover:bg-gray-50 transition cursor-pointer" onclick="window.location='/admin/detail/{{ $laporan->id }}'">
                    <td class="p-4 font-semibold text-gray-700">SAP{{ str_pad($laporan->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td class="p-4 text-gray-500">{{ $laporan->bagian_unit }}</td>
                    <td class="p-4">{{ $laporan->nama }}</td>
                    <td class="p-4 truncate max-w-[150px]">{{ $laporan->topik_bantuan }}</td>
                    <td class="p-4 truncate max-w-[150px] text-gray-400">{{ $laporan->deskripsi }}</td>
                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold 
                            {{ $laporan->status == 'Selesai' ? 'bg-green-100 text-green-700' : ($laporan->status == 'Sudah Dikerjakan' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700') }} uppercase">
                            {{ $laporan->status ?? 'Belum Selesai' }}
                        </span>
                    </td>
                    <td class="p-4 text-gray-400 text-center whitespace-nowrap">
                        {{ $laporan->created_at->translatedFormat('d M Y l H:i') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-10 text-center text-gray-400 italic">Data yang Anda cari tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-4">
        {{ $laporans->links('pagination::tailwind') }}
        
        <form action="{{ route('admin.dashboard') }}" method="GET">
            <select name="per_page" onchange="this.form.submit()" class="bg-white border border-gray-300 text-xs rounded px-2 py-1 outline-none">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 / page</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 / page</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 / page</option>
            </select>
        </form>
    </div>
</div>
        
        <div class="p-4 bg-gray-50 border-t border-gray-100 flex items-center justify-end">
    <div class="flex items-center gap-4">
        
        <div class="flex items-center gap-1">
            {{ $laporans->appends(['per_page' => request('per_page')])->links('pagination::tailwind') }}
        </div>
    </div>

</main>

</body>
</html>"
