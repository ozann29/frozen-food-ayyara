<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang', 20)->unique();
            $table->string('nama_barang', 120);
            $table->enum('kategori', ['Bakso', 'Nugget', 'Dimsum', 'Sosis', 'Lainnya'])->default('Lainnya');
            $table->unsignedInteger('harga');
            $table->integer('stok')->default(0);
            $table->string('satuan', 20)->default('pack');
            $table->string('gambar')->nullable();
            $table->boolean('is_terlaris')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
