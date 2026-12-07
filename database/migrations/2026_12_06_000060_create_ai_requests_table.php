<?php
// Module: ai
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE ai_requests (
    id BIGINT GENERATED ALWAYS AS IDENTITY,
    user_id BIGINT NULL REFERENCES users(id) ON DELETE SET NULL,
    service_id BIGINT NOT NULL REFERENCES ai_services(id),
    session_id UUID NULL,
    input_ref VARCHAR(255) NULL,
    output_ref VARCHAR(255) NULL,
    prompt_tokens INT NULL,
    completion_tokens INT NULL,
    latency_ms INT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'ok',
    error JSONB NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT now(),
    PRIMARY KEY (id, created_at)
) PARTITION BY RANGE (created_at);
CREATE TABLE ai_requests_default PARTITION OF ai_requests DEFAULT;
CREATE INDEX ai_requests_user_idx ON ai_requests (user_id, created_at DESC);
CREATE INDEX ai_requests_service_idx ON ai_requests (service_id, created_at DESC);
SQL);
    }

    public function down(): void
    {
        DB::unprepared(<<<'SQL'
DROP TABLE IF EXISTS ai_requests CASCADE;
SQL);
    }
};
