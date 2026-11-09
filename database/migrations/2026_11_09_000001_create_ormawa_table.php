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
        Schema::create('ormawa', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ormawa');
            $table->string('singkatan', 50)->nullable();
            $table->string('jenis', 50)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('email')->nullable()->unique();
            $table->string('logo')->nullable();
            $table->enum('status', ['nonaktif', 'aktif'])->default('nonaktif');
            $table->date('masa_aktif_berakhir')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ormawa');
    }
};
