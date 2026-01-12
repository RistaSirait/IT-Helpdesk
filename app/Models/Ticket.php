<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    // Field yang boleh diisi sesuai formulir di manual 
    protected $fillable = [
        'ticket_number', 
        'unit', 
        'user_name', 
        'user_email', 
        'user_phone', 
        'topic', 
        'description', 
        'explanation', 
        'status'
    ];

    /**
     * Logic Otomatisasi Nomor Tiket (Prefix SAP, IPS, OKP)
     */
    protected static function booted()
    {
        static::creating(function ($ticket) {
            // 1. Tentukan Prefix berdasarkan Topik Bantuan 
            $prefix = 'IPS'; // Default jika tidak terdeteksi
            
            $topicUpper = strtoupper($ticket->topic);
            
            if (str_contains($topicUpper, 'SAP')) {
                $prefix = 'SAP';
            } elseif (str_contains($topicUpper, 'OKP')) {
                $prefix = 'OKP';
            }

            // 2. Ambil urutan terakhir untuk prefix tersebut
            $latestTicket = self::where('ticket_number', 'like', $prefix . '%')
                                ->orderBy('id', 'desc')
                                ->first();

            if ($latestTicket) {
                // Ambil 5 angka terakhir, tambahkan 1
                $number = intval(substr($latestTicket->ticket_number, strlen($prefix))) + 1;
            } else {
                $number = 1;
            }

            // 3. Format akhir: PREFIX + 5 digit angka (Contoh: SAP00001) 
            $ticket->ticket_number = $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
        });
    }
}