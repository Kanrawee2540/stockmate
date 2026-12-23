# StockMate

ระบบจัดการสต็อกสินค้าบนเว็บ พัฒนาด้วย PHP + MySQL

## ฟีเจอร์
- ล็อกอิน/ออกจากระบบ (session)
- เพิ่ม แก้ไข ลบสินค้า
- จัดกลุ่มตามหมวดหมู่ (JOIN)
- แจ้งเตือนสินค้าใกล้หมดด้วยแถวสีแดง
- ความปลอดภัยพื้นฐาน: prepared statement, htmlspecialchars, CSRF token, password hash

## เทคโนโลยี
PHP, MySQL, HTML, CSS, XAMPP

## วิธีติดตั้ง
1. คัดลอกโฟลเดอร์โปรเจกต์ไปไว้ใน `htdocs` ของ XAMPP
2. เปิด phpMyAdmin แล้วนำเข้าไฟล์ `database.sql` (แท็บ Import)
3. สร้างผู้ใช้สำหรับเข้าสู่ระบบในตาราง `users` ด้วย password hash ที่สร้างจาก `password_hash()` ของ PHP
4. เปิด http://localhost/stockmate/login.php

## ผู้พัฒนา
[กานต์รวี จตุรงค์]