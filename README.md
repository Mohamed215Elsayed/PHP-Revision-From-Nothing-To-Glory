# PHP 8 Study Workspace

هذا المجلد مجهز لمذاكرة أساسيات PHP 8 بالترتيب مع [PHP Manual - Language Reference](https://www.php.net/manual/en/langref.php) قبل الانتقال إلى Laravel.

## بيئة التشغيل الحالية
- **PHP Version:** 8.5.10 (`D:\PHP\php.exe`)

---

## طريقتان لتشغيل أي درس محلياً (Local)

### الطريقة 1: من الـ Terminal مباشرة (CLI)
افتح الـ Terminal داخل مجلد `PHP-Notes` وشغّل أي ملف:
```powershell
cd "D:\Laravel\لارفيل-تعليمي\كتب-مشاريع تعلم\PHP-Notes"
php 01-basic-syntax/01-php-tags.php
```

### الطريقة 2: من المتصفح (Local Web Server)
شغّل سيرفر PHP المدمج:
```powershell
cd "D:\Laravel\لارفيل-تعليمي\كتب-مشاريع تعلم\PHP-Notes"
php -S localhost:8000
```
ثم افتح المتصفح على:
`http://localhost:8000`

ستظهر لك صفحة تحتوي على كل الفولدرات والدروس، وتقدر تضغط على أي درس لتشغيله ورؤية النتيجة فوراً.

---

## خريطة الفولدرات (مطابقة للـ PHP Documentation)
1. `01-basic-syntax` — Basic syntax (PHP tags, Escaping from HTML, Instruction separation, Comments)
2. `02-types` — Types (Scalar, Compound, Special, Type Juggling)
3. `03-variables` — Variables (Basics, Scope, Predefined, Variable variables)
4. `04-constants` — Constants & Magic Constants
5. `05-expressions` — Expressions
6. `06-operators` — Operators
7. `07-control-structures` — Control Structures (if, match, switch, loops, include/require)
8. `08-functions` — Functions (Arguments, Return types, Arrow functions, Closures)
9. `09-classes-and-objects` — Classes and Objects (OOP)
10. `10-namespaces` — Namespaces
11. `11-enumerations` — Enumerations (Enums)
12. `12-error-handling` — Error Handling & Exceptions
13. `13-generators-and-fibers` — Generators & Fibers
14. `14-attributes` — Attributes
15. `15-references-and-predefined` — References & Predefined Variables/Exceptions/Interfaces/Attributes
16. `16-context-options` — Context options and parameters
17. `17-protocols-and-wrappers` — Supported Protocols and Wrappers
18. `18-security` — Security (Sessions, Filesystem, Database, SQL Injection, Error Reporting, etc.)
19. `19-features` — Features (HTTP Auth, Cookies, Sessions, File Uploads, CLI, Built-in Server, GC, DTrace)
20. `20-function-reference` — Function Reference (20 categories covering all PHP extensions)
21. `21-faq` — Frequently Asked Questions (General, Databases, Installation, Passwords, HTML, etc.)
22. `22-appendices` — Appendices (History, Migrations 5.6→8.6, php.ini, Reserved Words, Type Comparisons, etc.)
23. `23-databases-pdo-mysqli` — Database Connectivity (PDO vs MySQLi, Prepared Statements)
24. `24-psr-composer-solid` — PSR Standards, Composer & SOLID Principles
25. `25-mvc-architecture` — MVC Architecture (Model, View, Controller & Routing)
26. `26-embedded-iot-phpoc` — Embedded Systems & IoT using PHPoC & Arduino

---

## ملفات إضافية في المجلد الرئيسي
- `index.php` — لوحة تشغيل الدروس محلياً عبر المتصفح (`php -S localhost:8000`)
- `lesson-01-linux-environment-setup.pdf` — دليل إعداد بيئة Linux
- `php8-crash-course-outline.pdf` — ملخص ومخطط كورس PHP 8
