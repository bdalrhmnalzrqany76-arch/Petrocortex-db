<?php
// Module: academy
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_path_courses', function (Blueprint $table) {
            $table->foreignId('learning_path_id')->constrained('learning_paths')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(0);
            $table->primary(['learning_path_id','course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_path_courses');
    }
};
