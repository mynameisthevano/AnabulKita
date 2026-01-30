<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom ROLE di tabel USERS
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('email'); // Defaultnya 'user' biasa
        });

        // 2. Tambah kolom USER_ID di tabel HEWANS (Siapa yang upload)
        Schema::table('hewans', function (Blueprint $table) {
            // Nullable dulu untuk data lama
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
        Schema::table('hewans', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};