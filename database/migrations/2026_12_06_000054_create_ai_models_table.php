<?php
// Module: ai
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_models', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('provider',60);
            $table->string('type',40); // llm|vision|forecasting|embedding
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['provider','name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_models');
    }
};
