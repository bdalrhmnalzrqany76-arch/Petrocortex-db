# الأمان
1. **مستخدمو PostgreSQL منفصلون:** `petro_migrator` (DDL فقط وقت النشر)، `petro_app` (SELECT/INSERT/UPDATE/DELETE على الجداول، بلا DDL)، `petro_report` (SELECT فقط، على replica).
2. **RBAC:** `roles` / `permissions` / `permission_role` / `role_user`، وتُفرض عبر Laravel Gates/Policies. الصلاحيات بصيغة `module.action`.
3. **API:** Sanctum tokens للمستخدمين، ومفاتيح `api_keys` للعملاء الخارجيين (يُخزَّن SHA-256/HMAC hash فقط، ويظهر المفتاح مرة واحدة).
4. **كلمات المرور:** Argon2id أو bcrypt (إعداد Laravel الافتراضي).
5. **حقول حساسة:** `external_integrations.credentials_encrypted` يُشفَّر بـ `Crypt::encryptString` على مستوى التطبيق. لا تحفظ بيانات بطاقات الدفع أبداً؛ احفظ `transaction_ref` من البوابة فقط.
6. **النقل والتخزين:** TLS 1.2+ لاتصال DB، وتشفير القرص (encryption at rest) عند مزوّد الاستضافة.
7. **التدقيق:** `audit_logs` للعمليات الإدارية والتغييرات الحساسة (يُكتب عبر Observer/Event).
8. **سجلات الذكاء الاصطناعي:** تُحفظ مراجع (`input_ref`/`output_ref`) لا النصوص الكاملة افتراضياً، مع مدة احتفاظ (مثلاً 90 يوماً) عبر إسقاط partitions القديمة. بيانات النفط والغاز قد تكون سرية تعاقدياً، فراجع عقود العملاء.
9. **منع التخمين:** `login_attempts` + Rate limiting في Laravel.
10. **الخصوصية:** `public_id` (UUID) في الـ API بدل الـ IDs التسلسلية. Soft deletes لا تعني حذفاً نهائياً: ضع سياسة حذف فعلي لطلبات حذف الحسابات.
