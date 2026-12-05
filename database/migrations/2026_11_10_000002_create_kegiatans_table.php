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
        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ormawa_id')->constrained('ormawa')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_kegiatan');
            $table->date('tanggal_pelaksanaan');
            $table->text('deskripsi');
            $table->string('file_proposal');
            $table->string('file_rab');
            $table->enum('status', [
                'DRAFT',
                'REVIEW_PEMBINA',
                'REVIEW_DPM',
                'REVIEW_DEKAN',
                'APPROVED_FAKULTAS',
                'REVISI',
                'SUBMITTED_TO_BAUAK',
            ])->default('REVIEW_PEMBINA');
            $table->timestamps();

            $table->index(['ormawa_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatans');
    }
};
