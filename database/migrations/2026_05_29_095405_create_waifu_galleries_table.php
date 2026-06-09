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
        Schema::create('waifu_galleries', function (Blueprint $table) {
            $table->id();
            // Menghubungkan id galeri ke id tabel waifus sebagai Foreign Key
            // onDelete('cascade') memastikan jika data waifu dihapus, foto galerinya otomatis ikut terhapus
            $table->foreignId('waifu_id')->constrained('waifus')->onDelete('cascade');
            $table->string('foto_mini');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waifu_galleries');
    }
};