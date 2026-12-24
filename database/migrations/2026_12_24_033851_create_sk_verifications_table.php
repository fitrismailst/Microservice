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
    Schema::create('sk_verifications', function (Blueprint $table) {
        $table->id();
        $table->string('nim', 30);
        $table->foreignId('ormawa_id')->constrained('ormawas')->cascadeOnDelete();
        $table->string('file_sk_path');
        $table->string('periode', 20);
        $table->enum('status', ['pending', 'approved', 'rejected', 'revoked'])->default('pending');
        $table->foreignId('verified_by')->nullable()->constrained('staff_roles')->nullOnDelete();
        $table->text('catatan_admin')->nullable();
        $table->timestamp('verified_at')->nullable();
        $table->timestamps();

        $table->index(['nim', 'status']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sk_verifications');
    }
};
