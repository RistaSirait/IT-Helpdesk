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
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        $table->string('ticket_number')->unique(); // Contoh: SAP00003 [cite: 233]
        $table->string('unit'); // Unit Usaha atau Bagian [cite: 44, 82]
        $table->string('user_name'); // Nama Lengkap [cite: 9, 17]
        $table->string('user_email'); // Email anda [cite: 29]
        $table->string('user_phone'); // Nomor HP [cite: 30]
        $table->string('topic'); // Topik Bantuan [cite: 60, 102]
        $table->string('description'); // Deskripsi umum masalah [cite: 22, 93]
        $table->longText('explanation')->nullable(); // Penjelasan Lengkap (Editor) [cite: 24, 118]
        $table->enum('status', ['Belum Selesai', 'Sudah Dikerjakan', 'Selesai'])->default('Belum Selesai'); // [cite: 211]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
