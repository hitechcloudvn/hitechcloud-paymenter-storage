# HiTechCloud Lưu trữ & Sao lưu cho Paymenter

[English](README.md) · Thuộc bộ [extension đại lý HiTechCloud cho Paymenter](https://github.com/hitechcloudvn/hitechcloud-paymenter-core)

Server extension Paymenter **`HiTechCloudStorage`** để bán lại HiTechCloud Lưu trữ & Sao lưu (vStorage, Cloud Object Storage (S3), Enterprise File Storage, HA-NAS, Cloud Backup) của [my.hitechcloud.vn](https://my.hitechcloud.vn) qua User API công khai. Khách đặt mua và thanh toán trên Paymenter của bạn; extension đặt dịch vụ trên tài khoản đại lý HiTechCloud và trả bằng số dư.

## Yêu cầu

Paymenter 1.6+, PHP 8.3+, tài khoản my.hitechcloud.vn có token cá nhân (`hbuat_…`) và đủ số dư.

## Cài đặt

1. Tải `hitechcloud-paymenter-storage-vX.Y.Z.zip` ở [Releases](../../releases), giải nén vào `extensions/Servers/` (được `extensions/Servers/HiTechCloudStorage/`, thư viện kèm trong `lib/`; Guzzle dùng của Paymenter).
2. Admin → Servers → New: extension **HiTechCloud Storage & Backup**. Môi trường **OTE sandbox** trước, token, *trả bằng số dư*, *gia hạn khi khách trả tiền*. Lưu; kết nối được kiểm tra.
3. Nhập sản phẩm: `php artisan hitechcloud:import storage --server=<mã server> --markup=1.2 --rounding=1000 --currency=VND` (thêm `--rate=` nếu tiền tệ không phải VND, `--publish` để hiện ngay, `--dry-run` để xem trước). Hoặc tự tạo sản phẩm và chọn sản phẩm HiTechCloud trong phần cài đặt server.

## Ánh xạ chức năng

| Paymenter | HiTechCloud User API |
|---|---|
| `createServer` (trả hoá đơn đầu) | `POST /order/{product_id}` với chu kỳ của gói, hostname/tên miền và tuỳ chọn cấu hình, rồi `POST /invoice/{id}/credit`. Mã được lưu ở thuộc tính dịch vụ; thử lại sau khi trả tiền lỗi chỉ trả hoá đơn đang mở. |
| Trả hoá đơn gia hạn | Listener `Invoice\Paid` → `POST /service/{id}/renew` + trả số dư (Paymenter không có hook gia hạn; có thể tắt) |
| `suspendServer` / `unsuspendServer` | User API không hỗ trợ: module **báo lỗi**, trừ khi sản phẩm đặt chế độ tạm ngưng "chỉ cục bộ" (dịch vụ gốc vẫn chạy và vẫn tính tiền). |
| `terminateServer` | `POST /service/{id}/cancel` `immediate=true` (bỏ qua nếu gốc đã huỷ) |
| `upgradeServer` | `POST /service/{id}/upgrade` với sản phẩm HiTechCloud của gói mới + trả số dư |
| `getActions` | Trạng thái / hạn kế tiếp / tên miền / IP của dịch vụ gốc, tab HiTechCloud dữ liệu chỉ đọc |
| `testConfig` | `GET /details` |
| `php artisan hitechcloud:import` | Sản phẩm của nhóm, giá đã cộng markup, mỗi chu kỳ một gói (1/3/6 tháng, 1–5 năm) |

## Giới hạn (nói thẳng)

- Thao tác User API không có sẽ **báo lỗi rõ ràng**, không giả thành công.
- Dịch vụ gốc tính tiền vào tài khoản HiTechCloud của bạn từ lúc tạo, không phụ thuộc khách đã trả bạn hay chưa.
- Gói phải là 1/3/6 tháng hoặc 1–5 năm; chu kỳ khác bị từ chối trước khi đặt mua.
- Trên OTE, thao tác ghi được mô phỏng và vài endpoint trả `501 ote_not_simulated`.

## Đã kiểm thử

Đã cài vào Paymenter 1.6.1 (PHP 8.5, Guzzle 8 của Paymenter) và thử với OTE (27/12/2026, tài khoản sandbox): kiểm tra kết nối, `hitechcloud:import` kèm markup (2 sản phẩm, mỗi sản phẩm 8 gói), trả hoá đơn đầu → đặt mua gốc + trả bằng số dư (đúng một lần), trả hoá đơn gia hạn → gia hạn gốc + trả số dư, trường và tab ở trang khách, đổi gói → nâng cấp gốc + trả tiền, chấm dứt → huỷ gốc. Tạm ngưng bị từ chối đúng thông báo (không giả thành công). Nhật ký OTE ghi đúng một lần đặt mua.

CI chạy bộ kiểm thử vòng đời dùng chung của lõi trên extension này với HTTP giả lập (không gọi mạng) và nạp thử gói phát hành đã dựng.

## Giấy phép

MIT
