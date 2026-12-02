# Green Digital — ชุดซ้อมแบบทีละด่าน

เริ่มจาก users / Login ใช้ PHP + PDO + jQuery + Bootstrap 5 พร้อมไลบรารีออฟไลน์ ชื่อที่เคยเรียนยังอยู่: Store, bootstrap.php, ApiController, ?r=/api/…, id/email/password/full_name/role/active, #editForm, #grid, .view

## เริ่มวันนี้ใน XAMPP

1. แตก ZIP แล้วคัดลอกโฟลเดอร์ greendigital ไป C:\xampp\htdocs\greendigital
2. เปิด Apache และ MySQL แล้ว Import sql/greendigital.sql ใน phpMyAdmin สำหรับฐานข้อมูลใหม่
3. กรอกผู้ใช้ ID 1,2,3 เองใน users: email, full_name, role เป็น admin/staff/member ตามลำดับ ช่อง password และ recovery_hash ว่างได้ชั่วคราว active=1, session_version=1 และ created_at มีค่าเริ่มต้นให้อัตโนมัติ หรือ Import sql/users.sql แทนการกรอกเอง
4. เปิด http://localhost/greendigital/index.php **ครั้งเดียว** เพื่อตั้ง Green1234! ให้ ID 1,2,3
5. เปิด http://localhost/greendigital/public/check_db.php เพื่อผ่านด่านฐานข้อมูล
6. เปิด http://localhost/greendigital/public/ เพื่อ Login และเห็นชื่อในหน้าหลัก
7. เข้าเมนู “ด่านฝึก” ทำตามจุดตรวจทีละด่าน แล้วเก็บสำเนาหลังผ่านแต่ละส่วน

ตั้งฐานข้อมูลที่ app/core/config.php หากใช้ชื่อ/บัญชีต่างจากค่าเริ่มต้น และแก้ DSN ใน index.php ที่ root ให้ตรงกันด้วย เพราะไฟล์ตั้งรหัสผ่านนี้ตั้งใจแยกเป็นโค้ดสั้น 8 บรรทัดตามที่ผู้สอนกำหนด

หลังใช้ ให้ลบ/ย้าย root/index.php ออกจากตำแหน่งเปิดเว็บปกติ เปิดซ้ำจะรีเซ็ตรหัสทั้งสามบัญชีเป็น Green1234! ส่วนหน้าแอปอยู่ใน public/index.php

**ไม่ใช้ seed.php / first_input.php / demo.sql** ชุดนี้ไม่สร้าง hash ยาวใน SQL รหัสกู้คืนของบัญชีที่กรอกเองให้สร้างจากหน้าโปรไฟล์ภายหลัง ส่วนการสมัครผ่านหน้าเว็บจะได้รับรหัสกู้คืนทันที

## บัญชีตัวอย่างเมื่อใช้ users.sql

| อีเมล | บทบาท | รหัสผ่านหลังเปิด root/index.php |
|---|---|---|
| admin@example.test | admin | Green1234! |
| staff@example.test | staff | Green1234! |
| student@example.test | member | Green1234! |

## เลือกชุดเริ่มฝึก

ใน checkpoints มี ZIP จุดพัก 3 ชุด แต่ละชุดมีโฟลเดอร์ greendigital พร้อมไฟล์ที่ใช้ถึงด่านนั้นเท่านั้น:

- 01-database.zip: เชื่อมฐานข้อมูลและตั้งรหัสผ่าน
- 02-login.zip: Login → หน้าหลัก → Session → Logout ไม่มีไฟล์ CRUD/กราฟ
- 03-users.zip: เพิ่ม/อ่าน/แก้/ค้นหา/ระงับสมาชิก ใช้ฐานข้อมูลที่มีเฉพาะตาราง users ได้

สำหรับซ้อมวันนี้แนะนำเริ่ม 02-login.zip แล้ว 03-users.zip จากนั้นใช้ชุดเต็มเป็นต้นแบบต่อด่าน 4–8 โฟลเดอร์ของแต่ละด่านควรเก็บแยก เช่น work-stage2 และ work-stage3 อย่า Import SQL ซ้ำบนฐานข้อมูลที่มีข้อมูลแล้ว

ชุดเต็มพร้อมทุกส่วน; ZIP จุดพักไม่ได้เป็นการล็อกเมนู แต่ไม่มีไฟล์ของงานที่ยังไม่ถึงด่านจริง ทำให้ทดสอบแต่ละส่วนโดยไม่มีโค้ดงานอื่นรบกวน

## โครงสร้างความจำเดิม

```text
index.php                         UPDATE password ให้ ID 1–3
app/core/config.php               ตั้งฐานข้อมูล
app/core/bootstrap.php            session / JSON / CSRF / ตรวจข้อมูล
app/models/Store.php              PDO และ SQL ที่ใช้ร่วมกัน
app/controller/ApiController.php  เลือกงานด้วย action เดิม
app/controller/auth/login.php     โค้ด Login เดิม แยกออกเป็นไฟล์สั้น
app/controller/crud/              list / detail / save / review / delete
app/modules/users/                form.php + columns.php + save.php
app/modules/types/                แม่แบบสำหรับคัดลอกไปงานพื้นฐานอื่น
app/components/                   head / navbar / scripts / modal
app/views/pages/                  login / home / register / profile / practice
public/index.php                  หน้าเว็บและ route ?r=/api/…
public/asset/js/common.js          AJAX กลาง
public/asset/js/auth.js            ฟอร์มสมาชิก
public/asset/js/crud.js            jQuery CRUD ชุดเดียว
public/asset/js/dashboard.js       กราฟแยกต่างหาก
```

ชื่อโฟลเดอร์คงตามงานนักเรียน: **controller** และ **asset** ไม่มี s และ **config.php** ตัวเล็ก

## ส่วนที่ตัดแล้ว

- ไม่มีตรวจ localhost, REMOTE_ADDR, HTTPS, ระบบปฏิบัติการ หรือ server software ในโค้ดแอป
- ไม่มี getenv/GD_* หรือสลับ driver SQLite; ใช้ MySQL/MariaDB ทางเดียว
- ไม่มีตัวนับความพยายาม Login/ตาราง attempts
- ไม่มีตั้งค่า session cookie หลายตัวและ HTTP headers ที่ไม่เกี่ยวกับงานหน้าจอ
- ไม่มีฟังก์ชันประกอบ HTML ฟอร์มยาวใน JavaScript ใช้ form.php แบบ HTML อ่านตรง ๆ
- โหลด DataTables เฉพาะ CRUD และ Chart.js เฉพาะ Dashboard

ส่วนที่คงไว้เพื่อให้งานถูกต้อง: password_hash/verify, session, role, CSRF ในจุดกลาง, prepared statements, escape ข้อความ, ตรวจเจ้าของรายการและเงื่อนไขตรวจรับ สิ่งเหล่านี้เรียกใช้ซ้ำ ไม่เขียนใหม่ทุกหน้า

## ทดสอบทีละส่วน

อ่าน docs/แผนซ้อมวันนี้.md และ docs/คัดลอกแม่แบบ.md คู่มือรวมแบบเปิดอ่านง่ายอยู่ใน เริ่มซ้อมวันนี้.html

อย่านำ schema ไป Import ทับฐานข้อมูลเดิมที่ใช้งานอยู่ หากมี greendigital อยู่แล้ว ให้เลือกฐานข้อมูลฝึกชื่อใหม่แล้วเปลี่ยน CREATE DATABASE/USE, config.php และ root/index.php ให้ตรงกัน

ใช้ PHP 8+ พร้อม pdo_mysql, mbstring, fileinfo และให้ storage เขียนไฟล์ได้ ทดสอบจริงบน PHP 8.6 / MariaDB 13.1.2 บน macOS ยังไม่ได้ทดสอบบน Windows XAMPP ของห้องเรียน

ตัวอย่างขยะ/บทความ/เป้าหมายเพิ่มเติมอยู่ใน sql/sample.sql เป็นทางเลือก ใช้กับชุดเต็มหลังมี ID 1–3 แล้วเท่านั้น ข้อมูลทั้งหมดเป็นข้อมูลสมมติ
