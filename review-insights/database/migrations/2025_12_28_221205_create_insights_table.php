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
        Schema::create('insights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->unique()->constrained()->onDelete('cascade');
            $table->json('sentiment'); // {label, score, confidence}
            $table->json('themes'); // Array de temas
            $table->text('summary');
            $table->json('metrics')->nullable(); // {polarity, intensity}
            $table->string('model');
            $table->string('provider')->default('gemini');
            $table->timestamps();

            $table->index('review_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insights');
    }
};
