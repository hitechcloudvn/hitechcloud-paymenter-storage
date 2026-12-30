<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Lưu trữ & Sao lưu cho Paymenter"></p>

# Showcase: HiTechCloud Lưu trữ & Sao lưu cho Paymenter

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Extension Paymenter bán Lưu trữ & Sao lưu của HiTechCloud: hoá đơn trả xong là đặt dịch vụ.

Tải về: [PowerPoint](hitechcloud-paymenter-storage-vi.pptx) · [PDF](hitechcloud-paymenter-storage-vi.pdf)

## Lưu trữ đối tượng và sao lưu theo giá của bạn

| Trước đây | Với dự án này |
| --- | --- |
| Gói lưu trữ tạo bằng tay, khoá S3 gửi khách qua email | createServer tự đặt đơn và trả bằng số dư của bạn |
| Thanh toán lỗi dễ thành đặt trùng đơn | Chạy lại sau khi thanh toán lỗi chỉ trả hoá đơn còn mở |
| Khách phải nhờ hỗ trợ cấp khoá S3 và tạo bucket | Trạng thái, hạn, tên miền và IP hiện thành trường ở trang dịch vụ |
| Bảng báo đã tạm ngưng nhưng dịch vụ vẫn chạy mà không ai biết | Ghi chú hoặc thông báo lỗi nêu rõ dịch vụ vẫn chạy và tính tiền |

## Extension Paymenter làm được gì

<img src="images/features-vi.png" alt="Đặt đơn khi trả lần đầu; Tab HiTechCloud; Gia hạn theo hoá đơn; Không giả vờ tạm ngưng; Nhập bằng artisan; Nâng cấp và chấm dứt">

## Từ hoá đơn đã trả đến kho lưu trữ dùng được

<img src="images/flow-vi.png" alt="Trả hoá đơn đầu → Đặt đơn và trả tiền → Kho lưu trữ sẵn sàng → Trả hoá đơn gia hạn">

## Extension gồm những gì

| Thành phần | Nhiệm vụ |
| --- | --- |
| HiTechCloudStorage.php | Lớp extension của nhóm này, dựa trên BaseServer |
| lib/ (release zip) | hitechcloud-paymenter-core, engine đại lý và SDK PHP kèm autoloader riêng |
| hitechcloud:import | Lệnh artisan: markup, làm tròn, tỷ giá, publish và chạy thử |
| RenewalListener | Listener của lõi trên Invoice\Paid để gia hạn dịch vụ |

## Cài lên Paymenter

1. Giải nén zip phát hành vào extensions/Servers/
2. Admin, Servers, New: chọn extension, OTE sandbox và token
3. Chạy hitechcloud:import với --dry-run, rồi chạy thật

```bash
cd /path/to/paymenter
unzip hitechcloud-paymenter-storage-vX.Y.Z.zip \
  -d extensions/Servers/

# Admin > Servers > New, then:
php artisan hitechcloud:import storage \
  --server=<server id> \
  --markup=1.2 --rounding=1000 \
  --currency=VND --dry-run
```

## Kiểm những điều này trước khi bán

- **Đã thử trong Paymenter 1.6.1 với OTE.** Nhập, đặt đơn, gia hạn, đổi gói và chấm dứt đã chạy trọn luồng. Chưa kiểm trên production
- **Chu kỳ cố định.** Plan phải dùng 1, 3, 6 tháng hoặc 1 đến 5 năm; chu kỳ khác bị từ chối trước khi đặt đơn
- **Yêu cầu.** Paymenter 1.6+, PHP 8.3+, tài khoản HiTechCloud có token cá nhân và đủ số dư
- **API không có tạm ngưng.** Dịch vụ HiTechCloud vẫn chạy và vẫn tính tiền cho bạn, kể cả khi Paymenter báo đã tạm ngưng

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-paymenter-storage-vi.pdf)
