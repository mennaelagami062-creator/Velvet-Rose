# Velvet Rose Café 🌸

موقع كافيه بألوان البينك والنبيتي — مشروع Web Development النهائي.

## الصفحات
| الصفحة | الملف | فيها إيه |
|---|---|---|
| Home | index.php | تاريخ اليوم بـ PHP + ساعة لايف بـ JS، الـ specials، آراء الزباين |
| Menu | menu.php | المنيو بيتقرا من الداتابيز في جداول، بحث، روابط للأقسام |
| About | about.php | القصة، عدادات متحركة، جدول مواعيد، أسئلة شائعة |
| Gallery | gallery.php | صور بفلتر + Lightbox |
| Book a table | contact.php | فورم حجز بيتسجل في الداتابيز |

## كل requirement اتعمل فين
1. Navigation: 5 صفحات، والـ logo ولينك Home في كل صفحة.
2. Topic: كافيه.
3. Anchors: menu.php#coffee وباقي الأقسام، about.php#hours، index.php#specials، وزرار Back to top (#top).
4. Images: فولدر images (SVG). تقدروا تبدلوها بصور حقيقية بنفس الأسماء.
5. Table & Div: جداول المنيو والمواعيد ومعلومات التواصل، والـ layout كله divs.
6. Dynamic date: في الـ Home بـ PHP `date()` + ساعة JS.
7. Per-page CSS & JS: كل صفحة ليها css/اسمها.css و js/اسمها.js مستخدمين فعلًا (غير style.css و main.js المشتركين).
8. Animations: @keyframes (steam, float, fadeUp, pop, flash, zoomIn, shake) + transitions.
9. CSS menu: navbar أفقي + dropdown للمنيو + hamburger للموبايل.
10. PHP + MySQL: المنيو بيتقرا من menu_items، والحجز بيتكتب في reservations، وعدد الحجوزات بيتعرض.
11. Hosting: الخطوات تحت.

## تشغيل على جهازك (XAMPP)
1. انسخوا الفولدر جوه `C:\xampp\htdocs\`.
2. شغلوا Apache و MySQL.
3. افتحوا http://localhost/phpmyadmin، شيلوا علامة `--` من أول سطرين في database.sql، واعملوا Import.
4. افتحوا http://localhost/velvet-rose-cafe/
(ملفات PHP مش هتشتغل لو فتحتوها دبل كليك، لازم سيرفر.)

## الرفع أونلاين مجانًا (InfinityFree)
1. اعملوا أكونت في infinityfree.com وأنشئوا hosting account.
2. من Control Panel > MySQL Databases اعملوا داتابيز، وخدوا الـ hostname والـ username والـ password واسم الداتابيز.
3. حطوهم في includes/db.php.
4. افتحوا phpMyAdmin من اللوحة، اختاروا الداتابيز، واعملوا Import لـ database.sql زي ما هو.
5. ارفعوا كل الملفات جوه htdocs من File Manager (أو FileZilla).
6. افتحوا الرابط وجربوا تعملوا حجز.
