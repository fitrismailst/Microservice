<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('mysql_log')->dropIfExists('approval_logs');

        Schema::connection('mysql_log')->create('approval_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('proposal_id')->index();
            $table->unsignedBigInteger('actor_id')->index();
            $table->enum('tahap', ['pembina', 'dekan']);
            $table->enum('aksi', ['approved', 'revision', 'rejected']);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('mysql_log')->dropIfExists('approval_logs');
    }
};
