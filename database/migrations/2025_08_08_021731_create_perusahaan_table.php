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
        Schema::create('perusahaan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan');   // Nama perusahaan
            $table->string('alamat');            // Alamat
            $table->string('kelurahan')->nullable();  // Boleh kosong
            $table->string('kecamatan')->nullable();  // Boleh kosong
            $table->string('sektor_usaha')->nullable();
            $table->string('status_perusahaan')->default('Aktif');
            $table->integer('jml_pria')->default(0);
            $table->integer('jml_wanita')->default(0);
            $table->timestamps();                // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perusahaan');
    }
};
