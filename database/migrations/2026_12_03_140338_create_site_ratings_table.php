<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('tasks_rating');
            $table->unsignedTinyInteger('guidance_rating');
            $table->unsignedTinyInteger('allowance_rating');
            $table->text('comment')->nullable();
            $table->timestamps();
            $table->unique(['site_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_ratings');
    }
};
