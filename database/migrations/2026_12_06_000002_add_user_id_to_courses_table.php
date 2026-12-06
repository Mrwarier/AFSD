<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained()
                ->cascadeOnDelete();
        });

        // Safely backfill any pre-existing course rows if an owner user already exists.
        if (DB::table('courses')->whereNull('user_id')->exists()) {
            $ownerId = DB::table('users')
                ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END, id ASC")
                ->value('id');

            if ($ownerId !== null) {
                DB::table('courses')
                    ->whereNull('user_id')
                    ->update(['user_id' => $ownerId]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
