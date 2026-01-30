<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hewans', function (Blueprint $table) {
            // Tambah 3 kolom baru
            $table->string('kelamin')->after('jenis')->nullable(); // Jantan/Betina
            $table->string('vaksin')->after('umur')->nullable();   // Sudah/Belum
            $table->string('steril')->after('vaksin')->nullable(); // Sudah/Belum
        });
    }

    public function down(): void
    {
        Schema::table('hewans', function (Blueprint $table) {
            $table->dropColumn(['kelamin', 'vaksin', 'steril']);
        });
    }
};