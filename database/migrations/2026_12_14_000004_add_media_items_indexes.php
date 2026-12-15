<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media_items', function (Blueprint $table) {
            $table->index(['event_id', 'type', 'is_hidden'], 'media_items_event_type_hidden_idx');
            $table->index(['guest_session_id', 'type'], 'media_items_guest_type_idx');
        });
    }

    public function down(): void
    {
        Schema::table('media_items', function (Blueprint $table) {
            $table->dropIndex('media_items_event_type_hidden_idx');
            $table->dropIndex('media_items_guest_type_idx');
        });
    }
};
