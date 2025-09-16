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

            // Core Info
            $table->string('name');
            $table->text('description')->nullable();

            // Ownership
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Timeline
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();

            // Status & Progress
            $table->enum('status', ['pending', 'active', 'completed', 'archived'])->default('pending');
            $table->unsignedTinyInteger('progress')->default(0); // 0–100 %

            // Optional Metadata
            $table->string('priority')->default('medium'); // low, medium, high

            $table->timestamps();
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
