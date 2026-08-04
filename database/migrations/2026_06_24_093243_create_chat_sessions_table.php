<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();
            $table->text('user_query');
            $table->text('context_retrieved')->nullable();
            $table->text('system_response');
            $table->json('recommendations')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('chat_sessions'); }
};
