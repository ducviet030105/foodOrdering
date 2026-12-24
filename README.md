# Laravel Project

## 1. Giới thiệu

Dự án được xây dựng trên nền tảng **Laravel Framework 13**, sử dụng PHP 8.3 trở lên. Laravel cung cấp kiến trúc MVC, hỗ trợ xây dựng ứng dụng web với khả năng mở rộng và bảo trì tốt.

## 2. Công nghệ sử dụng

| Công nghệ | Phiên bản |
|---|---|
| PHP | ^8.3 |
| Laravel Framework | ^13.17 |
| Laravel Tinker | ^3.0 |
| Composer | 2.x |
| Node.js | Theo yêu cầu của Vite |
| NPM | Đi kèm Node.js |

## 3. Thư viện PHP

### Dependencies

| Thư viện | Phiên bản | Mục đích |
|---|---|---|
| laravel/framework | ^13.17 | Framework chính |
| laravel/tinker | ^3.0 | Tương tác với ứng dụng qua CLI |

### Development Dependencies

| Thư viện | Phiên bản | Mục đích |
|---|---|---|
| barryvdh/laravel-ide-helper | ^3.8 | Hỗ trợ gợi ý code trong IDE |
| fakerphp/faker | ^1.23 | Tạo dữ liệu giả |
| laravel/pail | ^1.2.5 | Theo dõi log ứng dụng |
| laravel/pao | ^1.0.6 | Công cụ hỗ trợ phát triển Laravel |
| laravel/pint | ^1.27 | Chuẩn hóa định dạng code PHP |
| mockery/mockery | ^1.6 | Mock đối tượng khi kiểm thử |
| nunomaduro/collision | ^8.6 | Hiển thị lỗi CLI trực quan |
| phpunit/phpunit | ^12.5.12 | Unit Testing và Feature Testing |

## 4. Yêu cầu hệ thống

- PHP >= 8.3.
- Composer 2.x.
- Node.js và NPM.
- Các PHP extensions cần thiết cho Laravel 13.
- Database: SQLite hoặc hệ quản trị cơ sở dữ liệu được Laravel hỗ trợ.

## 5. Cài đặt dự án

### Bước 1: Clone repository

```bash
git clone <repository-url>
cd <project-folder>
```

### Bước 2: Cài đặt thư viện PHP

```bash
composer install
```

### Bước 3: Tạo file môi trường

```bash
cp .env.example .env
```

Trên Windows CMD:

```cmd
copy .env.example .env
```

### Bước 4: Tạo Application Key

```bash
php artisan key:generate
```

### Bước 5: Cấu hình Database

Chỉnh sửa thông tin kết nối database trong file `.env` theo môi trường sử dụng.

### Bước 6: Chạy Migration

```bash
php artisan migrate
```

### Bước 7: Cài đặt thư viện Frontend

```bash
npm install
```

### Bước 8: Chạy dự án

Chạy backend:

```bash
php artisan serve
```

Chạy frontend ở chế độ phát triển:

```bash
npm run dev
```

Build frontend:

```bash
npm run build
```

## 6. Kiểm thử

Chạy toàn bộ test:

```bash
php artisan test
```

Hoặc:

```bash
composer test
```

## 7. Chuẩn hóa code

Sử dụng Laravel Pint để kiểm tra và định dạng code:

```bash
./vendor/bin/pint
```

Trên Windows:

```bash
vendor/bin/pint
```

## 8. Một số lệnh Artisan thường dùng

```bash
php artisan make:controller ExampleController
php artisan make:model Example
php artisan make:migration create_examples_table
php artisan make:middleware ExampleMiddleware
php artisan make:request ExampleRequest
php artisan route:list
php artisan migrate:fresh
php artisan optimize:clear
```

## 9. License

Dự án sử dụng giấy phép MIT theo cấu hình Laravel mặc định.