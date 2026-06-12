<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('symptom_games', function (Blueprint $table) {
            $table->id();
            $table->string('symptom_name');
            $table->text('description');
            $table->boolean('is_correct')->default(false);
            $table->string('fun_fact')->nullable();
            $table->integer('points')->default(10);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('symptom_games');
    }
};