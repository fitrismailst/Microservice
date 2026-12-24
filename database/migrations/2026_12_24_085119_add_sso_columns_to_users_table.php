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
    Schema::table('users', function (Blueprint $table) {
        $table->string('identifier', 50)->unique()->after('id'); // isi: NIM atau id_penduduk
        $table->enum('user_type', ['mahasiswa', 'staff'])->default('mahasiswa')->after('identifier');
        $table->string('email')->nullable()->change();
        $table->string('password')->nullable()->change();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
