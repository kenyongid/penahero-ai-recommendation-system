<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('fragrance_family');
            $table->text('description');
            $table->text('philosophy')->nullable();
            $table->unsignedBigInteger('price')->default(0);
            $table->string('notes_top')->nullable();
            $table->string('notes_mid')->nullable();
            $table->string('notes_base')->nullable();
            $table->json('occasions')->nullable();
            $table->string('gradient_class')->default('from-emerald-800 to-green-900');
            $table->enum('status', ['active', 'draft'])->default('active');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('products'); }
};
