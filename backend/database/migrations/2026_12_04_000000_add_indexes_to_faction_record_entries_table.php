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
        Schema::table('faction_record_entries', function (Blueprint $table) {
            $table->index(['database_id', 'deleted_at', 'entry_id'], 'fre_db_deleted_entry_idx');
            $table->index(['database_id', 'is_active', 'deleted_at'], 'fre_db_active_deleted_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('faction_record_entries', function (Blueprint $table) {
            $table->dropIndex('fre_db_deleted_entry_idx');
            $table->dropIndex('fre_db_active_deleted_idx');
        });
    }
};
