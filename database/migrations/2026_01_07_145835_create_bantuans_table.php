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
    Schema::create('bantuans', function (Blueprint $table) {
        $table->id();
        $table->string('ticket_number')->unique(); // TAMBAHKAN BARIS INI
        $table->string('bagian_unit');
        $table->string('nama');
        $table->string('email');
        $table->string('no_hp')->nullable();
        $table->string('topik_bantuan');
        $table->string('deskripsi');
        $table->longText('penjelasan')->nullable();
        $table->string('status')->default('Belum Selesai');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bantuans');
    }
};
