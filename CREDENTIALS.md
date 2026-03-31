# Kredensial Login

Berikut adalah kredensial untuk login ke sistem:

## Admin
- **Email**: admin@example.com
- **Password**: admin123
- **Dashboard**: /dashboard/admin

## Petugas
- **Email**: petugas@example.com
- **Password**: petugas123
- **Dashboard**: /dashboard/petugas

## User
- **Email**: user@example.com
- **Password**: user123
- **Dashboard**: /dashboard/user

---

## Cara Menjalankan

1. Jalankan migration dan seeder:
```bash
php artisan migrate:fresh
php artisan db:seed
```

2. Jalankan server:
```bash
php artisan serve
```

3. Akses aplikasi di browser:
```
http://localhost:8000
```

## Fitur

- **Login**: User dapat login dengan email dan password
- **Register**: User baru dapat mendaftar (otomatis role: user)
- **Role-based Dashboard**: Setiap role memiliki dashboard sendiri
- **Logout**: User dapat logout dari sistem
- **Protected Routes**: Dashboard hanya bisa diakses setelah login

## Catatan

- User yang register otomatis mendapat role "user"
- Setiap role hanya bisa mengakses dashboard sesuai role-nya
- Jika mencoba akses dashboard role lain, akan muncul error 403 Unauthorized
