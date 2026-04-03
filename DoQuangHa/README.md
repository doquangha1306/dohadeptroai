# Báo cáo Bagisto Headless

## 1) Thông tin sinh viên
- Họ và tên: Đỗ Quang Hà
- MSSV: 23810310132
- Repo: `23810310132-DoQuangHa-BagistoHeadless`

---

## 2) Mục tiêu thực hiện
- Cài đặt Headless Extension cho Bagisto.
- Truy vấn dữ liệu bằng GraphQL Playground.
- Xây dựng frontend đơn giản hiển thị dữ liệu thật từ API.

---

## 3) Cài đặt hệ thống
### Bước 1: Cài Headless Extension
```bash
composer require bagisto/bagisto-headless
php artisan migrate
```

### Bước 2: Bật cấu hình Headless trong Admin
- Truy cập: `Admin -> Configuration -> Headless`
- Kích hoạt quyền API theo yêu cầu.

### Bước 3: Tạo dữ liệu mẫu
- Thêm ít nhất 03 sản phẩm.
- Tên sản phẩm theo cú pháp: `[HọTênSV]_[TênSảnPhẩm]`.

### Ảnh minh chứng phần cài đặt
- [ ] Ảnh toàn màn hình danh sách sản phẩm trong Admin (có thanh địa chỉ).

---

## 4) GraphQL API
Endpoint mặc định: `/graphql`

### Query 1: Categories (id, name, slug)
```graphql
query {
  categories {
    id
    name
    slug
  }
}
```

### Query 2: 05 sản phẩm mới nhất
```graphql
query {
  products {
    id
    name
    price
    description
    url_key
    created_at
  }
}
```
> Có thể lấy toàn bộ rồi chọn 5 sản phẩm mới nhất ở frontend.

### Query 3: Lọc 03 sản phẩm chứa họ tên sinh viên (nâng cao)
```graphql
query ProductsByStudent($keyword: String!) {
  products {
    id
    name
    price
    url_key
  }
}
```
Biến (tham khảo nếu schema hỗ trợ lọc):
```json
{
  "keyword": "%DoQuangHa_%"
}
```

### Minh chứng bắt buộc
- [ ] Ảnh kết quả Query 3 toàn màn hình (có thanh địa chỉ).
- [ ] Mở tab Console và chạy:
```js
console.log("Bài làm của: Đỗ Quang Hà")
```

---

## 5) Frontend đơn giản
- File demo: `frontend/index.html`
- Nội dung:
  - Header hiển thị Họ tên + MSSV nổi bật.
  - Body hiển thị card sản phẩm từ GraphQL API.
  - Có comment giải thích đoạn gọi API.

### Ảnh minh chứng frontend
- [ ] Ảnh toàn màn hình trang web sau khi F5 và load dữ liệu thành công.

---

## 6) Trả lời câu hỏi bắt buộc

### Câu 1: So sánh payload giữa REST và GraphQL
REST thường trả về nhiều trường mặc định trong một endpoint nên payload lớn hơn nhu cầu hiển thị thực tế. GraphQL cho phép chọn đúng các trường cần dùng (ví dụ chỉ `id`, `name`, `price`, `url_key`) nên payload gọn hơn, giảm băng thông và tăng tốc render phía frontend. Trong bài này, khi chỉ hiển thị card sản phẩm, GraphQL giúp tránh tải các trường dư như metadata, quan hệ không dùng tới. Kết quả là thời gian phản hồi và xử lý phía client tốt hơn, đặc biệt khi số lượng sản phẩm tăng.

### Câu 2: Đổi giá sản phẩm dùng Query hay Mutation?
Phải dùng `Mutation`, vì đây là hành động làm thay đổi dữ liệu trên server (update giá). `Query` chỉ dùng để đọc dữ liệu và không được thiết kế để tạo/sửa/xóa. Khi đổi giá qua Headless API, mutation sẽ nhận `product_id` và `new_price`, thực thi cập nhật trong hệ thống, sau đó trả về dữ liệu mới hoặc trạng thái thành công/thất bại để frontend xử lý tiếp.

---

## 7) Video (Optional)
- Link video quay màn hình (<1 phút): [Điền link nếu có]
