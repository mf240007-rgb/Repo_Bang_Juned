<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('player_name');
            $table->foreignId('level_id')->constrained('levels')->onDelete('cascade');
            $table->integer('score')->default(0);
            $table->integer('correct_count')->default(0);
            $table->enum('status', ['completed', 'game_over'])->default('completed');
            $table->timestamp('played_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_sessions');
    }
};