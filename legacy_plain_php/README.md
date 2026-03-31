# Quản lý sản phẩm (Quản lý kho)

Ứng dụng PHP + MySQL chạy trên XAMPP.

## Chức năng
- Thêm sản phẩm: tên, giá, số lượng, danh mục
- Hiển thị danh sách sản phẩm
- Cập nhật tồn kho nhanh
- Xóa sản phẩm
- Tìm kiếm theo tên
- Hiển thị trạng thái `Hết hàng` và `Sắp hết hàng (<5)`

## Cách chạy
1. Mở **XAMPP Control Panel** và bật `Apache` + `MySQL`.
2. Truy cập:
   ```
   http://localhost/Quản%20lý%20kho%20hàng/
   ```
3. Ứng dụng sẽ tự tạo database `quan_ly_kho` và bảng `products` nếu tài khoản MySQL có quyền tạo database.
4. Nếu cần nhập dữ liệu mẫu thủ công, mở `phpMyAdmin` và chạy file `database.sql`.

## Cấu trúc
- `index.php`: giao diện và xử lý CRUD
- `config.php`: cấu hình và kết nối CSDL
- `database.sql`: script tạo bảng + dữ liệu mẫu
- `assets/style.css`: giao diện
