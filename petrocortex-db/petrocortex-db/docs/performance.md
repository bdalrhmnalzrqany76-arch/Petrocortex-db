# الفهرسة والأداء
**فهارس فريدة:** users.email, enrollments(user_id,course_id), lesson_progress(enrollment_id,lesson_id), certificates.certificate_no, payments.transaction_ref, courses.slug, reactions(user,type,id), connections(requester,receiver).
**فهارس مركّبة:** posts(user_id,created_at), posts(type,status,created_at), comments(post_id,created_at), messages(conversation_id,created_at), notifications(user_id,read_at,created_at), api_usage(api_key_id,created_at).
**GIN:** search_vector (posts, courses, expert_profiles) و ai_model_versions.metadata.
**Partitioning شهري:** audit_logs, ai_requests. يُوصى بإضافة api_usage عند تجاوزه ~50 مليون صف.
**Counters:** `comments_count` و`reactions_count` على posts تُحدَّث عبر Events أو Redis ثم تُزامَن دورياً.

## للتحميل المتزامن
- PgBouncer (transaction pooling) أمام PostgreSQL. (انتبه: لا تستخدم session-level features مع Laravel في هذا الوضع.)
- Read replica للتقارير ولوحات التحليل (الـ views `v_student_dashboard`, `v_revenue_daily`).
- Redis للكاش والجلسات والـ queues.
- Laravel: `with()` لتفادي N+1، `cursorPaginate()` للـ feeds والرسائل، `chunkById()` للمهام الدفعية.
- **اختبار حمل (k6/JMeter) قبل الإطلاق:** التصميم يهيّئ القدرة ولا يضمنها.
