# النشر والتكامل
1. **البيئات:** local → staging → production، بقاعدة بيانات مستقلة لكل بيئة.
2. **CI/CD:** تشغيل `php artisan migrate --force` كخطوة منفصلة قبل تبديل الكود، بمستخدم `petro_migrator`.
3. **Migrations بدون توقف:** إضافة الأعمدة nullable أولاً، ثم backfill، ثم القيود. استخدم `CREATE INDEX CONCURRENTLY` للجداول الكبيرة (خارج transaction).
4. **التكامل مع React:** Laravel API Resources تعرض `public_id` فقط، مع Sanctum (SPA cookie auth أو tokens).
5. **تكامل الذكاء الاصطناعي:** خدمات AI تُسجَّل في `ai_services` وتشير لنسخة نموذج في `ai_model_versions`. إضافة نموذج جديد = صفوف جديدة بلا تغيير في البنية. لميزات الـ embeddings لاحقاً: `CREATE EXTENSION vector` وجدول مستقل `ai_embeddings` في migration جديد.
6. **التوسعة:** أي وحدة جديدة (مثلاً Oil & Gas datasets) تُضاف كجداول ببادئة جديدة وتربط بـ `users` فقط، دون المساس بالجداول الحالية.
7. **المراقبة:** pg_stat_statements، تنبيهات على replication lag، وحجم partitions، وبطء الاستعلامات (> 500ms).
8. **جدولة الصيانة:** شهرياً `create_monthly_partition` (انظر README)، وأسبوعياً VACUUM/ANALYZE مراقَب.
