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
        Schema::table('laundries', function (Blueprint $table) {
            $table->enum('metode_pembayaran', ['transfer', 'tunai'])->nullable()->after('jenis_layanan');
            $table->enum('antar_jemput', ['antar', 'jemput', 'ambil_sendiri'])->nullable()->after('metode_pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laundries', function (Blueprint $table) {
            $table->dropColumn(['metode_pembayaran', 'antar_jemput']);
        });
    }
};
