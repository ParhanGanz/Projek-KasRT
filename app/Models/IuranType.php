<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IuranType extends Model
{
    protected $fillable = ['nama', 'jumlah'];

   

    public function transaksi()
{
    return $this->hasMany(TransaksiIuran::class, 'iuran_type_id');
}

}
