<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
   
    protected $fillable = ['nama_jenis', 'harga_per_jam'];

    public function playstations()
    {
        return $this->hasMany(Playstation::class);
    }
}