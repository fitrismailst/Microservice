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
    Schema::create('staff_roles', function (Blueprint $table) {
        $table->id();
        $table->string('id_penduduk', 50);
        $table->string('nama_cache', 150)->nullable();
        $table->enum('role', ['admin', 'pembina', 'dekan']);
        $table->unsignedInteger('id_fakultas')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();

        $table->unique(['id_penduduk', 'role']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_roles');
    }
};
