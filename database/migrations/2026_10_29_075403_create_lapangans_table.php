<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('lapangan')) {
            Schema::create('lapangan', function (Blueprint $table) {
                $table->id('id_lapangan'); // Menyesuaikan primary key di phpMyAdmin
                $table->string('nama_lapangan');
                $table->string('jenis_permukaan');
                $table->string('ukuran');
                $table->string('status_lapangan');
                $table->string('gambar')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lapangans');
    }
};
