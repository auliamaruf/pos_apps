# Panduan Proyek Aplikasi POS Dinamis (v1.0.0)

Dokumen ini adalah patokan (*guideline*) dan instruksi bagi Agen AI / Developer dalam mengembangkan aplikasi Point of Sales (POS) ini.

## Teknologi & Arsitektur Utama
- **Framework**: Laravel 11.x, MySQL.
- **Admin Panel & UI**: Filament PHP v3.
- **Kondisi Data**: Dilarang melakukan *hard-code* pada entitas dasar (Kategori, Unit, Pajak, Metode Pembayaran harus dinamis melalui database).

## Batasan Ruang Lingkup Versi 1.0.0
Fitur-fitur ini **wajib** ada dan menjadi fokus pada rilisan pertama:

1. **Keamanan & Multi-Cabang (Tenancy)**:
   - Akses RBAC (Role-Based Access Control) menggunakan Spatie dan Filament Shield.
   - Manajemen user per-cabang / multi-tenant (Tabel `branches`).
2. **Master Data Otomatisasi**:
   - Produk, Varian, Kategori (Hierarki), Satuan/Unit.
   - Manajemen Pelanggan (Customer) & Pemasok (Supplier).
   - Pajak (Tax) & Metode Pembayaran (Payment Method) dinamis.
3. **Manajemen Stok & Rantai Pasok**:
   - Pencatatan stok otomatis (SKU generator).
   - Modul Pembelian (Purchase Orders) dari pemasok untuk menambah stok otomatis.
   - Penyesuaian stok (Stock Opname) & Retur barang.
4. **Transaksi POS & Shift Kasir**:
   - Antarmuka POS kustom menggunakan Livewire yang mudah digunakan.
   - Pencatatan Buka/Tutup laci kasir harian (Shift Management).
   - Cetak nota thermal dan Invoice berbentuk dokumen PDF.
5. **Keuangan Sederhana (Hutang Piutang)**:
   - Melacak jatuh tempo pembayaran pelanggan (Piutang) dan tagihan toko ke supplier (Hutang).
   - Laporan Arus Kas (Kas Masuk/Keluar operasional ruko).

## Ditunda untuk Versi Lanjutan (v2.0.0+)
Fitur-fitur lanjutan (Enterprise) di bawah ini **JANGAN dikembangkan pada versi 1.0.0**, melainkan disiapkan arsitekturnya saja (jika memang terkait):
1. **Promo Engine Otomatis**: (Beli 2 gratis 1, diskon waktu tertentu).
2. **Customer Loyalty System**: (Poin member dan *reward redemption*).
3. **Split Payment**: (Pembayaran terpisah, sebagian tunai, sebagian debit).
4. **Serial Number & Expiry Tracking**: (Pelacakan spesifik tiap barang/batch kedaluwarsa).
5. **Additional Service Charges**: (Biaya kartu kredit, *delivery fee*, asuransi).

---
*Catatan AI Agent: Apabila Anda menerima permintaan dari pengguna untuk menambahkan fitur, pastikan permintaan tersebut sesuai dengan fase v1.0.0 sebelum mengerjakannya.*
