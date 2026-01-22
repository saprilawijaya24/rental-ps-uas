<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'playstation_id', 'nama_pelanggan', 'waktu_mulai', 
        'waktu_selesai', 'durasi_jam', 'total_bayar', 'status_pembayaran'
    ];

    public function playstation()
    {
        return $this->belongsTo(Playstation::class);
    }
}
