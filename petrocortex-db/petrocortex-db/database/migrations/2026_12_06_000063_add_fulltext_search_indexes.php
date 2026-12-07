<?php
// Module: search
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
ALTER TABLE posts ADD COLUMN search_vector tsvector
  GENERATED ALWAYS AS (to_tsvector('simple', coalesce(title,'') || ' ' || coalesce(body,''))) STORED;
CREATE INDEX posts_search_gin ON posts USING GIN (search_vector);
ALTER TABLE courses ADD COLUMN search_vector tsvector
  GENERATED ALWAYS AS (to_tsvector('simple', coalesce(title,'') || ' ' || coalesce(description,''))) STORED;
CREATE INDEX courses_search_gin ON courses USING GIN (search_vector);
ALTER TABLE expert_profiles ADD COLUMN search_vector tsvector
  GENERATED ALWAYS AS (to_tsvector('simple', coalesce(specialization,'') || ' ' || coalesce(expertise_summary,''))) STORED;
CREATE INDEX experts_search_gin ON expert_profiles USING GIN (search_vector);
CREATE INDEX ai_model_versions_meta_gin ON ai_model_versions USING GIN (metadata);
SQL);
    }

    public function down(): void
    {
        DB::unprepared(<<<'SQL'
DROP INDEX IF EXISTS posts_search_gin, courses_search_gin, experts_search_gin, ai_model_versions_meta_gin;
ALTER TABLE posts DROP COLUMN search_vector;
ALTER TABLE courses DROP COLUMN search_vector;
ALTER TABLE expert_profiles DROP COLUMN search_vector;
SQL);
    }
};
