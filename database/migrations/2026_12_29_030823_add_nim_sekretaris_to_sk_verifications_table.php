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
        if (! Schema::hasColumn('sk_verifications', 'nim_sekretaris')) {
            Schema::table('sk_verifications', function (Blueprint $table) {
                $table->string('nim_sekretaris', 30)->nullable()->after('nim');
                $table->index('nim_sekretaris');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('sk_verifications', 'nim_sekretaris')) {
            Schema::table('sk_verifications', function (Blueprint $table) {
                $table->dropIndex(['nim_sekretaris']);
                $table->dropColumn('nim_sekretaris');
            });
        }
    }
};
