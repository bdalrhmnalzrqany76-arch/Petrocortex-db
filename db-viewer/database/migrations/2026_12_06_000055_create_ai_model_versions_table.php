<?php
// Module: ai
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_model_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('model_id')->constrained('ai_models')->cascadeOnDelete();
            $table->string('version',40);
            $table->jsonb('metadata')->nullable();
            $table->string('status',20)->default('active');
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
            $table->unique(['model_id','version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_model_versions');
    }
};
