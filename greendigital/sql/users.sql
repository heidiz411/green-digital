-- ทางเลือกสำหรับเตรียมบัญชีฝึก แทนการกรอกเองทีละแถวใน phpMyAdmin
USE greendigital;
INSERT INTO users (id,email,full_name,role) VALUES
(1,'admin@example.test','ผู้ดูแลฝึกซ้อม','admin'),
(2,'staff@example.test','เจ้าหน้าที่ตรวจรับ','staff'),
(3,'student@example.test','นักเรียนฝึกซ้อม','member');
-- เปิด /greendigital/index.php หลังเพิ่มข้อมูล เพื่อตั้ง password ทั้งสาม ID
