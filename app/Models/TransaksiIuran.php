<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiIuran extends Model
{
    protected $table = 'transaksi_iuran';

    protected $fillable = [
        'warga_id',
        'iuran_type_id',
        'bulan',
        'tahun',
        'jumlah',
    ];

    public function warga()
    {
        return $this->belongsTo(Warga::class);
    }

    public function iuran()
    {
        return $this->belongsTo(IuranType::class, 'iuran_type_id');
    }
}
