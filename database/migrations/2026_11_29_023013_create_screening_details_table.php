<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('screening_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('screening_id')
                ->constrained('screenings')
                ->cascadeOnDelete();

            $table->foreignId('indicator_id')
                ->constrained('indicators')
                ->cascadeOnDelete();

            $table->decimal('user_weight', 3, 2);
            $table->decimal('cf_value', 5, 4)->nullable();

            $table->timestamps();

            $table->unique(['screening_id', 'indicator_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screening_details');
    }
};
