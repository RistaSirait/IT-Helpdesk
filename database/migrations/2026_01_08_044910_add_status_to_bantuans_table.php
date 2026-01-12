<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('bantuans', function (Blueprint $table) {
        // Menambahkan kolom status dengan nilai default 'Belum Selesai'
        $table->string('status')->default('Belum Selesai')->after('penjelasan');
    });
}

public function down(): void
{
    Schema::table('bantuans', function (Blueprint $table) {
        $table->dropColumn('status');
    });
}
    
};
