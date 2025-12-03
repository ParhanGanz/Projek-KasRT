<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    protected $fillable = [
        'keluarga_id',
        'nik',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'status_dalam_keluarga',
    ];

    public function keluarga()
    {
        return $this->belongsTo(Keluarga::class);
    }

    public function transaksi()
{
    return $this->hasMany(TransaksiIuran::class);
}

}
