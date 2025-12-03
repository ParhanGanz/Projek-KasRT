<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keluarga extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_kk',
        'kepala_keluarga',
        'alamat'
    ];

    // Relasi: 1 keluarga punya banyak warga
    public function wargas()
    {
        return $this->hasMany(Warga::class);
    }
}
