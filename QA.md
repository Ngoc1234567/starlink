# Kiểm thử dichvustarlink

Môi trường thử dùng WordPress 7.2, PHP 8.4.29, MariaDB 10.4, Advanced Custom Fields 6.8.13.1, Contact Form 7 6.2.6, WP Mail SMTP 4.11.0, Mailpit và Microsoft Edge. Site thử chạy tại `http://127.0.0.1:8787`. Thư đi vào Mailpit cục bộ.

## Lệnh đã chạy

```text
wp core install
wp theme activate dichvustarlink
wp plugin activate advanced-custom-fields contact-form-7 wp-mail-smtp dichvustarlink-core
wp rewrite structure '/%postname%/'
wp dvsl seed --dry-run
wp dvsl seed
wp dvsl seed
php -l <từng tệp PHP của dự án>
node --check wp-content/themes/dichvustarlink/assets/site.js
php tools/package.php
wp theme install dist/dichvustarlink.zip --force --activate
wp plugin install dist/dichvustarlink-core.zip --force --activate
```

## Kết quả

| Kiểm tra | Kết quả |
|---|---|
| PHP và JavaScript | Toàn bộ tệp PHP qua lint. JavaScript qua `node --check`. |
| Trình duyệt | Trang chủ, Viettel, FPT, Kiến thức, Liên hệ và chi tiết gói đã tải ở 360, 390, 768, 1024, 1348 và 1440 px. Mỗi trang có một H1. Không thấy tràn ngang, shortcode thô, lỗi JavaScript hoặc tài nguyên cục bộ lỗi khi chạy lượt kiểm thử này. |
| Điều hướng | Menu mobile, nút mở nhóm gói, Escape và chuyển tiêu điểm vào ô điện thoại đã được kiểm tra. Bộ lọc Camera, trang 2 của Kiến thức, mục lục, tìm kiếm gói, trạng thái không có kết quả và trang 404 hoạt động. |
| Form và Mailpit | Cả ba form gửi được thư. Trường bắt buộc và số điện thoại sai trả lỗi. Đổi gói tải đúng tên và ID. Form từ chối cặp ID gói và nhà mạng sai. Tên gói và nhà mạng bị sửa ở trình duyệt được thay bằng dữ liệu WordPress. Kiểm tra thấy thư tư vấn gói có tên, ID, nhà mạng, khu vực, URL nguồn và số điện thoại đã chuẩn hóa. Bẫy trường ẩn chặn thư thử và thao tác gửi lặp chỉ tạo một lần gửi. |
| Dữ liệu mẫu | Đã sửa lỗi ảnh banner bị nhập lại khi ACF gán ảnh cho trang. Hai lượt chạy lại trên site thử giữ nguyên tổng 52 bản ghi trong các nhóm được đếm, gồm dữ liệu mặc định của WordPress và CF7. |
| Cập nhật dữ liệu | Đã thay giá, tên gói, ảnh, hotline và Zalo bằng WP-CLI trên database thử, rồi đối chiếu giao diện và trả dữ liệu về trạng thái minh họa. Gói bị tắt trả 404, bị loại khỏi trang nhà mạng và tìm kiếm, đồng thời bị từ chối qua form và REST API. |
| Plugin phụ thuộc | Sau khi tắt lần lượt ACF, CF7 và WP Mail SMTP, trang chủ, Viettel và Liên hệ vẫn trả HTTP 200. Khi CF7 tắt, kênh hỗ trợ đã khai báo xuất hiện. Các plugin được kích hoạt lại sau khi thử. |
| Lỗi SMTP | Tạm dừng Mailpit, gửi form nhanh và xác nhận CF7 trả `mail_failed`. Mailpit đã được mở lại. |
| WP Admin và ZIP | Đã mở màn hình Cài đặt dichvustarlink và trình chỉnh sửa gói có trường giá ACF. Hai ZIP đã được nạp lại bằng trình cài của WP-CLI trên WordPress thử. Sau khi kích hoạt, trang chủ và chi tiết gói trả HTTP 200. |
| Docker Compose | Đã cung cấp cấu hình local. Môi trường này không có Docker, nên quá trình kiểm thử dùng PHP và MariaDB của máy thử. |

## Ảnh chụp

| Trang | Desktop 1348 px | Mobile 390 px |
|---|---|---|
| Trang chủ | [Ảnh desktop](qa/trang-chu-1348.jpg) | [Ảnh mobile](qa/trang-chu-390.jpg) |
| Internet Viettel | [Ảnh desktop](qa/viettel-1348.jpg) | [Ảnh mobile](qa/viettel-390.jpg) |
| Nhóm gói Viettel | [Ảnh desktop](qa/viettel-goi-cuoc-1348.jpg) | [Ảnh mobile](qa/viettel-goi-cuoc-390.jpg) |
| Internet FPT | [Ảnh desktop](qa/fpt-1348.jpg) | [Ảnh mobile](qa/fpt-390.jpg) |
| Nhóm gói FPT | [Ảnh desktop](qa/fpt-goi-cuoc-1348.jpg) | [Ảnh mobile](qa/fpt-goi-cuoc-390.jpg) |
| Chi tiết gói | [Ảnh desktop](qa/goi-cuoc-1348.jpg) | [Ảnh mobile](qa/goi-cuoc-390.jpg) |
| Kiến thức | [Ảnh desktop](qa/kien-thuc-1348.jpg) | [Ảnh mobile](qa/kien-thuc-390.jpg) |
| Liên hệ | [Ảnh desktop](qa/lien-he-1348.jpg) | [Ảnh mobile](qa/lien-he-390.jpg) |
| Form nhanh ở trang chủ |  | [Ảnh mobile](qa/tu-van-390.jpg) |

Giao diện dùng nhận diện xanh cobalt và ảnh thiết bị tạo cho dichvustarlink. Trang chủ dùng banner hai cột với form nhanh bên dưới. Viettel và FPT dùng chung template và hiển thị các nhóm gói riêng theo nhà mạng. Đã thử cả hai trang ở 390, 768 và 1348 px, gồm thứ tự nhóm gói, menu nhảy đến nhóm, form, mở Zalo và đóng mở câu hỏi thường gặp. [Trang tham chiếu Viettel](https://lapnet.vn/lap-mang-viettel/) · [Trang tham chiếu FPT](https://lapnet.vn/lap-mang-fpt/).

## Trước khi công khai

- Xác nhận tên thương hiệu, logo, số hotline, Zalo, email, giờ hỗ trợ, địa chỉ và chính sách riêng tư.
- Xác nhận thông tin từng gói về tốc độ, giá, thiết bị, điều kiện, ưu đãi và khu vực. Các gói có nhãn minh họa cần được thay trước khi đưa lên site thật.
- Cấu hình tài khoản SMTP của website và gửi thử đến hộp thư quản trị. Chỉ đường thư cục bộ qua Mailpit đã được thử trong repo.
