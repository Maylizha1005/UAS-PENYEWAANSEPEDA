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
        Schema::create('penyewaan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 20)->unique();
            $table->foreignId('sepeda_id')->constrained('sepeda')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal_sewa');
            $table->time('jam_sewa');
            $table->integer('durasi_jam');
            $table->date('tanggal_kembali')->nullable();
            $table->time('jam_kembali')->nullable();
            $table->decimal('total_bayar', 10, 2)->nullable();
            $table->enum('status', ['sewa', 'kembali'])->default('sewa');
            $table->decimal('denda', 10, 2)->default(0);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyewaan');
    }
};
