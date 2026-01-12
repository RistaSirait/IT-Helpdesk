<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('laporans', function (Blueprint $table) {
        $table->id(); // Ini akan jadi No Tiket (SAP00001, dst)
        $table->string('nama');
        $table->string('bagian_unit'); // Ini untuk kolom 'Lokasi'
        $table->string('topik_bantuan');
        $table->text('deskripsi');
        $table->string('status')->default('Belum Selesai'); // Default status
        $table->timestamps(); // Ini untuk 'Tanggal'
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
