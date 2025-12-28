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
        Schema::create('embeddings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->unique()->constrained()->onDelete('cascade');
            $table->json('vector'); // Vector de embeddings
            $table->string('model'); // Modelo usado
            $table->string('provider')->default('gemini'); // Proveedor de IA
            $table->integer('dimension'); // Dimensión del vector
            $table->timestamps();

            $table->index('review_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('embeddings');
    }
};
