<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::create('pemasukans', function (Blueprint $table) {
        $table->id();
        $table->string('keterangan');      // contoh: Donasi warga
        $table->integer('jumlah');         // nominal
        $table->date('tanggal');           // tanggal pemasukan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemasukans');
    }
};
