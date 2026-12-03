<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sites', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('contact_person')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->text('address')->nullable();
            $table->text('schedule')->nullable();
            $table->boolean('allowance')->default(false);
            $table->decimal('allowance_amount', 10, 2)->nullable();
            $table->enum('moa_status', ['none', 'draft', 'signed', 'expired'])->default('none');
            $table->date('moa_validity_date')->nullable();
            $table->text('notes_from_past_batches')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_archived')->default(false);
            $table->timestamps();
            $table->index('is_archived');
            $table->index(['moa_status', 'moa_validity_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sites');
    }
};
