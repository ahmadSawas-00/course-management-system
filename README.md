# Course Booking Management System

نظام متكامل لإدارة وحجز الكورسات التدريبية مبني باستخدام **Laravel** و **Bootstrap 5**، يجمع بين إدارة الكورسات والدورات التدريبية والطلاب والتسجيلات، مع دعم المصادقة وتعدد الأدوار (`Admin`، `Teacher`، `Student`)، وتبديل اللغة (`AR` / `EN`) والاتجاه (`RTL` / `LTR`)، والوضع الليلي والنهاري، وإشعارات البريد الإلكتروني، وإدارة الملفات والمناهج.

---

## أبرز الميزات والوظائف

- **إدارة الأدوار والصلاحيات (Role-Based Access Control):**
  - عزل صلاحيات الأدمن والأستاذ والطالب ومنع التداخل غير المصرح به بين البوابات مع رسائل تنبيه واضحة.
  - توجيه تلقائي للوحة المناسبة حسب دور المستخدم بعد تسجيل الدخول، مع إتاحة الوصول الإداري الكامل عبر لوحة الإدارة الشاملة (`dashboard.blade.php`).
  - تعيين حسابات الأدمن عبر قاعدة البيانات (`role = 'admin'`) ومنع إنشاء حساب أدمن من صفحة التسجيل العامة.

- **تعدد اللغات والاتجاه والثيم (Localization, RTL/LTR & Theme):**
  - تبديل اللغة بين العربية والإنجليزية (`AR` / `EN`) وضبط اتجاه الصفحة (`RTL` / `LTR`) عبر مسار `lang.switch`.
  - دعم الوضع الليلي والنهاري في لوحة الإدارة وصفحاتها (`courses`، `students`، `training-courses`، `enrollments`) عبر layout موحد (`admin-portal.blade.php`) وواجهات الأستاذ والطالب.

- **نظام الإشعارات الفورية بالبريد (Event-Driven Email System):**
  - إطلاق حدث `EnrollmentCreated` عند إنشاء تسجيل جديد وإرسال إشعار بريدي للطلبة عبر الأحداث والمستمعين (`Listeners` / `Mailables`).
  - دعم إعدادات SMTP وبيئة الاختبار عبر **Mailtrap**، مع إمكانية العمل مع الطوابير (`Queues`).

- **إدارة الملفات والمنهج الدراسي (File Storage Management):**
  - رفع وتخزين ملفات المنهج بصيغة `PDF` ضمن `storage/app/public/courses/{id}`، مع استبدال أو حذف الملفات القديمة تلقائياً عند تعديل الكورس أو حذفه.
  - رفع وإدارة صور وملفات الطلاب ضمن `storage/app/public`.

- **جدولة المهام وحماية الطلبات وتتبع التصفح:**
  - جدولة المهام التلقائية عبر `Laravel Task Scheduler` وأوامر `Artisan` لمتابعة الحالات الدورية.
  - تطبيق حدود معدل الطلبات (`Rate Limiting`) لحماية مسارات الحجز والطلبات.
  - حفظ كوكي `last_visited_course` لمدة 30 يوماً عند استعراض كورس.

- **إدارة العمليات الشاملة (CRUD):**
  - إدارة الكورسات، الدورات التدريبية، الطلاب، وطلبات التسجيل مع التحقق من المقاعد المتاحة ومنع التسجيل المكرر.

---

## التقنيات المستخدمة

- **Backend:** PHP, Laravel
- **Authentication:** Laravel Breeze
- **Frontend:** Blade Templates, Bootstrap 5, FontAwesome
- **Database:** MySQL
- **Mail & Storage:** Laravel Mailables, Events/Listeners, Task Scheduler, Rate Limiter, Storage Symlinks

---

## طريقة التثبيت والتشغيل المحلي

```bash
git clone [https://github.com/ahmadSawas-00/course-management-system.git](https://github.com/ahmadSawas-00/course-management-system.git)
cd course-management-system
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve"# course_management" 
