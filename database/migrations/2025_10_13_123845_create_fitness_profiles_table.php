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
        Schema::create('fitness_profiles', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->float('height'); 
            $table->float('weight'); 
            $table->integer('age');
            $table->enum('gender', ['male', 'female']);
            $table->enum('goal', ['gain', 'lose', 'maintain']);
            $table->float('bmi')->nullable();
            $table->integer('calorie_intake')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fitness_profiles');
    }
};
