<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bantuan extends Model
{
    protected $table = 'bantuans';

    protected $fillable = [
        'ticket_number',
        'bagian_unit',  // Ini berisi ID Unit
        'topik_bantuan', // Ini berisi ID Topik
        'nama',
        'email',
        'no_hp',
        'deskripsi',
        'penjelasan',
        'status',
    ];

    // Relasi ke tabel units
    public function unit(): BelongsTo
    {
        // 'bagian_unit' adalah nama kolom foreign key di tabel bantuans
        return $this->belongsTo(Unit::class, 'bagian_unit');
    }

    // Relasi ke tabel topics
    public function topic(): BelongsTo
    {
        // 'topik_bantuan' adalah nama kolom foreign key di tabel bantuans
        return $this->belongsTo(Topic::class, 'topik_bantuan');
    }
}