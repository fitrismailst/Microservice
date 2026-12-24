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
    Schema::create('proposals', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ormawa_id')->constrained('ormawas')->cascadeOnDelete();
        $table->string('nim_pengaju', 30);
        $table->string('judul_kegiatan', 200);
        $table->text('deskripsi');
        $table->date('tanggal_pelaksanaan');
        $table->decimal('anggaran', 15, 2);
        $table->string('file_proposal_path');
        $table->string('file_final_path')->nullable();
        $table->enum('status', [
            'draft',
            'submitted',
            'revision_pembina',
            'approved_pembina',
            'revision_dekan',
            'approved_dekan',
            'rejected',
        ])->default('submitted');
        $table->timestamps();

        $table->index('status');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
