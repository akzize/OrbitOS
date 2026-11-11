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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('space_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('key', 6);
            $table->string('icon')->nullable();
            $table->string('color', 20)->nullable();
            $table->string('status', 20)->default('active');
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->decimal('budget_hours', 8, 2)->nullable();
            $table->decimal('budget_amount', 12, 2)->nullable();
            $table->string('repository_url')->nullable();
            $table->string('production_url')->nullable();
            $table->string('staging_url')->nullable();
            $table->unsignedInteger('next_task_number')->default(1);
            $table->unsignedInteger('position')->default(0);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['user_id', 'key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
