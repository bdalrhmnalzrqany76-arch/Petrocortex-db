<?php
// Module: community
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type',20)->default('post'); // post|article|discussion
            $table->string('title')->nullable();
            $table->longText('body');
            $table->string('status',20)->default('published');
            $table->unsignedInteger('comments_count')->default(0);
            $table->unsignedInteger('reactions_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id','created_at']);
            $table->index(['type','status','created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
