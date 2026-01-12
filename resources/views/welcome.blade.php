<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulir Permintaan Bantuan - PTPN IV REG II</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/froala-editor@latest/css/froala_editor.pkgd.min.css" rel="stylesheet" type="text/css" />

    <style>
        .ptpn-green { background-color: #2d7a32; }
        .ptpn-light-bg { background-color: #f1f8f1; }
        .form-label { display: block; font-size: 0.85rem; font-weight: 600; color: #4b5563; margin-bottom: 0.4rem; }
        
        .select2-container--default .select2-selection--single {
            height: 42px !important; border: 1px solid #d1d5db !important; border-radius: 0.5rem !important;
            padding-top: 6px !important; background-color: #fdfdfd !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 40px !important; }
        
        .form-card { background: white; border-radius: 1rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }

        /* FIX: Memunculkan Tombol Insert Link yang hilang */
        .fr-popup .fr-command.fr-submit {
            color: #fff !important;
            background: #2d7a32 !important;
            margin: 10px 5px !important;
            padding: 5px 15px !important;
            display: inline-block !important;
            border-radius: 4px !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        .fr-popup input[type="text"] {
            border: 1px solid #d1d5db !important;
            padding: 8px !important;
            margin-bottom: 5px !important;
            border-radius: 4px !important;
        }
        .fr-popup { z-index: 9999 !important; }
    </style>
</head>
<body class="ptpn-light-bg min-h-screen font-sans">

    <header class="w-full ptpn-green text-white px-6 py-2 flex justify-between items-center shadow-md">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo-ptpn4.png') }}" alt="Logo PTPN4" class="h-10 w-auto">
            <span class="font-bold text-xs md:text-sm uppercase tracking-wide">PT PERKEBUNAN NUSANTARA IV REG II</span>
        </div>
        <a href="{{ route('login') }}" class="bg-[#ffc107] hover:bg-[#e0a800] text-black px-4 py-1.5 rounded-md text-xs font-bold flex items-center gap-2 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
            </svg>
            Masuk
        </a>
    </header>

    <main class="flex justify-center py-10 px-4">
        <div class="form-card w-full max-w-4xl border border-gray-100">
            <div class="p-8 text-center border-b border-gray-50 bg-white">
                <h1 class="text-[#2d7a32] font-bold text-xl">Formulir Permintaan Bantuan PTPN IV REG II</h1>
                <p class="text-gray-400 text-xs mt-1 italic">Silakan isi formulir berikut untuk mengajukan bantuan teknis</p>
            </div>

            <form action="{{ route('bantuan.store') }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-6">
                @csrf
                
                <div>
                    <label class="form-label">Bagian/Unit</label>
                    <select name="bagian_unit" class="searchable-select w-full" data-placeholder="Pilih lokasi">
                        <option></option>
                        <optgroup label="Kantor Direksi">
                            <option>Akuntansi dan Keuangan</option>
                            <option>Tanaman</option>
                            <option>SEVP Operation I</option>
                            <option>SEVP Operation II</option>
                            <option>SEVP BS</option>
                            <option>Teknik dan Pengolahan</option>
                            <option>Operasional Strategis</option>
                            <option>Pengadaan dan Teknologi Informasi</option>
                            <option>Sekretariat dan Hukum</option>
                            <option>SDM dan Sistem Manajemen</option>
                        </optgroup>
                        <optgroup label="Unit Usaha">
                            <option>UNIT USAHA PKS DOSIN</option>
                            <option>UNIT USAHA BAH JAMBI</option>
                            <option>UNIT USAHA MARIHAT</option>
                            <option>UNIT USAHA DOLOK ILIR</option>
                            <option>UNIT USAHA LARAS</option>
                            <option>UNIT USAHA DOLOK SINUMBAH</option>
                            <option>UNIT USAHA TONDUHAN</option>
                            <option>UNIT USAHA GUNUNG BAYU</option>
                        </optgroup>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="form-label">Email Aktif</label>
                        <input type="email" name="email" class="w-full border p-2.5 rounded-lg bg-[#fdfdfd]" placeholder="Isi Email anda" required>
                    </div>
                    <div>
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="w-full border p-2.5 rounded-lg bg-[#fdfdfd]" placeholder="Isi Nama Lengkap" required>
                    </div>
                </div>

                <div>
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="no_hp" class="w-full border p-2.5 rounded-lg bg-[#fdfdfd]" placeholder="Isi Nomor HP">
                </div>

                <div>
                    <label class="form-label">Topik Bantuan</label>
                    <select name="topik_bantuan" class="searchable-select w-full" data-placeholder="Pilih Topik">
                        <option></option>
                        <option>IPS / Aplikasi Tidak Dapat Diakses</option>
                        <option>IPS / Change Request</option>
                        <option>IPS / Kesalahan Sistem (Error/Bug)</option>
                        <option>IPS / Registrasi Tim HPS/Pengadaan</option>
                        <option>IPS / Permintaan User Baru</option>
                        <option>SAP / Change Request</option>
                        <option>SAP / Penambahan Otorisasi</option>
                        <option>Operasional Kantor Pusat/Gangguan Perangkat Kerja</option>
                        <option>Operasional Kantor Pusat/Instalasi Aplikasi</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Deskripsi Umum Masalah</label>
                    <input type="text" name="deskripsi" class="w-full border p-2.5 rounded-lg bg-[#fdfdfd]" placeholder="Deskripsi singkat">
                </div>

                <div>
                    <label class="form-label">Penjelasan Lengkap (Bisa dengan Foto)</label>
                    <textarea id="froala-editor" name="penjelasan"></textarea>
                </div>

                <div class="flex justify-end items-center gap-4 pt-6">
                    <button type="reset" class="px-6 py-2 text-sm font-semibold text-gray-500 bg-gray-100 hover:bg-gray-200 rounded-md">Reset</button>
                    <button type="submit" class="px-8 py-2 text-sm font-semibold text-white ptpn-green hover:bg-green-800 rounded-md shadow-lg transition-all">Kirim Permintaan</button>
                </div>
            </form>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/froala-editor@latest/js/froala_editor.pkgd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('.searchable-select').select2({ allowClear: true });

            // 1. Inisialisasi Froala dengan Toolbar Lengkap (Gambar 1)
            new FroalaEditor('#froala-editor', {
    placeholderText: 'Berikan Penjelasan lengkap bisa dengan foto...',
    
    // Konfigurasi Upload Gambar
    imageUploadURL: "{{ route('froala.upload') }}",
    imageUploadParams: {
        _token: "{{ csrf_token() }}" // Penting agar tidak terkena error 419
    },
    
    scrollableContainer: 'body',
    toolbarButtons: [
        ['bold', 'italic', 'underline', 'strikeThrough', 'subscript', 'superscript', 'fontFamily', 'fontSize', 'textColor', 'backgroundColor', 'inlineClass', 'inlineStyle', 'clearFormatting', 'align', 'formatOL', 'formatUL', 'outdent', 'indent', 'quote'],
        ['insertLink', 'insertImage', 'insertFile', 'insertVideo', 'insertTable', 'emoticons', 'specialCharacters', 'insertHR', 'undo', 'redo', 'selectAll', 'print', 'help', 'html']
    ]
});

            // 2. Logika Notifikasi Terkirim (Gambar 2)
            @if(session('success'))
                Swal.fire({
                    title: 'Terkirim',
                    text: 'Permintaanmu akan segera diproses. Tunggu info selanjutnya di {{ session("email") }}',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#2d7a32'
                });
            @endif
        });
    </script>
</body>
</html>