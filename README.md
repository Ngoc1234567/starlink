# dichvustarlink

Website WordPress tiếng Việt để tìm hiểu Internet Viettel và FPT, xem gói theo nhu cầu, đọc kiến thức và gửi yêu cầu tư vấn. Theme classic phụ trách giao diện. Plugin Core quản lý gói cước, giải pháp, trường dữ liệu và kết nối Contact Form 7.

## Tệp bàn giao

- [Theme dichvustarlink](dist/dichvustarlink.zip)
- [Plugin dichvustarlink Core](dist/dichvustarlink-core.zip)
- [Mẫu ba form CF7](wp-content/plugins/dichvustarlink-core/FORM-CF7.md)
- [Kiểm thử và ảnh chụp](QA.md)

## Chạy thử cục bộ

Dùng Docker Compose hoặc một WordPress sạch chạy PHP 8.4, MySQL/MariaDB và có hỗ trợ xử lý ảnh GD hoặc Imagick. WordPress 6.6 trở lên là mức tối thiểu của mã dự án. Dùng bản WordPress và PHP đáp ứng yêu cầu của các plugin đang cài. Bản CF7 đã kiểm thử cần PHP 8.3 trở lên. Nhà phát triển có thể chạy cùng phiên bản PHP trong môi trường XAMPP hoặc dùng Docker bên dưới.

```sh
docker compose up -d wordpress mailpit
```

Mở `http://localhost:8080`, hoàn tất màn hình cài đặt WordPress và chọn tiếng Việt. Nếu WordPress báo thiếu gói ngôn ngữ, cài tiếng Việt trong WP Admin khi có Internet. Sau đó chạy từ repo:

```sh
docker compose run --rm cli wp plugin install advanced-custom-fields contact-form-7 wp-mail-smtp --activate
docker compose run --rm cli wp plugin activate dichvustarlink-core
docker compose run --rm cli wp theme activate dichvustarlink
docker compose run --rm cli wp rewrite structure '/%postname%/'
docker compose run --rm cli wp dvsl seed --dry-run
docker compose run --rm cli wp dvsl seed
```

Mở `http://localhost:8080` để xem web và `http://localhost:8025` để xem thư thử. WordPress và Mailpit chỉ mở cổng trên loopback. Các mật khẩu trong Compose dùng cho cơ sở dữ liệu thử. Dừng dịch vụ với `docker compose stop`.

Nếu dùng WordPress cục bộ có sẵn, sao chép hai thư mục dự án vào vị trí tương ứng trong `wp-content`. Bật `WP_ENVIRONMENT_TYPE` là `local` trong `wp-config.php`, chạy các lệnh `wp` ở trên từ thư mục WordPress, rồi đặt `tools/local-mail.php` vào `wp-content/mu-plugins/dvsl-local-mail.php`. File đó đặt máy chủ nhận thư thử ở `127.0.0.1:1025` hoặc máy chủ được chỉ định trong `DVSL_SMTP_HOST`. Chạy Mailpit trước khi thử gửi.

Lệnh seed chỉ chạy ở local, development hoặc staging. Staging yêu cầu `--mail-from` và `--mail-to` là địa chỉ đã chuẩn bị để kiểm thử. Dữ liệu có slug trùng được giữ, giá gói mẫu để trống và website không tự thêm hotline. Dữ liệu thử gồm 5 trang chính, 1 trang chính sách minh họa, 4 giải pháp, 12 gói và 13 bài. Bản WordPress sạch thường có bài mặc định, có thể chuyển bài đó thành bản nháp để kiểm tra chính xác phân trang 12 + 1.

## Cài trên hosting qua WP Admin

1. Sao lưu file và database của site hiện tại. Tạo staging nếu hosting hỗ trợ và thử trước khi chuyển cấu hình thật.
2. Trong **Plugins → Cài mới**, kiểm tra các plugin đang hoạt động. Cài Advanced Custom Fields Free nếu chưa có ACF hoạt động, Contact Form 7 và WP Mail SMTP từ kho chính thức. Nếu hosting đang dùng một plugin SMTP khác, kiểm tra cấu hình hiện có và chọn một plugin gửi thư duy nhất. Tải `dichvustarlink-core.zip` qua **Tải plugin lên** rồi kích hoạt.
3. Trong **Giao diện → Giao diện → Tải giao diện lên**, tải `dichvustarlink.zip`, xem trước rồi kích hoạt trên staging.
4. Tạo các trang **Trang chủ**, **Internet Viettel** (`lap-mang-viettel`), **Internet FPT** (`lap-mang-fpt`), **Kiến thức** (`kien-thuc`) và **Liên hệ** (`lien-he`). Chọn template **Nhà mạng dichvustarlink** cho hai trang nhà mạng, **Kiến thức dichvustarlink** và **Liên hệ dichvustarlink** cho hai trang còn lại.
5. Trong **Cài đặt → Đọc**, chọn **Một trang tĩnh** và đặt **Trang chủ**. Trang Kiến thức dùng template riêng, vì vậy để ô **Trang bài viết** trống hoặc giữ trang bài viết hiện có của site.
6. Trong **Giao diện → Menu**, gán menu vào vị trí **Điều hướng chính**. Tạo các mục con với liên kết tới nhóm gói của trang nhà mạng, ví dụ `#nhom-mesh` và `#nhom-truyen-hinh`. Đi tới **Cài đặt → Đường dẫn tĩnh** và lưu lại để tạo quy tắc gói cước. Giữ cấu trúc permalink hiện hành của site có nội dung.
7. Trong **Cài đặt → dichvustarlink**, nhập tên thương hiệu, hotline đã xác minh, URL Zalo, email, giờ hỗ trợ, địa chỉ, trang chính sách đã duyệt và chọn ba form. Khi lưu URL Zalo, các nút **Tư vấn** mở Zalo trong tab mới. Hai nút ở góc dưới bên trái xuất hiện theo thông tin đã lưu. Logo dùng phần **Nhận diện site**. Thay ảnh từ Media Library và đặt mô tả alt theo nội dung ảnh.

Qua DirectAdmin có thể giải nén hai ZIP riêng lẻ và tải thư mục `dichvustarlink` vào `wp-content/themes/`, cùng `dichvustarlink-core` vào `wp-content/plugins/`, rồi kích hoạt trong WP Admin. Thao tác trên đúng thư mục WordPress đã xác minh. Không thay toàn bộ `public_html` hoặc tải kèm database cục bộ.

## Chỉnh nội dung

- Tại **Đối tác**, thêm tên, chọn logo trong Thư viện và nhập website nếu có. Trong **Trang chủ → Banner và nội dung trang chủ**, dùng **Hiển thị đối tác**, **Tiêu đề mục đối tác** và **Đối tác hiển thị** để bật/tắt, chọn và kéo thả thứ tự logo. Chỉ đối tác đã xuất bản và có logo hợp lệ được hiển thị. Để trống danh sách để ẩn khối. Các logo mẫu chỉ được nạp bằng lệnh seed ở môi trường thử; khi triển khai hosting, tạo đối tác và chọn danh sách trong WP Admin.
- Tại trang chủ, dùng nhóm **Banner và nội dung trang chủ** để thay tiêu đề, đoạn mô tả, ảnh, bài nổi bật và giải pháp. Cụm nhấn màu phải xuất hiện nguyên văn trong tiêu đề.
- Tại **Gói cước**, tạo mỗi gói với một nhà mạng, nhóm gói, giá, tốc độ, thiết bị, điều kiện và trạng thái **Đang mở tư vấn**. Để trống giá để hiện **Liên hệ**. Dùng trường **Thứ tự** để sắp xếp. Khi bỏ trạng thái mở, gói được bỏ khỏi trang nhà mạng, tìm kiếm và luồng gửi yêu cầu.
- Tại trang nhà mạng, chọn đúng nhà mạng và tối đa hai gói nổi bật cùng mạng. Khu vực dùng mỗi dòng một địa danh. Có thể thêm `| URL` sau địa danh. Chỉ thêm khu vực đã xác minh. Dùng block **Chi tiết** trong Gutenberg cho các câu hỏi đóng mở.
- Tại **Giải pháp**, sửa tên, trích đoạn, ảnh đại diện, lợi ích và nhóm gói hoặc URL đích. Tại **Bài viết**, dùng chuyên mục **Internet & Wi-Fi**, **Tin tức**, **Camera** và **Truyền hình**. Các bộ lọc dùng slug `internet-wifi`, `tin-tuc`, `camera`, `truyen-hinh`.
- Ảnh minh họa được tạo cho dự án. Thay ảnh thiết bị nếu cần hình đúng với dịch vụ thực tế. Xác nhận giá, tốc độ, chính sách, hotline, email và địa bàn trước khi công khai. Thay hoặc bỏ các gói được gắn nhãn minh họa.

## Email

Tạo ba form theo [mẫu CF7](wp-content/plugins/dichvustarlink-core/FORM-CF7.md), gán đúng loại trong Cài đặt và điền hộp thư nhận. Trong **WP Mail SMTP**, chọn phương thức gửi của nhà cung cấp và đặt địa chỉ From đã xác minh, trùng địa chỉ From trong CF7. Lưu thông tin xác thực qua giao diện đã được cấp quyền hoặc cấu hình bí mật của hosting. Bật tính năng chống spam mà nhà cung cấp hỗ trợ nếu cần tăng cường ngoài bẫy trường ẩn đã tích hợp. Sau khi cấu hình, gửi **Email Test** trong WP Mail SMTP và thử gửi đủ ba form. Xác nhận hộp thư nhận có trường khu vực và tên gói đúng. Cấu hình SMTP thực tế cần do chủ website thực hiện.

## Cache và khôi phục

Sau khi cập nhật giao diện hoặc nội dung, dùng **LiteSpeed Cache → Toolbox → Purge → Purge All** nếu site có LiteSpeed Cache, rồi mở cửa sổ ẩn danh để kiểm tra luồng tư vấn. Xóa cache CDN cho các trang đã đổi nếu có. Nếu cần quay lại, kích hoạt theme trước đó, vô hiệu hóa Core nếu không còn cần CPT, và khôi phục file riêng đã thay từ bản sao lưu. Chỉ phục hồi database khi tình trạng yêu cầu và sau khi kiểm tra dữ liệu mới cần giữ. Khi kích hoạt lại Core, gói cước hiện có sẽ xuất hiện lại trong quản trị.

## Đóng gói lại

Chạy `php tools/package.php` với extension ZIP đã bật. Hai ZIP chứa riêng thư mục theme và plugin dự án. Thư mục `.local` dùng để thử và được bỏ qua trong Git.
