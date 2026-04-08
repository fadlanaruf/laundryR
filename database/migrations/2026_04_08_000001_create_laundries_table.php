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
        Schema::create('laundries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('berat', 8, 2); // dalam kg
            $table->enum('jenis_layanan', ['cuci', 'gosok', 'cuci_gosok']);
            $table->enum('status', ['menunggu', 'proses', 'selesai', 'diambil'])->default('menunggu');
            $table->text('catatan')->nullable();
            $table->decimal('harga', 10, 2)->nullable();
            $table->dateTime('tanggal_order');
            $table->dateTime('tanggal_selesai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laundries');
    }
};
