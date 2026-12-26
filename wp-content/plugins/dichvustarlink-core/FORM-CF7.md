# Mẫu Contact Form 7 cho dichvustarlink

Tạo ba form trong Contact Form 7. Dán nội dung từng mục **Biểu mẫu** vào tab Form, sau đó sao chép tiêu đề và nội dung vào tab Mail.
Đặt To là hộp thư tiếp nhận của bạn. Đặt From là `dichvustarlink <email-da-xac-minh>`. Để trống Additional headers, File attachments và tắt Mail (2). Chọn địa chỉ From cùng cấu hình gửi SMTP. Tắt chế độ thư HTML nếu sao chép nội dung thuần văn bản bên dưới.
Giữ nguyên tên các trường và `{{dvsl_privacy}}`. Plugin Core điền thông tin chính sách, xác minh gói theo dữ liệu đang mở, chuẩn hóa số điện thoại và bỏ query khỏi đường dẫn nguồn.
Trong **Additional Settings**, thêm `do_not_store: true` nếu không lưu bản sao thông tin ở WordPress. Sau khi lưu, vào **Cài đặt → dichvustarlink** và chọn đúng ba form. Cài đặt thêm chính sách riêng tư đã duyệt.

## Tư vấn nhanh

Biểu mẫu

```html
<div class="quick-fields"><label> Số điện thoại <span aria-hidden="true">*</span>[tel* phone autocomplete:tel placeholder "VD 0912 345 678"]</label><span hidden aria-hidden="true">[text dvsl-website tabindex:-1 autocomplete:off]</span>[hidden source]<div class="form-submit">{{dvsl_privacy}}[submit class:button class:button-primary "Đăng ký tư vấn"]</div></div>
```

Tiêu đề và nội dung email

```text
[dichvustarlink] Tư vấn nhanh

Điện thoại: [phone]
Nguồn: [source]
```

## Tư vấn gói cước

Biểu mẫu

```html
<div class="form-grid"><label> Số điện thoại <span aria-hidden="true">*</span>[tel* phone autocomplete:tel placeholder "VD 0912 345 678"]</label><label> Khu vực lắp đặt <span aria-hidden="true">*</span>[text* region autocomplete:address-level2 maxlength:150 placeholder "Quận/huyện, tỉnh/thành"]</label><label> Tên cá nhân hoặc doanh nghiệp [text customer-name autocomplete:name maxlength:150 placeholder "Họ tên hoặc tên doanh nghiệp"]</label></div><span hidden aria-hidden="true">[text dvsl-website tabindex:-1 autocomplete:off]</span>[hidden source][hidden provider][hidden plan-id][hidden plan-name]<div class="form-submit">{{dvsl_privacy}}[submit class:button class:button-primary "Đăng ký tư vấn"]</div>
```

Tiêu đề và nội dung email

```text
[dichvustarlink] Yêu cầu tư vấn – [provider] – [plan-name]

Điện thoại: [phone]
Khu vực: [region]
Tên: [customer-name]
Nhà mạng: [provider]
Mã gói: [plan-id]
Gói cước: [plan-name]
Nguồn: [source]
```

## Liên hệ tư vấn

Biểu mẫu

```html
<div class="form-grid"><label> Số điện thoại <span aria-hidden="true">*</span>[tel* phone autocomplete:tel placeholder "VD 0912 345 678"]</label><label> Khu vực lắp đặt <span aria-hidden="true">*</span>[text* region autocomplete:address-level2 maxlength:150 placeholder "Quận/huyện, tỉnh/thành"]</label><label> Tên cá nhân hoặc doanh nghiệp [text customer-name autocomplete:name maxlength:150 placeholder "Họ tên hoặc tên doanh nghiệp"]</label><label> Địa chỉ lắp đặt [text installation-address autocomplete:street-address maxlength:240]</label></div><label> Nhu cầu [textarea needs maxlength:1200 placeholder "Bạn muốn tư vấn về dịch vụ nào?"]</label><span hidden aria-hidden="true">[text dvsl-website tabindex:-1 autocomplete:off]</span>[hidden source]<div class="form-submit">{{dvsl_privacy}}[submit class:button class:button-primary "Đăng ký tư vấn"]</div>
```

Tiêu đề và nội dung email

```text
[dichvustarlink] Liên hệ tư vấn

Điện thoại: [phone]
Khu vực: [region]
Tên: [customer-name]
Địa chỉ: [installation-address]
Nhu cầu: [needs]
Nguồn: [source]
```

## Thông báo áp dụng cho cả ba form

- `mail_sent_ok` — Đã gửi yêu cầu tư vấn. Cảm ơn bạn!
- `mail_sent_ng` — Chưa gửi được yêu cầu. Vui lòng thử lại hoặc dùng kênh hỗ trợ bên dưới.
- `validation_error` — Kiểm tra lại những trường được đánh dấu.
- `spam` — Yêu cầu chưa được gửi. Vui lòng thử lại hoặc dùng kênh hỗ trợ.
- `invalid_required` — Vui lòng điền trường này.
- `invalid_tel` — Nhập số điện thoại Việt Nam dạng 0 hoặc +84.
- `invalid_too_long` — Nội dung vượt độ dài cho phép.
