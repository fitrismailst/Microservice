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
    Schema::create('approval_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('proposal_id')->constrained('proposals')->cascadeOnDelete();
        $table->foreignId('actor_id')->constrained('staff_roles')->cascadeOnDelete();
        $table->enum('tahap', ['pembina', 'dekan']);
        $table->enum('aksi', ['approved', 'revision', 'rejected']);
        $table->text('catatan')->nullable();
        $table->timestamp('created_at')->useCurrent();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_logs');
    }
};
