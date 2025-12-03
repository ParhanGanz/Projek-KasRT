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
    Schema::create('iuran_types', function (Blueprint $table) {
        $table->id();
        $table->string('nama'); // contoh: Iuran Bulanan
        $table->integer('jumlah'); // nominal: contoh 50000
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iuran_types');
    }
};
