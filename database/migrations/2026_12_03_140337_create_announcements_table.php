<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->enum('target_audience', ['all', 'course'])->default('all');
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users');
            $table->datetime('expires_at')->nullable();
            $table->timestamps();
            $table->index(['target_audience', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
