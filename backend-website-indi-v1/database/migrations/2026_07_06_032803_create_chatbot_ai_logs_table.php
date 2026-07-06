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
        Schema::create('chatbot_ai_logs', function (Blueprint $table) {
            $table->id();
            $table->string('user_identifier', 255);
            $table->text('query');
            $table->text('response');
            $table->json('metadata')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('user_identifier');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chatbot_ai_logs');
    }
};
