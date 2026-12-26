<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weight_training_exercises', function (Blueprint $table) {
            $table->id();

            $table->foreignId('weight_training_id')
                ->constrained('weight_trainings')
                ->cascadeOnDelete();

            $table->string('exercise_name');
            $table->integer('sets');
            $table->integer('reps');
            $table->decimal('weight_kg', 8, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weight_training_exercises');
    }
};