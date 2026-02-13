<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visit extends Model
{
    protected $fillable = [
        'visitor_nik', 
        'instansi', 
        'tujuan', 
        'check_in', 
        'check_out', 
        'user_id'
    ];

    /**
     * Relasi ke model Visitor (Satu kunjungan dimiliki oleh satu pengunjung)
     */
    public function visitor(): BelongsTo
    {
        // Kita spesifikasikan 'visitor_nik' sebagai foreign key 
        // dan 'nik' sebagai owner key di tabel visitors
        return $this->belongsTo(Visitor::class, 'visitor_nik', 'nik');
    }
} 