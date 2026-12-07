<?php
// Module: portal
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE VIEW v_student_dashboard AS
SELECT e.user_id, e.id AS enrollment_id, c.id AS course_id, c.title, e.status, e.progress_percent, e.enrolled_at, e.completed_at,
  (SELECT count(*) FROM assignment_submissions s WHERE s.enrollment_id = e.id) AS submissions_count,
  (SELECT count(*) FROM assignment_submissions s WHERE s.enrollment_id = e.id AND s.score IS NULL) AS pending_grading,
  (SELECT cert.certificate_no FROM certificates cert WHERE cert.enrollment_id = e.id AND cert.revoked_at IS NULL) AS certificate_no
FROM enrollments e JOIN courses c ON c.id = e.course_id;
CREATE VIEW v_revenue_daily AS
SELECT date_trunc('day', paid_at) AS day, currency, count(*) AS payments, sum(amount) AS revenue
FROM payments WHERE status = 'succeeded' GROUP BY 1, 2;
SQL);
    }

    public function down(): void
    {
        DB::unprepared(<<<'SQL'
DROP VIEW IF EXISTS v_student_dashboard, v_revenue_daily;
SQL);
    }
};
