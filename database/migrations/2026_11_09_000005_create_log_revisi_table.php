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
        Schema::create('log_revisi', function (Blueprint $table) {
            $table->id();
            $table->morphs('revisable');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('catatan');
            $table->enum('status', ['menunggu_perbaikan', 'sudah_diperbaiki'])->default('menunggu_perbaikan');
            $table->timestamp('diperbaiki_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_revisi');
    }
};
