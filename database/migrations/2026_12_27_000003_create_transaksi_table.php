<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('kasir_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal');
            $table->enum('jalur', ['aplikasi', 'langsung']);
            $table->unsignedInteger('total_bayar')->default(0);
            $table->unsignedInteger('uang_tunai')->default(0);
            $table->unsignedInteger('kembalian')->default(0);
            $table->enum('status', ['menunggu', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->timestamps();

            $table->index(['tanggal', 'status']);
            $table->index(['jalur', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
