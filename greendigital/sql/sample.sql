-- เพิ่มหลังสร้างบัญชี ID 1–3 และตั้งรหัสผ่านแล้ว
USE greendigital;
INSERT INTO contents(title,body,active,created_at) VALUES ('แยกขยะก่อนส่งรีไซเคิล','ล้างขวดให้สะอาด แยกฝา และทำให้แห้งก่อนนำมาชั่งน้ำหนัก บันทึกข้อมูลตามจริงและรอเจ้าหน้าที่ตรวจรับ',1,CURRENT_TIMESTAMP);
INSERT INTO records(user_id,org_id,type_id,weight,price,record_date,note,status,reviewer_id,created_at) VALUES (3,1,1,12.5,8,DATE_SUB(CURRENT_DATE,INTERVAL 0 DAY),'ข้อมูลสมมติสำหรับฝึกซ้อม','approved',2,CURRENT_TIMESTAMP);
INSERT INTO records(user_id,org_id,type_id,weight,price,record_date,note,status,reviewer_id,created_at) VALUES (3,1,2,20,4,DATE_SUB(CURRENT_DATE,INTERVAL 12 DAY),'ข้อมูลสมมติสำหรับฝึกซ้อม','approved',2,CURRENT_TIMESTAMP);
INSERT INTO records(user_id,org_id,type_id,weight,price,record_date,note,status,reviewer_id,created_at) VALUES (3,2,3,3.2,30,DATE_SUB(CURRENT_DATE,INTERVAL 35 DAY),'ข้อมูลสมมติสำหรับฝึกซ้อม','approved',2,CURRENT_TIMESTAMP);
INSERT INTO records(user_id,org_id,type_id,weight,price,record_date,note,status,reviewer_id,created_at) VALUES (3,2,1,8,8,DATE_SUB(CURRENT_DATE,INTERVAL 50 DAY),'ข้อมูลสมมติสำหรับฝึกซ้อม','approved',2,CURRENT_TIMESTAMP);
INSERT INTO records(user_id,org_id,type_id,weight,price,record_date,note,status,reviewer_id,created_at) VALUES (3,1,2,5,4,DATE_SUB(CURRENT_DATE,INTERVAL 0 DAY),'ข้อมูลสมมติสำหรับฝึกซ้อม','pending',NULL,CURRENT_TIMESTAMP);
INSERT INTO goals(user_id,month,target) VALUES (3,DATE_FORMAT(CURRENT_DATE,'%Y-%m'),50);
