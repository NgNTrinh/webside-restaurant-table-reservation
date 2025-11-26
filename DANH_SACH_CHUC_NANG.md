# DANH SÁCH CHỨC NĂNG HỆ THỐNG ĐẶT BÀN NHÀ HÀNG

## TỔNG QUAN HỆ THỐNG
Hệ thống quản lý đặt bàn nhà hàng với 3 vai trò chính:
- **Admin**: Quản trị viên toàn quyền
- **Restaurant**: Chủ nhà hàng
- **Customer**: Khách hàng

---

##  CHỨC NĂNG FRONTEND (NGƯỜI DÙNG)

### 1. Trang Chủ & Tìm Kiếm
-  **Xem danh sách nhà hàng** với thông tin cơ bản
-  **Tìm kiếm nhà hàng** theo:
  - Tên nhà hàng
  - Danh mục nhà hàng
  - Danh mục món ăn
  - Trạng thái (đang hoạt động/đóng cửa)
  - Địa chỉ
-  **Lọc nhà hàng** theo nhiều tiêu chí
-  **Xem nhà hàng theo danh mục** (trang con theo category)

### 2. Chi Tiết Nhà Hàng
-  **Xem thông tin chi tiết nhà hàng**:
  - Tên, mô tả, địa chỉ, số điện thoại
  - Giờ mở/đóng cửa
  - Ngày hoạt động trong tuần
  - Trạng thái (đang mở/đóng cửa)
-  **Xem hình ảnh nhà hàng** (Gallery)
-  **Xem menu món ăn** với:
  - Hình ảnh, tên, giá
  - Mô tả món
  - Phân loại theo danh mục món ăn
  - Lọc món theo danh mục
-  **Xem danh sách bàn** với thông tin:
  - Tên bàn
  - Số chỗ ngồi
  - Loại bàn (indoor, outdoor, VIP)
  - Trạng thái bàn (available, reserved, occupied)
  - Thông tin đặt bàn (nếu có)
-  **Xem đánh giá và bình luận**:
  - Xem tất cả đánh giá với rating (1-5 sao)
  - Xem bình luận từ khách hàng
  - Xem điểm trung bình và tổng số đánh giá
-  **Xem nhà hàng liên quan** (cùng danh mục)

### 3. Đặt Bàn
-  **Chọn ngày và giờ đặt bàn**:
  - Chọn từ lịch
  - Xem các khung giờ có sẵn (11:00, 13:00, 15:00, 17:00, 19:00, 21:00)
  - Xem số bàn còn trống theo từng khung giờ (AJAX)
-  **Kiểm tra tính khả dụng của bàn**:
  - Xem danh sách bàn khả dụng theo ngày/giờ
  - Xem danh sách bàn đã được đặt (với lý do)
  - Quy tắc 4 giờ: Bàn đã đặt trong vòng 4 giờ trước/sau không thể đặt
-  **Chọn bàn** (có thể chọn nhiều bàn)
-  **Chọn món ăn từ menu** (tùy chọn):
  - Xem menu với hình ảnh và giá
  - Chọn số lượng từng món
  - Tính tổng tiền tự động
-  **Nhập thông tin đặt bàn**:
  - Họ tên
  - Email
  - Số điện thoại
  - Số lượng khách
  - Ghi chú (tùy chọn)
-  **Xác nhận và gửi đơn đặt bàn**
-  **Xem thông báo kết quả** (thành công/thất bại)

### 4. Quản Lý Đơn Đặt Bàn (Customer)
-  **Xem danh sách đơn đặt bàn của mình**:
  - Tất cả đơn đã đặt
  - Sắp xếp theo ngày giờ (mới nhất trước)
  - Phân trang
-  **Xem chi tiết đơn đặt bàn**:
  - Thông tin nhà hàng
  - Ngày, giờ, số lượng khách
  - Danh sách bàn đã đặt
  - Danh sách món đã chọn (nếu có)
  - Tổng tiền
  - Trạng thái đơn (Chờ xác nhận, Đã xác nhận, Hoàn thành)
  - Thông tin liên hệ

### 5. Đánh Giá Nhà Hàng
-  **Đánh giá nhà hàng** (sau khi có đơn hoàn thành):
  - Đánh giá từ 1-5 sao
  - Viết bình luận (tối đa 1000 ký tự)
  - Mỗi khách hàng chỉ đánh giá 1 lần/nhà hàng
-  **Chỉnh sửa đánh giá** của mình
-  **Xóa đánh giá** của mình

---

##  CHỨC NĂNG XÁC THỰC

### 1. Đăng Ký
-  Đăng ký tài khoản mới


### 2. Đăng Nhập
-  Đăng nhập bằng email/password
-  Ghi nhớ đăng nhập

### 3. Đăng Xuất
-  Đăng xuất khỏi hệ thống

### 4. Quên Mật Khẩu
-  Yêu cầu reset mật khẩu
-  Đặt lại mật khẩu mới

---

##  CHỨC NĂNG ADMIN

### 1. Quản Lý Danh Mục Nhà Hàng (Categories)
-  **Xem danh sách danh mục**
-  **Tạo danh mục mới**:
  - Tên danh mục
  - Mô tả
  - Danh mục cha (hỗ trợ danh mục con)
  - Hình ảnh
-  **Chỉnh sửa danh mục**
-  **Xóa danh mục**

### 2. Quản Lý Danh Mục Món Ăn (Food Categories)
-  **Xem danh sách danh mục món ăn**
-  **Tạo danh mục món ăn mới**:
  - Tên danh mục
  - Mô tả
  - Hình ảnh
-  **Chỉnh sửa danh mục món ăn**
-  **Xóa danh mục món ăn**

### 3. Quản Lý Nhà Hàng
-  **Xem danh sách tất cả nhà hàng**
-  **Xem chi tiết nhà hàng**
-  **Tạo nhà hàng mới** (nếu cần)
-  **Chỉnh sửa nhà hàng** (nếu cần)
-  **Xóa nhà hàng**

### 4. Quản Lý Người Dùng
-  **Xem danh sách tất cả người dùng**:
  - Thông tin cơ bản
  - Vai trò (role)
  - Danh sách nhà hàng quản lý (nếu là restaurant)
  - Phân trang
-  **Xem chi tiết người dùng**
-  **Cập nhật thông tin người dùng**:
  - Tên
  - Email
  - Mật khẩu (tùy chọn)
-  **Thay đổi quyền (role)** của người dùng:
  - customer
  - restaurant
  - admin
-  **Xóa người dùng**:
  - Tự động xóa các nhà hàng liên quan (nếu là restaurant)
  - Không cho phép xóa chính mình

### 5. Quản Lý Đơn Đặt Bàn
-  **Xem danh sách tất cả đơn đặt bàn**:
  - Tất cả đơn từ mọi nhà hàng
  - Thông tin chi tiết: nhà hàng, khách hàng, ngày giờ, trạng thái
  - Phân trang
-  **Xem chi tiết đơn đặt bàn**:
  - Tất cả thông tin đặt bàn
  - Danh sách bàn
  - Danh sách món ăn
  - Tổng tiền
-  **Chỉnh sửa đơn đặt bàn**:
  - Thay đổi ngày, giờ
  - Thay đổi bàn
  - Thêm/xóa/sửa món ăn
  - Cập nhật thông tin khách hàng
-  **Cập nhật trạng thái đơn**:
  - Chờ xác nhận
  - Đã xác nhận
  - Hoàn thành
-  **Xóa đơn đặt bàn**

---

##  CHỨC NĂNG RESTAURANT (CHỦ NHÀ HÀNG)

### 1. Quản Lý Nhà Hàng
-  **Xem danh sách nhà hàng của mình**
-  **Xem chi tiết nhà hàng**
-  **Tạo nhà hàng mới** với đầy đủ thông tin:
  - Tên nhà hàng
  - **Mô tả** (rich text editor - in đậm, xuống dòng, định dạng)
  - Địa chỉ
  - Số điện thoại
  - Ngày mở cửa (có thể chọn nhiều ngày)
  - Ngày đóng cửa (có thể chọn nhiều ngày)
  - Giờ mở cửa / Giờ đóng cửa
  - Danh mục nhà hàng
  - Tổng ngày hoạt động (tùy chọn)
  - Hình ảnh
  - Trạng thái (đang hoạt động/đóng cửa)
-  **Chỉnh sửa nhà hàng** (tương tự như tạo mới)
-  **Xóa nhà hàng** của mình

### 2. Quản Lý Menu Món Ăn
-  **Xem danh sách món ăn** của nhà hàng
-  **Tạo món ăn mới**:
  - Tên món
  - Danh mục món ăn
  - Giá
  - Mô tả
  - Hình ảnh
  - Trạng thái (còn hàng/hết hàng)
-  **Chỉnh sửa món ăn**
-  **Xóa món ăn**

### 3. Quản Lý Bàn
-  **Xem danh sách bàn** của nhà hàng
-  **Tạo bàn mới**:
  - Tên bàn
  - Loại bàn (indoor, outdoor, VIP)
  - Số chỗ ngồi
  - Trạng thái (available, occupied, reserved)
  - Ghi chú (tùy chọn)
-  **Xóa bàn**

### 4. Quản Lý Hình Ảnh (Gallery)
-  **Xem danh sách hình ảnh** của nhà hàng
-  **Thêm hình ảnh** vào gallery

### 5. Quản Lý Đơn Đặt Bàn
-  **Xem danh sách đơn đặt bàn** của nhà hàng:
  - Chỉ xem đơn của nhà hàng mình quản lý
  - Lọc theo trạng thái
  - Phân trang
-  **Xem chi tiết đơn đặt bàn**
-  **Chỉnh sửa đơn đặt bàn** (nếu cần)
-  **Cập nhật trạng thái đơn**:
  - Chờ xác nhận → Đã xác nhận
  - Đã xác nhận → Hoàn thành
-  **Xóa đơn đặt bàn** (nếu cần)


---

##  CHỨC NĂNG BẢO MẬT & PHÂN QUYỀN

### 1. Phân Quyền Theo Role
-  **Admin**: Toàn quyền truy cập
-  **Restaurant**: Chỉ quản lý nhà hàng của mình
-  **Customer**: Chỉ xem và đặt bàn, xem đơn của mình

### 2. Middleware Bảo Vệ
-  `auth`: Yêu cầu đăng nhập
-  `role:admin`: Chỉ admin
-  `roleOrOwner`: Admin hoặc chủ sở hữu
-  `reservation.role`: Kiểm tra quyền đặt bàn
-  `reservation.permission`: Kiểm tra quyền xem/chỉnh sửa đơn


---


### 2. Đánh Giá Nhà Hàng
-  Tính điểm trung bình rating
-  Đếm tổng số đánh giá
-  Hiển thị phân bố sao

---

##  CHỨC NĂNG HỆ THỐNG

### 1. Quản Lý File
-  Upload hình ảnh (jpeg, png, jpg, gif, svg, webp)
-  Lưu trữ trong thư mục `public/uploads/`
-  Tổ chức theo loại: restaurants, menus, galleries, categories

---

##  GHI CHÚ KỸ THUẬT

### Công Nghệ Sử Dụng
- **Framework**: Laravel
- **Frontend**: Bootstrap 5, jQuery
- **Database**: MySQL/MariaDB
- **Authentication**: Laravel Auth
- **File Storage**: Local storage
- **Rich Text Editor**: Custom HTML editor với contenteditable

### Quy Tắc Nghiệp Vụ
1. **Quy tắc 4 giờ**: Bàn đã đặt không thể đặt lại trong vòng 4 giờ trước/sau
2. **Đánh giá**: Chỉ khách hàng có đơn hoàn thành mới được đánh giá
3. **Một đánh giá/nhà hàng**: Mỗi khách hàng chỉ đánh giá 1 lần/nhà hàng
4. **Trạng thái bàn**: available → reserved → occupied
5. **Trạng thái đơn**: Chờ xác nhận → Đã xác nhận → Hoàn thành

---

