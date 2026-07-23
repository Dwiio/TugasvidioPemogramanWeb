# 🛒 Northwind Customer & Order Management System (PHP & MySQL)

[![PHP](https://img.shields.io/badge/PHP-7.4%20%7C%208.x-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![YouTube](https://img.shields.io/badge/Demo-YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://youtu.be/3tvybMLQ2Cg)

> Aplikasi web berbasis **PHP Native** dan **Database Northwind** untuk menampilkan daftar customer, riwayat pemesanan (order list), hingga rincian kalkulasi detail order beserta total biayanya.

---

## 📽️ Video Demo Practicum

Proses *coding* dari awal hingga demo pengujian aplikasi dapat disaksikan pada link berikut:
👉 **[Watch Demo Video on YouTube](https://youtu.be/3tvybMLQ2Cg)** *(by Dwirizki Adithya Putra - NIM: 123240021)*

---

## 📋 Fitur Utama

1. **Daftar Customer (`customers.php`)**
   - Menampilkan tabel seluruh data *Customer ID* dan *Company Name* dari database Northwind.
   - Dilengkapi navigasi/link aksi untuk melihat daftar riwayat pemesanan dari customer yang dipilih.

2. **Daftar Pesanan (`orderlist.php`)**
   - Menampilkan seluruh daftar transaksi/order (`Order ID` & `Order Date`) berdasarkan customer yang dipilih.
   - Tombol kembali menuju daftar customer utama.
   - Aksi link untuk melihat rincian detail barang yang dibeli per pesanan.

3. **Rincian Detail Pesanan (`orderdetail.php`)**
   - Menampilkan detail produk yang dipesan (`Product Name`, `Unit Price`, `Quantity`, dan `Discount`).
   - Kalkulasi otomatis nilai **Subtotal** tiap barang dengan memperhitungkan diskon (`Unit Price * Quantity * (1 - Discount)`).
   - Menghitung nilai **Grand Total** pembayaran dari keseluruhan item yang dibeli.
   - Fitur navigasi kembali (*JavaScript Back History*).

---

## 🗂️ Struktur Folder & File Project

```text
TugasvidioPemogramanWeb-main/
├── config/
│   └── koneksi.php       # File konfigurasi koneksi database MySQL (mysqli)
├── customers.php         # Halaman utama daftar customer
├── orderlist.php         # Halaman daftar order per customer
├── orderdetail.php       # Halaman rincian detail produk & perhitungan subtotal/total
└── nwind2211.sql         # Database Dump (Sample Database Northwind)
