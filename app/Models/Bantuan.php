<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bantuan extends Model
{
    use HasFactory;

    protected $table = 'bantuans';

    protected $fillable = [
        'bagian_unit',
        'email',
        'nama',
        'no_hp',
        'topik_bantuan',
        'deskripsi',
        'penjelasan',
        'files',
        'status',
    ];
}