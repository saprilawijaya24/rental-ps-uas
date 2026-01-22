<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Playstation extends Model
{
    // Pastikan semua properti ini ada di DALAM kurung kurawal class
  protected $fillable = ['type_id', 'nama_unit', 'nomor_seri', 'status'];

    // Relasi ke tabel Jenis PS
    public function type()
    {
        return $this->belongsTo(Type::class);
    }
}