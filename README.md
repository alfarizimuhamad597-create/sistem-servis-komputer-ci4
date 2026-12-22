# Sistem Informasi Servis Komputer (Al Service) — CodeIgniter 4

Aplikasi manajemen data master servis komputer berbasis **CodeIgniter 4**, **Bootstrap 5.3**, dan **MySQL** (`db_servis_komputer`).

## Struktur Modul
- **Beranda / Dashboard**: Ringkasan jumlah data & stok menipis (`DashboardController`, `views/dashboard/index.php`)
- **Pengguna**: Manajemen akun & role (`pengguna`)
- **Teknisi**: Data teknisi & spesialisasi (`teknisi`)
- **Suku Cadang**: Katalog kode, harga, dan stok (`suku_cadang`)
- **Pelanggan**: Data pelanggan (`pelanggan`)
- **Perangkat**: Data perangkat servis berelasi ke pelanggan (`perangkat`)

## Cara Menjalankan di Lokal
1. Salin konfigurasi environment:
   ```bash
   cp env .env
