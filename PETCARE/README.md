# PETCARE – Đồ án cơ sở (PHP + MySQL)

## Cài đặt (XAMPP)
1. Chép thư mục `PETCARE` vào `C:\xampp\htdocs\`.
2. Bật Apache + MySQL, vào phpMyAdmin → Import file `database.sql`.
3. Nếu cần, sửa kết nối trong `config/database.php` (user/pass MySQL, `BASE_URL`).
4. Mở http://localhost/PETCARE/

## Tài khoản demo (mật khẩu: password)
- Admin: admin@petcare.vn
- User:  user@petcare.vn

## Chức năng
- User: đăng ký/đăng nhập, hồ sơ cá nhân, CRUD thú cưng (upload ảnh), xem dịch vụ, đặt/hủy lịch,
  hồ sơ sức khỏe + lịch tiêm phòng (xanh/vàng/hồng), đăng tin cứu hộ + bình luận, thông báo, chatbot minh họa.
- Admin: dashboard thống kê, quản lý người dùng (khóa/sửa/xóa), thú cưng, dịch vụ (CRUD), lịch đặt (đổi trạng thái),
  theo dõi sức khỏe, duyệt/ẩn bài cứu hộ.
- Bảo mật: PDO prepared statements, password_hash, kiểm tra quyền ADMIN/USER, escape đầu ra (htmlspecialchars).
