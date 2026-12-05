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
            if (!Schema::hasColumn('users', 'nim')) {
                $table->string('nim', 30)->nullable()->unique()->after('email');
            }

            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['mahasiswa', 'pengurus', 'admin', 'pembina', 'dpm', 'dekan'])
                    ->default('mahasiswa')
                    ->after('password');
            } else {
                $table->enum('role', ['mahasiswa', 'pengurus', 'admin', 'pembina', 'dpm', 'dekan'])
                    ->default('mahasiswa')
                    ->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->string('role', 50)->default('mahasiswa')->change();
            }
        });
    }
};
