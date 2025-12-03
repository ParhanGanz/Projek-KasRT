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
    Schema::create('transaksi_iuran', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('warga_id');
        $table->unsignedBigInteger('iuran_type_id'); // sesuai nama tabel iuran_types
        $table->string('bulan');
        $table->string('tahun');
        $table->integer('jumlah');
        $table->timestamps();

        $table->foreign('warga_id')
              ->references('id')
              ->on('wargas')
              ->onDelete('cascade');

        $table->foreign('iuran_type_id')
              ->references('id')
              ->on('iuran_types')
              ->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_iuran');
    }
};
