# Quản lý sản phẩm (Quản lý kho) - Laravel MVC

Bài tập đã được triển khai bằng **Laravel Framework** theo đúng yêu cầu:

- **MVC**: `Route -> Controller -> Model -> View`
- **MySQL + Migration**
- **Blade** cho giao diện
- **Bootstrap 5** cho UI
- Có **Validation** dữ liệu
- Có `@csrf` trong tất cả form xử lý dữ liệu

## Chức năng

- Thêm sản phẩm: `name`, `price`, `quantity`, `category`
- Hiển thị danh sách sản phẩm
- Tìm kiếm theo tên
- Cập nhật tồn kho nhanh
- Xóa sản phẩm
- Hiển thị trạng thái:
  - `Hết hàng`
  - `Sắp hết hàng (<5)`

## Cấu trúc chính

- `routes/web.php`: khai báo route
- `app/Http/Controllers/ProductController.php`: xử lý nghiệp vụ
- `app/Models/Product.php`: model Eloquent
- `app/Http/Requests/*`: validation request
- `resources/views/products/index.blade.php`: giao diện Blade
- `database/migrations/*create_products_table.php`: migration bảng `products`

## Cách chạy trên XAMPP

1. Bật **Apache** và **MySQL** trong XAMPP.
2. Mở terminal tại thư mục project:
   ```bash
   cd /Applications/XAMPP/xamppfiles/htdocs/quanlykhohang
   composer install
   php artisan migrate
   ```
3. Truy cập:
   - `http://localhost/quanlykhohang`
   - Nếu máy chưa bật rewrite: `http://localhost/quanlykhohang/public`

## Ghi chú

- Project PHP cũ đã được lưu tại thư mục `legacy_plain_php/`.
- CSDL đang dùng mặc định: `quan_ly_kho` với tài khoản MySQL `root` và mật khẩu rỗng.

