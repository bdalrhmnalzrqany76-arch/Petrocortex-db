<?php
// Module: ops
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION create_monthly_partition(parent TEXT, month_start DATE) RETURNS void AS $$
DECLARE part TEXT := parent || '_' || to_char(month_start, 'YYYY_MM');
BEGIN
  EXECUTE format('CREATE TABLE IF NOT EXISTS %I PARTITION OF %I FOR VALUES FROM (%L) TO (%L)',
    part, parent, month_start, (month_start + interval '1 month')::date);
END $$ LANGUAGE plpgsql;
-- Pre-create 12 months ahead for both partitioned tables
DO $$ DECLARE i INT; BEGIN
  FOR i IN 0..11 LOOP
    PERFORM create_monthly_partition('audit_logs', (date_trunc('month', now()) + (i || ' month')::interval)::date);
    PERFORM create_monthly_partition('ai_requests', (date_trunc('month', now()) + (i || ' month')::interval)::date);
  END LOOP; END $$;
SQL);
    }

    public function down(): void
    {
        DB::unprepared(<<<'SQL'
DROP FUNCTION IF EXISTS create_monthly_partition(TEXT, DATE);
SQL);
    }
};
