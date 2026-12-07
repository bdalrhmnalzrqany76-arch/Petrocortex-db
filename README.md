# PetroCortex – Database Package

PostgreSQL 16 + Laravel 11/12. 65 migrations, RBAC seeder, وثائق التصميم.

## التشغيل السريع
```bash
# .env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=petrocortex
DB_USERNAME=petro_migrator   # مستخدم الـ migrations فقط (انظر docs/security.md)

composer require laravel/sanctum
cp -r database/migrations/* <laravel-project>/database/migrations/
cp database/seeders/RolePermissionSeeder.php <laravel-project>/database/seeders/
php artisan migrate
php artisan db:seed --class=RolePermissionSeeder
```
> احذف ملفات migrations الافتراضية في Laravel (users / password_reset_tokens / personal_access_tokens) قبل النسخ لتجنب التعارض، فهذه الحزمة تتضمن نسخها الخاصة.

## ترتيب الـ migrations
core (الهوية، RBAC، audit) → corporate → community → academy → payments → ai → search/views/partitions.

## ملاحظات مهمة
- `audit_logs` و`ai_requests` جداول **مقسّمة شهرياً** بـ SQL خام (Laravel لا يدعم partitioning في Blueprint). الـ migration الأخير ينشئ 12 شهراً مقدماً.
  **يجب جدولة** استدعاء `create_monthly_partition()` شهرياً (Laravel Scheduler أو pg_cron) وإلا ستذهب الصفوف إلى الـ default partition.
- لجداول التقسيم مفتاح أساسي مركّب `(id, created_at)`، فلا توجد FKs واردة إليها. هذا مقصود.
- أعمدة `search_vector` مولَّدة (GENERATED) بإعداد `simple` ليدعم العربية والإنجليزية معاً. للجودة الأعلى في العربية فكّر في Elasticsearch/Meilisearch لاحقاً.
- Models في Laravel: بعد `search_vector` استخدم `$guarded`/`$fillable` بحيث لا يُكتب فيه.
- لم يُشغَّل `php artisan migrate` فعلياً في بيئة الإنشاء (لا يوجد PHP/PostgreSQL هناك). فحصت ترتيب الـ FKs آلياً، لكن **شغّلها على قاعدة تجريبية أولاً** وأخبرني بأي خطأ لأصلحه.
