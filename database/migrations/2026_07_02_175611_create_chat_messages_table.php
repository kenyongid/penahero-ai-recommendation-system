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
        Schema::create('chat_messages', function (Blueprint $table) {

            $table->id();

            $table->foreignId('chat_session_id')
                ->constrained()
                ->cascadeOnDelete();

            // user / assistant / system
            $table->enum('role', [
                'user',
                'assistant',
                'system'
            ]);

            // isi chat
            $table->longText('message');

            // context hasil retrieval ChromaDB
            $table->longText('retrieved_context')
                ->nullable();

            // nama parfum yang direkomendasikan
            $table->json('recommendations')
                ->nullable();

            // Gemini response time (opsional)
            $table->integer('response_time')
                ->nullable();

            // skor similarity tertinggi (opsional)
            $table->decimal('similarity_score',5,4)
                ->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};