# NT Beauty Spa - Hệ Thống Đặt Lịch Modern 💅✨

Hệ thống quản lý đặt lịch spa hiện đại với giao diện đẹp mắt, dễ sử dụng, chạy trên XAMPP (Apache + PHP + MySQL).

## 🌟 Tính năng nổi bật

### Giao diện hiện đại
- **Design sang trọng** với Tailwind CSS
- **Gradient màu đẹp mắt** phù hợp với ngành spa/beauty
- **Responsive design** - tương thích mọi thiết bị
- **Smooth animations** - chuyển động mượt mà
- **Toast notifications** - thông báo thân thiện
- **Modal dialogs** - form đẹp, dễ nhìn

### Chức năng quản lý
- ✅ Quản lý khách hàng (tạo mới, tìm kiếm nhanh)
- ✅ Quản lý lịch hẹn (tạo, xem, cập nhật trạng thái)
- ✅ Quản lý gói dịch vụ (theo buổi, theo năm, vĩnh viễn)
- ✅ Kiểm tra trùng lịch KTV/phòng tự động
- ✅ Cảnh báo khoảng cách tối thiểu giữa các buổi
- ✅ Dashboard thống kê realtime
- ✅ Tự động refresh mỗi 30 giây

## 📁 Cấu trúc dự án

```
newwebsite/
├── config/
│   ├── config.php        # Cấu hình database
│   └── db.php            # Kết nối PDO + helper
├── api/
│   ├── customers.php     # API khách hàng
│   ├── services.php      # API dịch vụ
│   ├── packages.php      # API gói
│   ├── appointments.php  # API lịch hẹn
│   └── availability.php  # API kiểm tra slot trống
├── public/
│   ├── index.php         # Giao diện chính
│   └── app.js            # JavaScript logic
├── sql/
│   └── schema.sql        # Cấu trúc database + seed data
└── README.md
```

## 🚀 Hướng dẫn cài đặt

### Bước 1: Chuẩn bị XAMPP

1. **Tải và cài đặt XAMPP** (Windows):
   - Download tại: https://www.apachefriends.org/
   - Cài đặt vào thư mục mặc định: `C:\xampp`

2. **Khởi động XAMPP Control Panel**
   - Start **Apache**
   - Start **MySQL**

### Bước 2: Tạo Database

1. Mở trình duyệt, truy cập: **http://localhost/phpmyadmin**

2. Tạo database mới:
   - Click tab "**Databases**"
   - Tên database: `nt_spa_booking`
   - Collation: `utf8mb4_unicode_ci`
   - Click "**Create**"

3. Import schema:
   - Chọn database `nt_spa_booking` vừa tạo
   - Click tab "**Import**"
   - Click "**Choose File**" và chọn file `sql/schema.sql`
   - Click "**Go**"
   - Đợi import hoàn tất ✓

### Bước 3: Copy code vào XAMPP

1. **Copy toàn bộ thư mục** `newwebsite` vào:
   ```
   C:\xampp\htdocs\
   ```

2. Kết quả sẽ là:
   ```
   C:\xampp\htdocs\newwebsite\
   ```

### Bước 4: Cấu hình Database (nếu cần)

Mở file `config/config.php` và kiểm tra:

```php
'db' => [
  'host' => '127.0.0.1',
  'port' => 3306,
  'name' => 'nt_spa_booking',
  'user' => 'root',     // Mặc định XAMPP
  'pass' => '',         // Mặc định XAMPP (để trống)
  'charset' => 'utf8mb4',
]
```

### Bước 5: Truy cập ứng dụng

Mở trình duyệt và truy cập:

```
http://localhost/newwebsite/public/
```

🎉 **Hoàn tất!** Bạn sẽ thấy giao diện hiện đại của hệ thống.

## 📱 Hướng dẫn sử dụng

### 1️⃣ Tạo khách hàng mới

- Click vào card "**Thêm khách mới**" ở góc phải dashboard
- Hoặc click "**Tạo mới?**" khi tìm kiếm không có kết quả
- Điền thông tin: Họ tên, SĐT, Giới tính, Ghi chú
- Click "**Tạo khách hàng**"

### 2️⃣ Đặt lịch hẹn

1. **Chọn khách hàng**:
   - Gõ tên hoặc SĐT vào ô "Tìm khách hàng"
   - Click chọn khách từ danh sách gợi ý

2. **Chọn dịch vụ**: Dropdown sẽ hiển thị tên dịch vụ, thời gian, giá

3. **Chọn gói** (nếu có): Hệ thống tự load gói còn hiệu lực của khách

4. **Chọn ngày & giờ**

5. **Chọn phòng/giường**: Hệ thống tự động lọc phòng trống

6. **Chọn KTV**: Hệ thống tự động lọc KTV rảnh

7. Click "**Tạo lịch hẹn**"

### 3️⃣ Quản lý lịch hẹn

**Xem lịch theo ngày:**
- Chọn ngày ở góc phải
- Click "**Tải**"

**Cập nhật trạng thái:**
- **Xác nhận**: Khi khách gọi xác nhận
- **Bắt đầu**: Khi khách đến và bắt đầu dịch vụ
- **Hoàn thành**: Khi hoàn tất (tự động trừ buổi nếu có gói)
- **Hủy**: Khi khách hủy lịch
- **Không đến**: Khi khách không đến

### 4️⃣ Dashboard thống kê

Theo dõi realtime:
- 📅 **Tổng lịch hôm nay**
- ⏰ **Đang phục vụ**
- ✅ **Hoàn thành**

## 🎨 Giao diện Features

### Color Scheme
- **Primary**: Purple gradient (#667eea → #764ba2)
- **Background**: Soft pink/purple/blue gradient
- **Cards**: White với shadow mềm mại
- **Hover effects**: Subtle lift + shadow

### Status Colors
- 🔵 **Đã đặt** - Blue
- 🟢 **Xác nhận** - Green
- 🟡 **Đang phục vụ** - Yellow
- 🟣 **Hoàn thành** - Purple
- 🔴 **Không đến** - Red
- ⚫ **Đã hủy** - Gray

### Animations
- ✨ Smooth page transitions
- 🎯 Toast notifications slide in/out
- 🎨 Card hover effects
- 💫 Modal fade in/out

## 🔧 API Endpoints

### Customers
```
GET  /api/customers.php?q={search}
POST /api/customers.php
```

### Services
```
GET /api/services.php
```

### Packages
```
GET  /api/packages.php?customer_id={id}
POST /api/packages.php
```

### Appointments
```
GET   /api/appointments.php?date={YYYY-MM-DD}
POST  /api/appointments.php
PATCH /api/appointments.php (update status)
```

### Availability
```
GET /api/availability.php?service_id={id}&date={YYYY-MM-DD}&start_time={HH:MM}
```

## 🛡️ Tính năng bảo vệ

### Validation
- ✅ Check trùng lịch KTV/Phòng
- ✅ Cảnh báo khoảng cách tối thiểu (min_gap_days)
- ✅ Validate số buổi còn lại trong gói
- ✅ Tự động tính end_time dựa trên duration

### Database Constraints
- Foreign keys đảm bảo tính toàn vẹn
- Indexes tối ưu query performance
- UTF8MB4 hỗ trợ tiếng Việt đầy đủ

## 📊 Sample Data

Sau khi import `schema.sql`, bạn sẽ có:

**Dịch vụ:**
- Triệt lông toàn thân (90p, 1.5tr)
- Triệt nách (30p, 200k)
- Triệt lông tay (45p, 400k)
- Triệt lông chân (60p, 600k)
- Chăm sóc da mặt (60p, 800k)
- Tẩy tế bào chết (45p, 500k)

**Nhân viên:**
- 4 KTV (các level khác nhau)
- 1 Lễ tân

**Phòng:**
- 3 Phòng Laser (L1)
- 2 Phòng Facial (L2)

## 🚀 Nâng cấp trong tương lai

### Phase 2
- [ ] Authentication & phân quyền
- [ ] Export báo cáo Excel/PDF
- [ ] Gửi SMS/Zalo nhắc lịch
- [ ] QR code check-in
- [ ] Calendar view (drag & drop)
- [ ] Quản lý ca làm việc KTV

### Phase 3
- [ ] Mobile app
- [ ] Online booking cho khách
- [ ] Tích hợp thanh toán
- [ ] CRM & marketing automation
- [ ] Multi-branch support

## 🐛 Troubleshooting

### Lỗi kết nối database
```
SQLSTATE[HY000] [1045] Access denied for user...
```
**Giải pháp**: Kiểm tra `config/config.php`, đảm bảo user/pass đúng

### Lỗi 404 Not Found
**Giải pháp**:
- Đảm bảo Apache đã start
- Kiểm tra đường dẫn: `http://localhost/newwebsite/public/`

### API trả về lỗi
**Giải pháp**:
- Mở Chrome DevTools (F12) → tab Console
- Kiểm tra Network tab xem API response
- Kiểm tra MySQL có đang chạy không

## 📞 Hỗ trợ

Nếu gặp vấn đề, hãy kiểm tra:
1. ✅ XAMPP Apache & MySQL đã start
2. ✅ Database đã import schema.sql
3. ✅ Đường dẫn file đúng: `C:\xampp\htdocs\newwebsite\`
4. ✅ PHP version >= 7.4
5. ✅ Browser cache đã clear (Ctrl+Shift+R)

## 📄 License

MIT License - Tự do sử dụng cho mục đích cá nhân và thương mại.

---

**Made with ❤️ for NT Beauty Spa**

Chúc bạn sử dụng hệ thống hiệu quả! 🌸