# REST API ArisanKu v1

Base URL: `http://localhost:8000/api/v1`. Semua respons memakai bentuk `{ success, message, data, errors }`. Endpoint selain login membutuhkan header `Authorization: Bearer TOKEN` dan `Accept: application/json`.

## Autentikasi

- `POST /auth/login` — `login`, `password`, `device_name`.
- `POST /auth/logout`
- `GET /profile`
- `PUT /profile` — `name`, `email`, `phone`.
- `PUT /profile/password` — `current_password`, `password`, `password_confirmation`.

## Data anggota

- `GET /dashboard`
- `GET /my-groups` dan `GET /my-groups/{id}`
- `GET /dues?status=unpaid` dan `GET /dues/{id}`
- `GET /payments` dan `GET /payments/{id}`
- `POST /dues/{id}/payment` menggunakan `multipart/form-data`: `amount_paid`, `method`, `proof` (JPG/JPEG/PNG/PDF maksimal 3 MB), `notes`.
- `GET /schedules` dan `GET /schedules/{id}`
- `GET /draws`, `GET /winners`, dan detail `{id}`
- `GET /announcements`

Daftar menggunakan pagination Laravel. Anggota hanya dapat membuka kelompok, tagihan, pembayaran, jadwal, dan hasil undian yang terhubung dengan profilnya. Percobaan membuka data anggota lain menghasilkan `404`.

## Contoh login

```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"login":"anggota@arisanku.test","password":"password","device_name":"Android"}'
```
