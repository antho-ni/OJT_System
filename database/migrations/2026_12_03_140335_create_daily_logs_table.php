<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->date('log_date');
            $table->time('time_in')->nullable();
            $table->time('time_out')->nullable();
            $table->decimal('hours', 4, 2)->default(0);
            $table->string('category_tags')->nullable();
            $table->text('notes')->nullable();
            $table->string('photo_url')->nullable();
            $table->boolean('is_offline')->default(false);
            $table->timestamps();
            $table->unique(['student_id', 'log_date']);
            $table->index(['student_id', 'log_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_logs');
    }
};
