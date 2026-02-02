<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    protected $fillable = ['nama_ruang', 'kode_ruang', 'keterangan'];

    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}
