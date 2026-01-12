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
        $table->string('bagian_unit');
        $table->string('email');
        $table->string('nama');
        $table->string('no_hp')->nullable();
        $table->string('topik_bantuan');
        $table->string('deskripsi');
        $table->text('penjelasan')->nullable();
        $table->json('files')->nullable();
        $table->string('status')->default('Belum Selesai'); // Default agar muncul di dashboard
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
