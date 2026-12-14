<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('screening_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('screening_id')
                ->constrained('screenings')
                ->cascadeOnDelete();

            $table->foreignId('dimension_id')
                ->constrained('dimensions')
                ->cascadeOnDelete();

            $table->decimal('cf_result', 7, 4);
            $table->timestamps();

            $table->unique(['screening_id', 'dimension_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screening_results');
    }
};
