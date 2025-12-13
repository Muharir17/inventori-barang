<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemasok extends Model
{
    protected $table = 'pemasok';
    protected $fillable = [
        'nama_pemasok',
        'nama_kontak',
        'nomor_hp',
        'alamat',
    ];

    public function barangMasuk()
    {
        return $this->hasMany(BarangMasuk::class, 'pemasok_id');
    }
}
