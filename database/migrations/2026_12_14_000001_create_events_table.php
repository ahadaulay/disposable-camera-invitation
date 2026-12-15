<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('couple_names');
            $table->string('cover_photo_path')->nullable();
            $table->string('slug')->unique();
            $table->date('event_date');
            $table->text('welcome_message')->nullable();
            $table->string('theme', 50)->default('classic-romantic');
            $table->boolean('enable_greeting_video')->default(true);
            $table->unsignedInteger('max_photos')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
