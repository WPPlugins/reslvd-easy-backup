# RESLVD Easy Backup – Sao lưu và khôi phục trang web

Trước khi cập nhật, hãy lưu các tệp và cơ sở dữ liệu WordPress vào một tệp ZIP trên máy tính hoặc máy chủ của bạn.

[Xem video giới thiệu 20 giây](https://reslvd.com/reslvd-easy-backup/#tour-title)

## Thiết lập lần đầu

1. Cài **RESLVD Easy Backup** từ thư mục plugin WordPress hoặc tải `reslvd-easy-backup.2.1.2.zip` lên qua **Plugin → Thêm plugin mới → Tải plugin lên**. Kích hoạt plugin.
2. Mở **Easy Backup → Cài đặt**. Để sao lưu trên máy chủ, hãy bật **Tự động chọn thư mục sao lưu**. Để tự đặt đường dẫn, hãy tắt tùy chọn này. Trong mục **Thư mục sao lưu**, chọn một thư mục riêng có quyền ghi nằm ngoài WordPress và thư mục gốc công khai của máy chủ web.
3. Trong mục **Bảng cơ sở dữ liệu**, thường chỉ cần chọn **Có tiền tố WordPress**. Nếu chọn **Tất cả các bảng**, các bảng của ứng dụng khác trong cùng cơ sở dữ liệu cũng được sao lưu và sẽ bị ghi đè khi khôi phục.
4. Để nhận thông báo, hãy kiểm tra địa chỉ email và bật thông báo. Dùng **Gửi email thử** để thử nhận thư mà không cần lưu thay đổi.
5. Nhấp vào **Lưu cài đặt**.

## Lưu ZIP vào máy tính

**Easy Backup → Bản sao lưu → Lưu ZIP vào máy tính**. Giữ thẻ này mở và đợi sao lưu xong rồi mới chỉnh sửa trang web. Hãy bảo quản tệp ZIP chưa mã hóa ở nơi an toàn.

Dùng HTTPS và trình duyệt mới nhất. Nếu không thể truy cập trực tiếp vào tệp, trình duyệt có thể lưu tạm tối đa 256 MiB. Với bản sao lưu lớn hơn, hãy dùng trình duyệt có quyền truy cập trực tiếp hoặc lưu ZIP trên máy chủ.

## ZIP trên máy chủ của bạn

1. Mở **Easy Backup → Bản sao lưu**. Kiểm tra nội dung sẽ sao lưu trong mục **Sao lưu trang web của bạn**.
2. Nhấp vào **Tạo bản sao lưu**. Giữ thẻ này mở và đợi sao lưu xong rồi mới chỉnh sửa trang web.
3. Nhấp vào **Tải bản sao lưu**. Để tải xuống sau, hãy vào **Bản sao lưu gần nhất → Tải ZIP**.
4. Giữ một bản ở nơi an toàn ngoài máy chủ. Tệp ZIP có thể chứa thông tin đăng nhập và dữ liệu cá nhân.

**Mất kết nối?** Mở lại Easy Backup và nhấp vào **Tiếp tục**. Nếu quá trình ghi bị gián đoạn, bạn có thể phải sao lưu lại từ đầu.

**Hủy** sẽ hủy bản sao lưu đang tạo. **Xóa** sẽ xóa tệp ZIP đã tạo xong khỏi máy chủ. Các bản đã tải xuống vẫn còn.

## Nội dung tệp ZIP

- `site/` chứa mọi tệp thông thường và thư mục trong `ABSPATH`, kể cả thư mục trống.
- `database.sql.gz` chứa bản xuất SQL đã nén của các bảng đã chọn.
- `manifest.json` ghi lại trang web, thời gian, phiên bản WordPress, phạm vi các bảng và số lượng tệp.
- Nếu tìm thấy tệp cấu hình ở thư mục ngay trên `ABSPATH`, plugin sẽ lưu tệp đó vào `external-config/wp-config.php`. Các tệp khác bên ngoài không được sao lưu.

## Khôi phục trang web theo cách thủ công

**Hãy thử khôi phục trên một bản cài đặt riêng trước.**

**Trước tiên, hãy sao lưu các tệp và cơ sở dữ liệu ở đích.** Khi nhập dữ liệu, lệnh `DROP TABLE IF EXISTS` sẽ xóa các bảng trùng tên trước khi tạo lại. Dữ liệu mới hơn có thể mất vĩnh viễn.

1. Giải nén tệp ZIP. Kiểm tra trang web, ngày và phạm vi sao lưu trong `manifest.json`.
2. Chép nội dung `site/` vào thư mục WordPress. Nếu trước đây `wp-config.php` nằm ở thư mục cấp trên, hãy chép `external-config/wp-config.php` vào đó.
3. Giải nén **tất cả** các luồng gzip trong `database.sql.gz`. Chạy `gzip -dc database.sql.gz > database.sql` trong một thư mục làm việc trống.
4. Kiểm tra kỹ **cơ sở dữ liệu đích**. Nhập tệp SQL bằng trình khách MySQL hoặc MariaDB.
5. Kiểm tra thông tin kết nối cơ sở dữ liệu và tiền tố bảng trong `wp-config.php`. Kiểm tra các URL của trang web. Nếu đổi tên miền, hãy dùng công cụ tìm và thay thế hỗ trợ dữ liệu đã tuần tự hóa.
6. Đăng nhập vào WordPress. Kiểm tra các trang, bài viết, hình ảnh và chức năng chính.

## Yêu cầu và giới hạn

- WordPress 6.4 trở lên cho một trang web, PHP 64 bit từ phiên bản 7.4 trở lên và zlib có `gzencode()`. Tệp nén lớn dùng ZIP64.
- **ZIP trên máy chủ của bạn** — Cần có thư mục riêng cho phép ghi. Máy chủ Unix phải hỗ trợ quyền `0700`. Kiểm tra để đảm bảo không thể truy cập công khai thư mục qua bí danh trên máy chủ web.
- Cần có quyền quản trị viên (`manage_options`). WordPress cũng dùng nonce để bảo vệ các yêu cầu. **Lưu ZIP vào máy tính** (`install_plugins`).
- Bản Free cho phép sao lưu toàn bộ theo cách thủ công. Không hỗ trợ đặt lịch, sao lưu gia tăng, lưu trữ đám mây hoặc Multisite.
- Liên kết tượng trưng hoặc khung nhìn cơ sở dữ liệu được chọn sẽ khiến quá trình sao lưu dừng lại. Bảng, trường hoặc thư mục lớn có thể vượt quá giới hạn bộ nhớ hoặc thời gian.
- Thư mục sao lưu vẫn còn sau khi gỡ plugin. Hãy giữ một bản ngoài máy chủ trước khi xóa thư mục.

## Lưu ý kỹ thuật

**ZIP trên máy chủ của bạn** · **Dung lượng.** Dành đủ chỗ cho các tệp chưa nén của trang web, bản xuất SQL nén bằng gzip, tệp tạm và bản sao lưu trước.

**ZIP trên máy chủ của bạn** · **Tiến trình.** Plugin sao lưu theo từng bước ngắn, không cần Bash, `mysqldump` hay cron. Tệp làm việc nằm trong thư mục riêng. Bản xuất không chứa mã tác vụ đang chạy.

**Tính nhất quán.** Các bảng được đọc lần lượt. Đơn hàng mới có thể làm thay đổi dữ liệu trong lúc sao lưu. Nếu cần, hãy tạm dừng ghi dữ liệu và tạo thêm một bản sao lưu nhất quán trên máy chủ. Kiểm tra CRC của ZIP không xác nhận khả năng khôi phục.

**Email.** Dù `wp_mail()` chấp nhận thư, thư vẫn có thể không đến nơi. Nếu không nhận được thư thử, hãy kiểm tra địa chỉ, thư mục thư rác và cấu hình SMTP.

## Hỗ trợ

Chỉ hỗ trợ bằng tiếng Anh và tiếng Đức.

Mở **Easy Backup → Hỗ trợ** hoặc gửi email đến [hello@reslvd.com](mailto:hello@reslvd.com). Xem phản hồi trong mục **Yêu cầu của tôi**.

Khi bạn gửi biểu mẫu, RESLVD nhận URL trang web, mã tài khoản đã được thay bằng mã giả và chi tiết yêu cầu qua HTTPS. RESLVD xác minh yêu cầu qua trang web của bạn. Bạn có thể gửi thêm phiên bản plugin, WordPress, PHP và trạng thái zlib. Không cần kết nối với dịch vụ hỗ trợ để sao lưu.

Bản sao lưu và nhật ký không được đính kèm. Đừng gửi mật khẩu, nhật ký hay tệp riêng tư. [Hỗ trợ và quyền riêng tư](https://reslvd.com/support/)

## Ủng hộ Easy Backup

**[Mời tôi một ly cà phê nhé? Hai ly cũng được!](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Cảm ơn bạn rất nhiều! ♥

## Giấy phép

GPL-2.0-or-later · [Nội dung giấy phép](../LICENSE.txt)

## Plugin Check hiển thị tên thư mục cũ

Nếu Plugin Check yêu cầu tên `reslvd-manual-backup`, hãy chọn bản cài đặt hiện tại trong **Công cụ → Plugin Check**. Đường dẫn đúng là `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`.

Tắt phiên bản cũ rồi cài tệp ZIP mới nhất của plugin. Kiểm tra bản mới trước khi xóa thư mục plugin cũ. **Giữ lại thư mục sao lưu riêng.**

Tên plugin là **RESLVD Easy Backup** và miền văn bản là `reslvd-easy-backup`. Nhóm xét duyệt WordPress.org đặt slug trong thư mục plugin. Đổi tên tệp ZIP sẽ không thay đổi slug.
