<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->uuid('device_token')->index();
            $table->string('guest_name');
            $table->boolean('has_recorded_video')->default(false);
            $table->unsignedInteger('photos_taken')->default(0);
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->unique(['event_id', 'device_token']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_sessions');
    }
};
