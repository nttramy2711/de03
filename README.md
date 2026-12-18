# de03 - Quản lý user

Ứng dụng PHP + MySQL nhỏ với 1 bảng `user(id, name)`.
Sinh viên: Nguyễn Thị Trà My - DH52301182 - D23_TH05

## Chạy local (Docker)

1. Cài và mở Docker Desktop.
2. Chạy:

```bash
docker compose up -d --build
```

3. Mở http://localhost:8080
4. Dừng ứng dụng (dữ liệu vẫn còn trong volume `de03_dbdata`):

```bash
docker compose down
```

## Chạy bằng image trên Docker Hub

```bash
docker pull nguyenthitramy/de03:1.0
```

Image cần một MySQL đi kèm, xem `docker-compose.yml`.

## Deploy

- Mỗi lần push (hoặc merge Pull Request) vào nhánh `main`, GitHub Actions (`.github/workflows/deploy.yml`) tự động deploy lên hosting InfinityFree qua FTP.
- Cần tạo các secrets trong repo: `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`, `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`.
- Workflow tạo file `config.local.php` từ các secrets database. Bảng `user` tự được tạo ở lần mở web đầu tiên.

