# Panduan Upload ke GitHub

## Langkah 1: Inisialisasi Git

Buka terminal/command prompt di folder project, lalu jalankan:

```bash
git init
```

## Langkah 2: Tambahkan semua file

```bash
git add .
```

File yang akan diabaikan (tidak di-upload):
- `.kiro/` - Konfigurasi Kiro IDE
- `User/upload/*` - File upload user (kecuali .gitkeep)
- `vendor/` - Dependencies Composer
- `Admin - Copy/` - Folder duplikat

## Langkah 3: Commit pertama

```bash
git commit -m "Initial commit: Sistem Peminjaman FIK UPNVJ"
```

## Langkah 4: Buat repository di GitHub

1. Buka https://github.com
2. Login ke akun GitHub Anda
3. Klik tombol "+" di pojok kanan atas
4. Pilih "New repository"
5. Isi nama repository (contoh: `sistem-peminjaman-fik`)
6. Pilih "Public" atau "Private"
7. **JANGAN** centang "Initialize with README" (karena sudah ada)
8. Klik "Create repository"

## Langkah 5: Hubungkan dengan GitHub

Setelah repository dibuat, GitHub akan menampilkan perintah. Jalankan:

```bash
git remote add origin https://github.com/USERNAME/NAMA-REPO.git
git branch -M main
git push -u origin main
```

Ganti `USERNAME` dan `NAMA-REPO` sesuai dengan repository Anda.

## Langkah 6: Verifikasi

Buka repository di GitHub, pastikan:
- ✅ Folder `.kiro/` TIDAK ada
- ✅ Folder `User/upload/` ada tapi kosong (hanya .gitkeep)
- ✅ Folder `vendor/` TIDAK ada
- ✅ Folder `Admin - Copy/` TIDAK ada
- ✅ File README.md terlihat

## Update ke GitHub (setelah ada perubahan)

```bash
git add .
git commit -m "Deskripsi perubahan"
git push
```

## Tips

- Gunakan commit message yang jelas (contoh: "Fix: bug pada filter tanggal", "Add: fitur export PDF")
- Commit secara berkala, jangan tunggu terlalu banyak perubahan
- Jangan commit file sensitif (password, API key, dll)

## Troubleshooting

### Error: "remote origin already exists"
```bash
git remote remove origin
git remote add origin https://github.com/USERNAME/NAMA-REPO.git
```

### Error: "Permission denied"
Gunakan Personal Access Token (PAT) sebagai password, bukan password GitHub biasa.
Buat PAT di: Settings → Developer settings → Personal access tokens

### File yang tidak sengaja ter-commit
```bash
git rm --cached NAMA-FILE
git commit -m "Remove sensitive file"
git push
```

## Clone Repository (untuk komputer lain)

```bash
git clone https://github.com/USERNAME/NAMA-REPO.git
cd NAMA-REPO
```

Jangan lupa:
1. Import database
2. Buat folder `User/upload/` dengan permission 755
3. Konfigurasi database di `config.php`
