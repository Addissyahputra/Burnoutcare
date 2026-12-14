<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expert_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('indicator_id')
                ->constrained('indicators')
                ->cascadeOnDelete();

            $table->decimal('weight', 3, 2)->default(0);
            $table->timestamps();

            $table->unique('indicator_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expert_weights');
    }
};
