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
        Schema::create('sepeda', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sepeda', 20)->unique();
            $table->foreignId('jenis_id')->constrained('jenis_sepeda')->onDelete('cascade');
            $table->string('merk', 50)->nullable();
            $table->string('warna', 30)->nullable();
            $table->enum('status', ['tersedia', 'disewa', 'perbaikan'])->default('tersedia');
            $table->integer('stok')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sepeda');
    }
};
