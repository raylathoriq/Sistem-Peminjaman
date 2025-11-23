# Sistem Peminjaman Ruangan & Sarpras FIK UPNVJ

Sistem peminjaman ruangan dan sarana prasarana untuk Fakultas Ilmu Komputer UPN Veteran Jakarta.

## Fitur

### User
- Peminjaman ruangan dengan kalender ketersediaan
- Peminjaman sarana prasarana (sarpras)
- Riwayat peminjaman
- Filter data berdasarkan tanggal
- Upload dokumen KAK untuk acara ormawa

### Admin
- Dashboard peminjaman
- Manajemen ruangan dan sarpras
- Approve/reject peminjaman
- Filter dan search data peminjaman
- Tracking status peminjaman

## Tech Stack

- **Backend**: PHP (procedural)
- **Database**: MySQL (mysqli)
- **Frontend**: Bootstrap 5, HTML5, JavaScript
- **Template**: Sneat Bootstrap Admin Template

## Instalasi

1. Clone repository
```bash
git clone <repository-url>
```

2. Import database
```bash
mysql -u root -p db_peminjaman < database.sql
```

3. Konfigurasi database
Edit file `Admin/config/config.php` dan `User/config/config.php`:
```php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_peminjaman";
```

4. Jalankan dengan PHP built-in server atau XAMPP/WAMP
```bash
php -S localhost:8000
```

## Struktur Folder

```
├── Admin/              # Admin dashboard
│   ├── auth/          # Login/logout
│   ├── component/     # Sidebar, topbar
│   ├── config/        # Database config
│   └── function/      # PHP functions
├── User/              # User interface
│   ├── assets/        # Images, CSS, JS
│   ├── component/     # Navbar
│   ├── config/        # Database config
│   ├── function/      # PHP functions
│   └── upload/        # User uploaded files
└── vendor/            # Composer dependencies (optional)
```

## Default Admin Login

- Username: `admin`
- Password: (sesuai yang di-hash di database)

## Catatan

- Folder `User/upload/` tidak di-commit ke repository (berisi file upload user)
- Pastikan folder `User/upload/` memiliki permission 755
- Untuk production, pastikan menggunakan HTTPS dan prepared statements

## License

© 2025 - FIK UPNVJ
