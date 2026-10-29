# PRD: Dashboard Mill Performance PKS Limpah Sejahtera

Versi: 0.1 (draft) | Tanggal: 6 Oktober 2026 | Stack: Laravel

## 1. Latar Belakang

Laporan Mill Performance PKS Limpah Sejahtera saat ini dibuat manual dalam bentuk PPT tiap bulan. Angkanya diambil dari beberapa file Excel (laporan harian pabrik, rekap produksi, rendemen, biaya) dengan cara mengurangi kolom S.D. Bulan Ini dengan kolom Bulan Ini, lalu menghitung rasio dan achievement satu per satu. Proses ini lama, rawan salah hitung, dan sumber angkanya tidak terdokumentasi.

Contoh masalah yang ditemukan saat pengecekan S.D. Agustus 2026:

- Anggaran TBS di PPT 295.242 ton, sedangkan hitungan Excel 295.942 ton.
- Realisasi OER, ALB, Kapasitas, dan UF Commercial di PPT berbeda dari hitungan Excel.
- Biaya (Rp/Kg TBS) tidak ada di Excel produksi.

## 2. Tujuan

1. Menghasilkan halaman Dashboard yang tampilannya sama dengan PPT Mill Performance, otomatis dari data.
2. Menyeragamkan rumus perhitungan agar angka konsisten tiap bulan.
3. Menghilangkan pengurangan kolom Excel dengan menyimpan data mentah per bulan.
4. Memudahkan export hasil untuk presentasi.

Di luar tujuan versi 1: integrasi otomatis ke Excel, banyak pabrik, aplikasi mobile.

## 3. Pengguna

| Peran | Hak akses |
| --- | --- |
| Admin | Input dan edit data, melihat dashboard, export, kelola pengguna |
| Viewer (manajemen) | Melihat dashboard dan export |

## 4. Ruang Lingkup

### Versi 1 (MVP)

1. Dashboard
2. Input Data (realisasi dan anggaran bulanan)
3. Login dan peran pengguna

### Tahap berikutnya

4. Input Biaya (menunggu file biaya Limpah)
5. Export PDF dan gambar
6. Laporan tren bulanan dan perbandingan periode
7. Pengaturan (kapasitas standar, nama pabrik, logo)

## 5. Struktur Menu

1. **Dashboard**
2. **Input Data**: Realisasi, Anggaran, Biaya, Riwayat Input
3. **Data Master**: Indikator, Pengaturan
4. **Laporan / Export**
5. **Pengguna**

## 6. Kebutuhan Fungsional

### 6.1 Dashboard

- F-01: Pilih tahun dan bulan.
- F-02: Tampilkan tabel 9 baris: TBS Proses, Kapasitas, Biaya, UF Commercial, OER, KER, ALB, Oil Losses, Kernel Losses.
- F-03: Kolom tabel: Uraian, Satuan, Realisasi S.D., Anggaran S.D., Achievement (%).
- F-04: Tampilkan 9 kartu ringkasan dengan nilai realisasi dan achievement.
- F-05: Warna achievement: hijau jika ≥ 100%, merah jika \< 100%.
- F-06: Jika data bulan tersebut belum lengkap, tampilkan pesan, bukan angka kosong atau nol.
- F-07: Tombol Export PDF atau gambar (tahap berikutnya).

### 6.2 Input Data

- F-08: Form input realisasi per bulan.
- F-09: Form input anggaran per bulan.
- F-10: Satu data per kombinasi tipe, tahun, dan bulan. Input ulang memperbarui data, bukan menggandakan.
- F-11: Validasi: angka tidak boleh negatif, persen 0 sampai 100, field wajib terisi.
- F-12: Riwayat input: daftar bulan yang sudah diisi, bisa edit.

### 6.3 Pengguna

- F-13: Login dan logout.
- F-14: Admin dapat menambah, mengubah, dan menonaktifkan pengguna.

## 7. Data yang Diinput (per bulan, realisasi dan anggaran)

| Field | Satuan |
| --- | --- |
| TBS diolah | kg |
| CPO | kg |
| Palm Kernel (PK) | kg |
| Jam olah | jam |
| Jam komersial | jam |
| ALB | % |
| Oil losses | % terhadap TBS |
| Kernel losses | % terhadap TBS |
| Total biaya | Rp |

Catatan: Excel pabrik memakai Rp'000 untuk biaya. Sistem menyimpan dalam Rp, jadi input harus dikalikan 1.000.

## 8. Aturan Perhitungan

### 8.1 S.D. bulan X

Semua angka total dijumlahkan dari Januari sampai bulan X (data bulanan), sehingga tidak ada pengurangan kolom.

### 8.2 Indikator

| Indikator | Satuan | Rumus |
| --- | --- | --- |
| TBS Proses | ton | Σ TBS diolah / 1.000 |
| Kapasitas | ton/jam | TBS (ton) / Σ jam olah |
| Biaya | Rp/Kg TBS | Σ total biaya / Σ TBS (kg) |
| UF Commercial | % | TBS (ton) / (kapasitas standar × Σ jam komersial) × 100 |
| OER | % | Σ CPO / Σ TBS × 100 |
| KER | % | Σ PK / Σ TBS × 100 |
| ALB | % | Σ(ALB × CPO) / Σ CPO |
| Oil Losses | % | Σ(oil losses × TBS) / Σ TBS |
| Kernel Losses | % | Σ(kernel losses × TBS) / Σ TBS |

Kapasitas standar = 90 ton/jam (disimpan di pengaturan).

### 8.3 Achievement

| Jenis | Indikator | Rumus |
| --- | --- | --- |
| Makin besar makin bagus | TBS Proses, Kapasitas, UF Commercial, OER, KER | Realisasi / Anggaran × 100 |
| Makin kecil makin bagus | Biaya, ALB, Oil Losses, Kernel Losses | Anggaran / Realisasi × 100 |

Aturan pembulatan mengikuti PPT: TBS tanpa desimal, persen 2 desimal, losses 3 desimal.

## 9. Alur Pemakaian

1. Admin login.
2. Admin membuka Input Data, memilih bulan dan tahun.
3. Admin mengisi realisasi dan anggaran bulan itu, lalu menyimpan.
4. (Tahap berikutnya) Admin mengisi biaya.
5. Admin atau Viewer membuka Dashboard dan memilih bulan.
6. Sistem menjumlahkan Januari sampai bulan terpilih, menghitung indikator dan achievement.
7. Tabel dan kartu tampil seperti PPT.
8. Pengguna meng-export hasilnya untuk presentasi.

## 10. Kebutuhan Non-Fungsional

1. Teknologi: Laravel, Blade, MySQL atau PostgreSQL, Laravel Breeze untuk login.
2. Tampilan dashboard mengikuti tema PPT (hijau, tabel 9 baris, 9 kartu), responsif untuk layar laptop dan proyektor.
3. Perhitungan berada di satu service terpisah agar mudah diuji.
4. Semua perubahan data tercatat (siapa dan kapan).
5. Backup database berkala.

## 11. Kriteria Penerimaan (Acceptance)

Dengan data Januari sampai Agustus 2026 yang diinput, Dashboard S.D. Agustus 2026 menghasilkan:

| Indikator | Target sesuai PPT | Status verifikasi |
| --- | --- | --- |
| TBS Proses (realisasi) | 293.245 ton | Sudah cocok dengan Excel |
| KER | 4,79 | Sudah cocok |
| Oil Losses | 1,277 | Sudah cocok |
| Kernel Losses | 0,131 | Sudah cocok |
| Kapasitas | 87,56 | Belum cocok (Excel 88,33) |
| UF Commercial | 81,5 | Belum cocok (Excel 81,42) |
| OER | 20,37 | Belum cocok (Excel 20,48) |
| ALB | 3,41 | Belum cocok (Excel 3,56) |
| Biaya | 66,71 | Belum ada sumber data |

Versi 1 dianggap berhasil jika 4 indikator yang sudah cocok menghasilkan angka identik dengan PPT, dan sisanya menghasilkan angka yang bisa dijelaskan sumbernya.

## 12. Masalah Terbuka (harus dijawab sebelum rilis penuh)

1. **Anggaran TBS S.D. Agustus:** PPT 295.242 atau Excel 295.942? Konfirmasi ke pembuat PPT.
2. **Sumber OER 20,37 dan 20,89:** laporan lain, CPO yang disesuaikan stok, atau lainnya.
3. **Sumber ALB 3,41:** kemungkinan sheet Lab atau laporan mutu.
4. **Sumber Kapasitas 87,56:** jam olah yang dipakai berbeda sekitar 29 jam, atau memakai kolom yang masih termasuk September.
5. **Rumus jam komersial untuk UF Commercial:** perlu dicek formula selnya di Excel.
6. **Sumber Biaya 66,71 dan 74,22:** menunggu file biaya produksi Limpah. File contoh yang ada milik PKS lain (Senamanenek-2), jadi baris total yang dipakai belum pasti.
7. **Pembobot ALB dan losses:** asumsi saat ini CPO dan TBS, perlu dikonfirmasi.
8. **Granularitas input:** per bulan atau per hari.
9. **Cara pengisian data:** input manual saja, atau nanti ada import dari Excel (saat ini diputuskan tanpa upload Excel).

## 13. Asumsi dan Risiko

| Risiko | Dampak | Penanganan |
| --- | --- | --- |
| Angka sistem berbeda dari PPT | Dipertanyakan pengguna | Selesaikan masalah terbuka no. 1 sampai 6 sebelum rilis |
| Kerja dobel (Excel dan sistem) | Pemakai enggan | Batasi field minimal, evaluasi opsi import Excel |
| Format laporan berubah | Rumus tidak sesuai | Rumus disimpan di satu service, mudah diubah |
| Data biaya terlambat | Baris Biaya kosong | Tampilkan "Belum tersedia", bukan nol |
| Hanya satu pabrik dan satu laporan | Manfaat kecil dibanding perawatan | Konfirmasi kebutuhan dengan pemakai; alternatif template Excel otomatis |

## 14. Tahapan Pengerjaan

| Tahap | Isi |
| --- | --- |
| 1 | Konfirmasi masalah terbuka dengan pembuat PPT |
| 2 | Rancang database, buat service perhitungan, uji dengan angka yang sudah cocok |
| 3 | Dashboard (tabel dan kartu) dengan data contoh |
| 4 | Form input realisasi dan anggaran |
| 5 | Login dan peran |
| 6 | Input Biaya setelah file Limpah ada |
| 7 | Export PDF, tren, dan perbandingan |

## 15. Indikator Keberhasilan

1. Waktu pembuatan laporan bulanan turun dari proses manual menjadi beberapa menit.
2. Angka Dashboard sama dengan PPT yang disetujui untuk semua 9 indikator.
3. Tidak ada koreksi angka berulang antar bulan akibat salah hitung manual.