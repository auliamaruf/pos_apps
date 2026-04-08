# Panduan Proyek Aplikasi POS Dinamis

Dokumen ini adalah patokan (*guideline*) dan instruksi pengembangan. Bagian ini juga berfungsi sebagai **Changelog** untuk melacak evolusi fitur aplikasi.

## Teknologi & Arsitektur Utama
- **Framework**: Laravel 11.x, MySQL.
- **Admin Panel & UI**: Filament PHP v3.
- **Kondisi Data**: Dilarang melakukan *hard-code* pada entitas dasar (Kategori, Unit, Pajak, Metode Pembayaran harus dinamis melalui database).

---

## [V1.1.0] - Marketing & CRM Phase (Planned)
Fitur-fitur ini menjadi fokus pengembangan pada pembaruan versi 1.1.0:
1. **Promo & Discount Engine**:
   - Pengaturan diskon nominal/persentase.
   - Minimal belanja untuk aktivasi promo.
2. **Customer Loyalty System**:
   - Akumulasi poin tiap transaksi (Reward points) berdasarkan nilai belanja.
   - Penukaran poin sebagai potongan harga belanja.
3. **Split Payment**:
   - Mendukung pembayaran satu transaksi menggunakan >1 metode pembayaran (Contoh: Tunai Rp 50rb + Sisanya via QRIS).
4. **Advanced Reporting**:
   - Laporan Laba Rugi sederhana (Penjualan - HPP - Beban/Expense).
   - Export laporan ke format Excel.

---

## [V1.0.0] - Stable Release (Completed)
Fokus pada pondasi utama aplikasi dan manajemen stok multi-cabang.
1. **Keamanan & Multi-Cabang (Tenancy)**:
   - Akses RBAC (Role-Based Access Control) menggunakan Spatie dan Filament Shield.
   - Manajemen user per-cabang / multi-tenant (Tabel `branches`).
2. **Master Data Otomatisasi**:
   - Produk, Varian, Kategori (Hierarki), Satuan/Unit.
   - Manajemen Pelanggan (Customer) & Pemasok (Supplier).
   - Pajak (Tax) & Metode Pembayaran (Payment Method) dinamis.
3. **Manajemen Stok & Rantai Pasok**:
   - Pencatatan stok otomatis (SKU generator).
   - Modul Pembelian (Purchase Orders) dengan pelacakan Hutang (AP).
   - Penyesuaian stok (Stock Opname) & Observasi stok otomatis.
4. **Transaksi POS & Shift Kasir**:
   - Antarmuka POS kustom menggunakan Livewire yang responsif.
   - Manajemen Shift (Buka/Tutup kasir) dan pelacakan Arus Kas (Expense).
   - Cetak Invoice berbentuk dokumen PDF.

---

## Ditunda untuk Versi Lanjutan (v2.0.0+)
1. **Serial Number & Expiry Tracking**: (Pelacakan spesifik tiap barang/batch kedaluwarsa).
2. **Additional Service Charges**: (Biaya kartu kredit, *delivery fee*, asuransi).
3. **Multi-Currency & Complex Tax**: (Pengaturan pajak kompleks per wilayah/negara).

---
*Catatan AI Agent: Gunakan dokumen ini sebagai acuan fitur yang sedang aktif dikerjakan.*
