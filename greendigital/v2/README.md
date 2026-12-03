# Green Digital — ระบบบันทึกขยะรีไซเคิล

แปลงจากโปรเจกต์ `aging_society` (โครงสร้าง index.php?page= + views + controller AJAX + model)
ให้ใช้ฐานข้อมูล `sql/greendigital.sql`

## ไฟล์ที่คงเดิม (ไม่แก้ไขเนื้อหา)
- `core/config.php` — ค่าการเชื่อมต่อ (คัดลอกจาก `app/core/Config.php` ของ greendigital)
- `model/Store.php` — คลาสเชื่อมฐานข้อมูล PDO (Store อ่าน `../core/config.php` จึงวางไว้ที่ `core/`)

## ติดตั้ง
1. นำเข้า `sql/greendigital.sql` (สร้างฐานข้อมูล greendigital + ข้อมูลหน่วยงาน/ประเภทขยะเริ่มต้น)
2. แก้ `core/config.php` ถ้า host/user/password ไม่ตรงกับเครื่อง
3. เปิด `test_db.php` เพื่อตรวจการเชื่อมต่อ
4. เปิด `index.php?page=register` — **ผู้สมัครคนแรกของระบบจะได้สิทธิ์ผู้ดูแลระบบ (admin)** อัตโนมัติ
5. โฟลเดอร์ `uploads/` ต้องให้เว็บเซิร์ฟเวอร์เขียนได้

## บทบาท
| บทบาท | ทำอะไรได้ |
|---|---|
| member | บันทึกการส่งขยะ (แก้/ลบได้ก่อนตรวจรับ), ตั้งเป้าหมายรายเดือน, แจ้งปัญหา, แก้ข้อมูลส่วนตัว |
| staff | + ตรวจรับ/ไม่ผ่าน รายการขยะ, ตอบข้อความ, จัดการหน่วยงาน ประเภทขยะ ข่าวสาร |
| admin | + จัดการผู้ใช้, ลบหน่วยงาน/ประเภทขยะ, ลบรายการที่ตรวจรับแล้ว |

## โครงสร้าง
```
index.php                 ตัวเลือกหน้า (router) + ตรวจสิทธิ์รายหน้า
core/config.php           (คงเดิม)  core/bootstrap.php  ฟังก์ชันช่วย, session, CSRF, ตรวจข้อมูล, อัปโหลด
model/Store.php           (คงเดิม)  Model.php + User, Organization, WasteType(types), Record, Content, Report, Goal
controller/<ตาราง>/*.php  AJAX ตอบ JSON {status, message}
controller/search_api.php ค้นหาแล้วส่ง HTML แถวตารางกลับ
views/*.php               หน้าเว็บ  views/form/*.php ฟอร์มใน Modal  views/table/*.php แถวตาราง
assets/js/app.js          Modal / ส่งฟอร์ม / ลบ / ค้นหา (แนบ CSRF token อัตโนมัติ)
```

## ตารางในฐานข้อมูลที่ใช้
users, organizations, types, records, contents, reports, goals
