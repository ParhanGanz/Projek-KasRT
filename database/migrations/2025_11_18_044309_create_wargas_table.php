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
    Schema::create('wargas', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('keluarga_id');
        $table->string('nik')->unique();
        $table->string('nama');
        $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
        $table->date('tanggal_lahir');
        $table->string('status_dalam_keluarga'); // contoh: Ayah, Ibu, Anak
        $table->timestamps();

        $table->foreign('keluarga_id')
              ->references('id')
              ->on('keluargas')
              ->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wargas');
    }
};
