<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * category_task: the pivot table for the many-to-many relationship
 * between tasks and categories.
 *
 * Laravel's naming convention: the two singular table names in
 * alphabetical order, joined with an underscore (category + task).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_task', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            // The same category cannot be added to the same task twice.
            $table->unique(['category_id', 'task_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_task');
    }
};
