# RESLVD Easy Backup: Hướng dẫn sao lưu và khôi phục

Bản sao lưu thủ công cho **một lần cài đặt WordPress**. Không cần Bash, không cần `mysqldump`, không cần công việc định kỳ trên máy chủ, không cần đăng ký bên ngoài và không cần phụ thuộc vào đám mây.

## Cài đặt

[Xem quy trình sao lưu và hình minh họa](https://reslvd.com/reslvd-easy-backup/#tour-title)

1. Trong WordPress, mở **Plugin → Thêm plugin mới → Tải plugin lên** và chọn `reslvd-easy-backup.2.0.1.zip`.
2. Kích hoạt plugin và chọn **Easy Backup** ở phần đầu thanh bên quản trị WordPress.
3. Kiểm tra thư mục sao lưu đề xuất. Nó phải nằm **ngoài thư mục gốc web công khai** và có thể được PHP ghi đè. Nếu WordPress không thể tạo thư mục tự động, vui lòng nhập một đường dẫn tuyệt đối trên máy chủ phù hợp và nhấn **Lưu cài đặt**.
4. Chọn xuất riêng các bảng có tiền tố WordPress hoặc xuất tất cả các bảng trong cơ sở dữ liệu. Bạn có thể đổi địa chỉ email nhận thông báo. Theo mặc định, RESLVD Easy Backup dùng địa chỉ email của quản trị viên WordPress. Bạn có thể tắt thông báo trong phần Cài đặt.
5. Nhấn **Tạo bản sao lưu** và giữ nguyên thẻ trình duyệt đang mở. Khi sao lưu xong, hãy tải tệp ZIP xuống. Nếu mất kết nối, mở lại trang và nhấn **Tiếp tục**. Nếu máy chủ phát hiện quá trình ghi bị gián đoạn, bản sao lưu dở dang sẽ bị loại bỏ và bạn phải bắt đầu lại từ đầu.

## Nội dung bao gồm trong bản sao lưu?

- `site/`: Tất cả các tệp thường và các thư mục rỗng **nằm bên trong `ABSPATH`** (thư mục cài đặt WordPress).
- `database.sql.gz` chứa bản xuất SQL của các bảng có tiền tố WordPress theo mặc định. Bạn cũng có thể chọn xuất tất cả các bảng cơ sở trong cùng cơ sở dữ liệu.
- `external-config/wp-config.php`: Bao gồm thêm khi tệp cấu hình WordPress nằm ở một thư mục trên cao hơn `ABSPATH`.
- `manifest.json`: Thông tin cơ bản về bản sao lưu, chẳng hạn như URL trang web, thời gian tạo, phiên bản WordPress, phạm vi bảng và số lượng tệp.

**Lưu ý:** Các tệp file trang web thường được lưu trữ mà không áp dụng nén bổ sung, do đó có thể ghi file nén theo từng bước ngắn gọn. Tệp sao lưu SQL được nén bằng gzip và về mặt kỹ thuật bao gồm nhiều thành phần gzip tiêu chuẩn. Để giải nén tệp sao lưu cơ sở dữ liệu, bạn có thể sử dụng lệnh như `gzip -dc database.sql.gz > database.sql` trên hệ thống có gzip. Các tệp file trang web bên ngoài `ABSPATH` (trừ trường hợp phát hiện file `wp-config.php` bên ngoài) sẽ không được bao gồm.

## Khôi phục thủ công

**Trước tiên, hãy thử khôi phục trong môi trường thử nghiệm hoặc phát triển.** Phiên bản 2.0.1 **không** có nút khôi phục và chưa được kiểm chứng trên hệ thống đang vận hành thực tế.

1. Giải nén tệp ZIP trên máy tính và đọc `manifest.json`. Xác nhận rằng bản sao lưu thuộc đúng trang web và có đủ các bảng cần thiết.
2. Trước khi thay đổi, hãy tạo thêm một bản sao lưu của trang web đích và cơ sở dữ liệu của trang đó.
3. Sao chép nội dung của `site/` trở lại đúng thư mục cài đặt WordPress. Nếu ban đầu `wp-config.php` nằm ở thư mục cấp trên, hãy sao chép `external-config/wp-config.php` về vị trí ban đầu. **Đừng tự động chuyển tệp này vào thư mục gốc công khai của trang web.**
4. Giải nén hoàn toàn `database.sql.gz` bằng chương trình tương thích với gzip. Dùng công cụ phù hợp để nhập bản xuất SQL vào đúng cơ sở dữ liệu MySQL hoặc MariaDB. Bản xuất chứa các lệnh `DROP TABLE IF EXISTS` và **thay thế các bảng có trong bản xuất**. Nhập dữ liệu vào trang web đang hoạt động có thể ghi đè dữ liệu mà không thể hoàn tác.
5. Kiểm tra thông tin đăng nhập cơ sở dữ liệu, tiền tố bảng và các URL. Nếu khôi phục trên tên miền khác, hãy dùng công cụ tìm kiếm và thay thế hỗ trợ dữ liệu đã tuần tự hóa.

Cơ sở dữ liệu WordPress có thể thay đổi trong quá trình sao lưu nhiều bước. Bản xuất **không phải là ảnh chụp nhanh cơ sở dữ liệu đảm bảo tính nhất quán của giao dịch**. Nếu tính nhất quán của giao dịch là yếu tố thiết yếu, hãy bật chế độ bảo trì hoặc tạm dừng ghi dữ liệu và tạo thêm một bản sao lưu nhất quán của máy chủ ở nơi khác.

## Yêu cầu và giới hạn

- WordPress 6.4+ và PHP 7.4+.
- Yêu cầu sử dụng **PHP 64-bit** vì cần hỗ trợ ZIP64 cho các bản sao lưu lớn.
- Phần mở rộng PHP **zlib** phải được cung cấp để xuất cơ sở dữ liệu theo định dạng gzip.
- Cần một thư mục địa phương có thể ghi, nằm **ngoài thư mục gốc truy cập công cộng** và có đủ không gian trống. Các quyền truy cập thực tế và khả năng truy cập qua các tên miền bổ sung phụ thuộc vào môi trường cung cấp dịch vụ.
- **Không hỗ trợ liên kết tượng trưng** – Nếu phát hiện liên kết tượng trưng trong thư mục cài đặt, quy trình sẽ dừng để tránh báo thành công khi bản sao lưu chưa đầy đủ.
- Plugin chưa hỗ trợ xuất các khung nhìn (view) của cơ sở dữ liệu. Nếu phạm vi đã chọn có khung nhìn, plugin sẽ hiển thị thông báo lỗi.
- Các trường cơ sở dữ liệu rất lớn, các bảng khổng lồ, giới hạn trung gian, bộ nhớ PHP thấp hoặc danh sách thư mục rất lớn vẫn có thể ngăn không cho thực hiện sao lưu dù đã có thiết kế chia nhỏ.
- Các kiểm tra CRC của định dạng ZIP được tính toán khi đang ghi. Plugin **không** thực hiện việc xác minh tự động phục hồi.
- Không có bản sao lưu tự động, lưu trữ đám mây, bản sao lưu tăng dần, bản sao lưu đa trang web hay phục hồi một nút trong phiên bản 2.0.1.
- Cần các quyền quản trị (`manage_options`) để thực hiện, tải xuống và xóa bản sao lưu. WordPress cũng sử dụng các mã xác thực (nonces).
- Thư mục sao lưu vẫn còn trên máy chủ sau khi tắt hoặc gỡ plugin. **Chỉ xóa bản sao lưu khi bạn đã lưu một bản sao riêng ở nơi khác.**

## Ghi chú kỹ thuật

- Plugin chỉ lưu tệp tạm và trạng thái tác vụ trong thư mục sao lưu riêng. Bản sao lưu mới chỉ sẵn sàng sau khi toàn bộ tệp lưu trữ được ghi thành công. Khi đó, bản sao lưu cũ mới bị xóa.
- Dữ liệu bản sao lưu được ghi theo từng phần. Nếu kết nối mạng bị mất, các công việc có thể được tiếp tục. Nếu plugin phát hiện một thao tác ghi không hoàn chỉnh, bản sao lưu chưa hoàn thành sẽ bị bỏ qua.
- Dung lượng đĩa khoảng bằng kích thước tệp WordPress không nén **cộng** với dữ liệu sao lưu SQL và dữ liệu tạm thời. Vì nội dung tệp không được nén bên trong tệp ZIP, nên cần có đủ không gian trống.
- Các thông báo thành công và lỗi sử dụng `wp_mail()`. Dùng nút **Gửi email thử** để kiểm tra xem WordPress có chấp nhận tin nhắn hay không. Kết quả thành công không đảm bảo việc nhận email; hãy cấu hình phương thức SMTP đáng tin cậy và kiểm tra bộ lọc rác nếu email không xuất hiện.

## Hỗ trợ riêng

RESLVD chỉ hỗ trợ bằng tiếng Anh và tiếng Đức.

Bản sao lưu chạy cục bộ không cần kết nối hỗ trợ. Để liên hệ RESLVD qua HTTPS, hãy mở **Easy Backup → Hỗ trợ**. Việc gửi form hỗ trợ sẽ gửi địa chỉ trang web, một ID quản trị viên ẩn danh và chi tiết yêu cầu đến RESLVD. Plugin không đính kèm bản sao lưu hoặc log. Không bao giờ dán mật khẩu hoặc các thông tin bí mật vào yêu cầu hỗ trợ.

Việc bao gồm chi tiết hệ thống là tùy chọn. Mở **Yêu cầu của tôi** để đọc phản hồi và theo dõi, hoặc gửi email đến [hello@reslvd.com](mailto:hello@reslvd.com). Xem [Hỗ trợ và bảo mật](https://reslvd.com/support/).

## Ủng hộ Easy Backup

**[Mời tôi một ly cà phê nhé? Hai ly cũng được!](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Cảm ơn bạn rất nhiều ♥

## Giấy phép

GPL-2.0-or-later · [LICENSE.txt](../LICENSE.txt)

## Plugin Check và tên thư mục plugin

Nếu Plugin Check yêu cầu `reslvd-manual-backup` nhưng miền ngôn ngữ là `reslvd-easy-backup`, vui lòng kiểm tra rằng bạn đã chọn plugin mới tại **Công cụ → Plugin Check**, chứ không phải bản sao cũ. Plugin phải nằm tại `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`. Vui lòng vô hiệu hóa plugin cũ và cài đặt bản ZIP hiện tại tại **Plugin → Thêm plugin mới → Tải plugin lên**. Sau khi xác nhận bản cài đặt mới hoạt động, xóa thư mục plugin không hoạt động; tuyệt đối không xóa thư mục lưu trữ bản sao lưu riêng.

Khi gửi plugin lên WordPress.org, nhóm xét duyệt phải cấp đường dẫn tĩnh `reslvd-easy-backup` theo yêu cầu. Tệp ZIP không thể thay đổi đường dẫn đã được dành riêng trên WordPress.org. Tên plugin vẫn là **RESLVD Easy Backup** và miền văn bản vẫn là `reslvd-easy-backup`.
