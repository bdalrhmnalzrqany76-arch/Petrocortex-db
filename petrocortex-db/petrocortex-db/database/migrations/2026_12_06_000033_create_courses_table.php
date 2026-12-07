<?php
// Module: academy
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('instructor_id')->constrained('instructors')->restrictOnDelete();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('level',20)->default('beginner');
            $table->decimal('price',10,2)->default(0);
            $table->char('currency',3)->default('USD');
            $table->string('status',20)->default('draft')->index();
            $table->string('thumbnail_path')->nullable();
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
