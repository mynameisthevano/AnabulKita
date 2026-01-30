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
        Schema::table('hewans', function (Blueprint $table) {
            // Menambahkan kolom no_hp (nullable agar tidak error jika kosong)
            $table->string('no_hp')->nullable()->after('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hewans', function (Blueprint $table) {
            // Menghapus kolom jika di-rollback
            $table->dropColumn('no_hp');
        });
    }
};