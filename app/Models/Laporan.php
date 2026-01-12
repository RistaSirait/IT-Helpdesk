<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $fillable = ['nama', 'bagian_unit', 'topik_bantuan', 'deskripsi', 'status'];
}
