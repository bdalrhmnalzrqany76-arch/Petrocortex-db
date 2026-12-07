<?php
// Module: ai
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('external_integrations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('provider',60);
            $table->text('credentials_encrypted')->nullable(); // Laravel Crypt
            $table->jsonb('config')->nullable();
            $table->string('status',20)->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('external_integrations');
    }
};
