<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    // Beritahu Laravel bahwa primary key-nya adalah NIK, bukan 'id'
    protected $primaryKey = 'nik';
    
    // Beritahu bahwa primary key-nya bukan integer (string)
    protected $keyType = 'string';
    
    // Beritahu bahwa primary key tidak auto-increment
    public $incrementing = false;

    protected $fillable = [
        'nik', 'nama', 'ttl', 'jenis_kelamin', 'alamat', 
        'rt', 'rw', 'kelurahan_desa', 'kecamatan', 
        'agama', 'pekerjaan', 'foto_ktp'
    ];
}