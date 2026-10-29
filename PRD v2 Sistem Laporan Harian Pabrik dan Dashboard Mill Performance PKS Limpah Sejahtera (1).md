# PRD v2: Sistem Laporan Harian Pabrik dan Dashboard Mill Performance

PKS Limpah Sejahtera | Versi 2.0 (draft) | 8 Oktober 2026 | Stack: Laravel, Blade, MySQL

## 1. Latar Belakang dan Tujuan

Saat ini laporan pabrik dikerjakan di satu file Excel besar (L.xlsx, 27 sheet). Petugas mengetik data harian di beberapa sheet (TBS, Shift, Lab, Stock, Detail\_Kirim, dan lainnya), lalu sheet LPH menghitungnya. Hasilnya dipindahkan ke PPT Mill Performance tiap bulan.

Masalah yang ditemukan dari pemeriksaan file:

- Kolom harian dan kolom bulanan di LPH berisi angka yang di-paste (tombol salin hari dan salin akhir bulan), bukan rumus. Riwayat bergantung pada kebiasaan menyalin.
- Mengganti tanggal di LPH tidak menghasilkan angka bulan lalu yang benar, karena kolom harian hanya memuat bulan berjalan.
- PPT bercampur: sebagian angka S.D. Agustus (TBS, KER), sebagian bulan Agustus saja (OER, ALB), sebagian dari tanggal lain (UF, Kapasitas). Anggaran TBS di PPT (295.242) salah ketik, yang benar 295.942.

Tujuan sistem:

1. Menggantikan Excel sebagai tempat input data harian dan perhitungan.
2. Menampilkan hasil akhir yang sama dengan PPT: tabel 9 indikator dan 9 kartu gauge, otomatis untuk bulan yang dipilih.
3. Menyimpan data harian secara permanen sehingga S.D. dan bulanan dihitung dari sumber yang sama.
4. Mengurangi kesalahan hitung dan kerja salin-tempel.

## 2. Keputusan yang Sudah Diambil

| Topik | Keputusan |
| --- | --- |
| Teknologi | Laravel, Blade, MySQL (Laragon), Breeze, peran Admin dan Viewer |
| Cara hitung | S.D. dihitung dari data mentah. Semua indikator memakai S.D. yang benar (tidak ada campuran S.D. dan bulanan) |
| Selisih dengan PPT lama | Selisih kecil (OER, ALB, Kapasitas) diterima, sumber angka PPT tidak diusut |
| Biaya | Ditunda sampai file biaya Limpah ada. Tampil "Belum tersedia" |
| Export PDF dan gambar | Dibatalkan |
| Warna achievement | Hijau jika 100 persen atau lebih, amber jika di bawah 100, abu-abu jika kosong. Tidak ada merah |
| Stok tangki | Mengikuti cara Excel: petugas mengisi tinggi dan suhu, sistem menghitung volume dan kg dari tabel kalibrasi |
| Data harian lama | Tidak diimpor. Dipakai saldo awal S.D. pada tanggal peralihan, ditambah 18 angka bulanan historis untuk grafik tren |
| Import 18 angka | Tetap ada sampai semua modul harian selesai |

## 3. Pengguna dan Peran

| Peran | Hak akses |
| --- | --- |
| Admin | Semua menu: input, master data, saldo awal, pengguna |
| Petugas | Mengisi data harian modul yang ditugaskan (misalnya Petugas Lab hanya Lab) |
| Viewer | Melihat Dashboard dan rincian |

Peran Petugas per modul bersifat opsional pada tahap awal. Jika belum dibutuhkan, Admin mengisi semuanya.

## 4. Ruang Lingkup dan Tahapan

| Tahap | Modul | Indikator yang jadi otomatis |
| --- | --- | --- |
| 0 | Master data, anggaran bulanan, saldo awal, tanggal peralihan | (fondasi) |
| 1 | Penerimaan TBS harian, Shift harian | TBS Proses, Kapasitas, UF Commercial |
| 2 | Lab harian | ALB, Oil Losses, Kernel Losses |
| 3 | Stok tangki harian, Pengiriman | OER, KER |
| 4 (opsional) | Mutu TBS, By-product, Power, minyak limbah | Rincian tambahan |
| Nanti | Biaya | Biaya |

Selama sebuah tahap belum selesai, indikator terkait tetap memakai angka dari import 18 angka. Begitu modulnya jadi dan lolos pemeriksaan, indikator itu berpindah ke hitungan otomatis.

Di luar ruang lingkup: pembacaan otomatis file Excel harian, aplikasi mobile, banyak pabrik, export.

## 5. Peta Sheet Excel ke Sistem

| Sheet Excel | Isi | Di sistem |
| --- | --- | --- |
| TBS | Penerimaan TBS per supplier per hari | Modul Penerimaan TBS (tahap 1) |
| Shift | Jam shift, start-stop, HM press, down time per mesin, jam tidak produktif | Modul Shift (tahap 1) |
| Anggaran | Anggaran bulanan setahun | Master Anggaran (tahap 0) |
| Lab | Mutu CPO dan PK, losses per titik, kalsium | Modul Lab (tahap 2) |
| Stock | Pengukuran tangki harian | Modul Stok Tangki (tahap 3) |
| Detail\_Kirim | Pengiriman per truk | Modul Pengiriman (tahap 3) |
| Table\_T, Table\_S, SG | Kalibrasi tangki dan faktor suhu | Master kalibrasi, diimpor sekali |
| Mutu\_TBS, By\_Product, Power, POME\_OIL, Minyak di Limbah | Data pendukung | Tahap 4 (opsional) |
| Proses, LPH, Rend\_M, Prod\_M, Rend\_D | Hitungan dan laporan | Digantikan hitungan sistem dan Dashboard |
| BA, Estate\_BP, Sheet1 sampai Sheet3, Jam Proses | Daftar pendukung dan sisa | Tidak dipindahkan |

TBS\_H berisi penerimaan TBS per jam (24 baris per supplier per hari). Totalnya harus sama dengan total harian di sheet TBS: TBS\_H memuat pemeriksaan yang menampilkan CHECK jika berbeda (hari 1 KLS 1: 260.760 kg di kedua sheet). Jadi di Excel data yang sama diketik dua kali. Di sistem, total harian per supplier diinput sekali (tahap 1); rincian per jam bersifat opsional (tahap 4) dan, jika diisi, jumlahnya divalidasi sama dengan total harian. Sheet Hari hanya menghitung hari proses, weekdays, dan Minggu dari kolom TBS diolah dan tanggal di LPH, jadi tidak perlu diinput.

## 6. Aturan Perhitungan

### 6.1 Prinsip

S.D. bulan X = jumlah data harian dari tanggal peralihan sampai akhir bulan X, ditambah saldo awal. Rasio selalu dihitung ulang dari total mentah, tidak dari rata-rata rasio harian.

### 6.2 Indikator

| Indikator | Rumus | Status verifikasi |
| --- | --- | --- |
| TBS Proses (ton) | Jumlah TBS diolah / 1.000. TBS diolah per hari = jumlah lori diolah x muatan rata-rata lori | Dicek dengan angka September: 825 lori x 30,75 = 25.368 ton. Rumus muatan rata-rata perlu diverifikasi di tahap 1 |
| Kapasitas (ton/jam) | TBS (ton) / jam olah | Terverifikasi: S.D. Agustus 293.245 / 3.320 = 88,33, sama dengan kolom S.D. Agustus di LPH |
| UF Commercial (%) | TBS (ton) / (kapasitas standar 90 x hari proses real / hari proses anggaran x nomor bulan x 500) x 100 | Terverifikasi: 318.613 / (90 x 219/227 x 9 x 500) = 81,54 |
| OER (%) | CPO / TBS diolah x 100. CPO = stok akhir - stok awal + pengiriman | Rumus OER terverifikasi. Rumus produksi CPO perlu dicek di tahap 3 |
| KER (%) | PK / TBS diolah x 100 | Terverifikasi: S.D. Agustus 4,7855 |
| ALB (%) | Rata-rata tertimbang mutu CPO | Perlu diverifikasi pembobotnya (Excel S.D. Agustus 3,569) |
| Oil Losses (%) | Jumlah losses per titik terhadap TBS | Perlu diverifikasi di tahap 2 |
| Kernel Losses (%) | Jumlah losses per titik terhadap TBS | Perlu diverifikasi di tahap 2 |
| Biaya (Rp/Kg TBS) | Total biaya / TBS | Ditunda |

### 6.3 Achievement

| Jenis | Indikator | Rumus |
| --- | --- | --- |
| Makin besar makin bagus | TBS Proses, Kapasitas, UF Commercial, OER, KER | Realisasi / Anggaran x 100 |
| Makin kecil makin bagus | Biaya, ALB, Oil Losses, Kernel Losses | Anggaran / Realisasi x 100 |

Anggaran S.D. memakai rumus yang sama dari tabel anggaran bulanan (angka total dijumlahkan Januari sampai bulan X; OER, KER, dan Kapasitas anggaran dihitung dari total itu; ALB dan losses memakai standar langsung). Jika data kosong atau pembagi nol, hasilnya kosong (null), bukan nol.

### 6.4 Tampilan Hasil

- Tabel 9 baris dengan judul kolom mengikuti periode ("Realisasi S.D. Agustus 2026"), baris selang-seling putih dan hijau muda.
- 9 kartu gauge: nilai realisasi, busur sesuai achievement, persen di bawah busur.
- Klik baris atau kartu membuka panel rincian (tahap 4 dan modul harian menyediakan isinya).
- Grafik tren satu indikator (pilih lewat tab), tampil jika ada minimal 2 bulan data.

## 7. Model Data

### 7.1 Master (tahap 0)

| Tabel | Isi |
| --- | --- |
| supplier | kode, nama, kategori (Inti, Plasma, Luar) |
| tangki | kode (ST-1, ST-2, POT-1, CT-1, dan seterusnya), nama, jenis produk |
| kalibrasi\_tangki | tangki, tinggi (cm), volume (liter) |
| faktor\_suhu | suhu (C), berat jenis, faktor per tangki |
| anggaran\_bulanan | tahun, bulan, TBS, CPO, PK (kg), jam olah, hari proses, kapasitas standar, standar ALB, kadar air, kadar kotoran, standar oil losses dan kernel losses (total dan per titik) |
| saldo\_awal | tanggal peralihan, total TBS, CPO, PK, jam olah, hari proses, serta pembobot ALB dan losses, S.D. sampai tanggal peralihan |
| kpi\_periode | 18 angka ringkasan per bulan (sudah ada), dipakai untuk riwayat dan sebagai cadangan |

### 7.2 Harian

| Tabel | Kolom utama |
| --- | --- |
| penerimaan\_tbs | tanggal, supplier, berat (kg), jumlah trip |
| shift\_harian | tanggal, shift 1-3, jam masuk dan pulang, jam start dan stop, HM awal dan akhir press, jam down time per mesin, jam tidak produktif dan alasan, jumlah lori diolah |
| lab\_harian | tanggal, mutu CPO (FFA, moisture, dirt), mutu PK (FFA, moisture, dirt, broken), losses per titik (janjang kosong, berondolan, cyclone fibre, nut basah, final effluent, USB, solid decanter, serta komponen kernel), kalsium |
| stok\_tangki\_harian | tanggal, tangki, tinggi, suhu, FFA, moisture, dirt. Dihitung otomatis: volume, estimasi, stok (kg) |
| pengiriman | tanggal, no. DO, produk, no. kontrak, sertifikasi, no. polisi, jumlah (kg), tangki atau silo, mutu (ALB, kadar air, kadar kotoran, broken, M&I) |

Hari proses real = jumlah tanggal dalam bulan dengan TBS diolah lebih dari nol (terverifikasi dari sheet Hari, yang menghitung kolom TBS diolah harian bernilai lebih dari nol). Hari proses anggaran diambil dari tabel anggaran bulanan.

## 8. Peralihan dari Excel

1. Pilih tanggal peralihan, misalnya awal bulan baru setelah modul harian selesai diuji.
2. Isi saldo awal dengan nilai S.D. sampai tanggal itu dari kolom S.D. di Excel (kolom S.D. bulan lalu di LPH dihitung dari kolom bulanan yang berisi nilai tetap, jadi bisa dipakai).
3. Impor 18 angka bulanan Januari sampai bulan terakhir sebagai riwayat, supaya grafik tren dan Dashboard bulan lama tetap tampil.
4. Jalankan paralel satu bulan: input di Excel dan sistem, lalu bandingkan.
5. Setelah selisihnya wajar, hentikan input di Excel.

## 9. Kriteria Penerimaan

Tiap tahap dianggap selesai jika hasil sistem sama dengan Excel untuk periode yang sama. Patokan dari file L.xlsx:

| Indikator | S.D. Agustus 2026 di Excel | S.D. 20 September 2026 di Excel |
| --- | --- | --- |
| TBS diolah (kg) | 293.245.354 | 318.613.466 |
| Kapasitas (ton/jam) | 88,33 | 87,58 |
| UF Commercial (%) | belum tersimpan (hitung dari rumus) | 81,54 |
| OER (%) | 20,48 | 20,45 |
| KER (%) | 4,79 | 4,86 |
| ALB (%) | 3,57 | 3,56 |
| Oil Losses (%) | 1,277 | 1,277 |
| Kernel Losses (%) | 0,131 | 0,131 |

Batas selisih: angka yang tampil dibulatkan sama dengan Excel (tanpa selisih pada desimal yang ditampilkan).

## 10. Masalah Terbuka

1. Rumus TBS diolah: sumber jumlah lori diolah dan muatan rata-rata lori perlu dilacak dari sheet Proses dan Shift.
2. Rumus produksi CPO dan PK dari stok dan pengiriman perlu dilacak, termasuk penanganan pengiriman antar hari.
3. Pembobot ALB dan cara hitung losses per titik terhadap TBS.
4. Definisi hari proses (real dan anggaran) dan nilai 500 jam per bulan pada rumus UF Commercial: tetap atau diatur per tahun.
5. Siapa yang mengisi tiap modul, dan apakah perlu peran Petugas per modul.
6. Kolom kernel losses di sheet Lab (kolom setelah losses minyak) belum diperiksa.
7. Biaya: menunggu file biaya Limpah.
8. Granularitas data stok tangki: satu pengukuran per hari atau beberapa kali per hari.

## 11. Risiko

| Risiko | Penanganan |
| --- | --- |
| Angka sistem berbeda dari Excel | Pemeriksaan per tahap dengan patokan di bagian 9, jalan paralel satu bulan |
| Input harian memberatkan petugas | Modul bertahap, form seperti tabel di Excel, dukung paste dari Excel pada tahap lanjut |
| Format Excel berubah | Rumus terpusat di satu service, mudah diubah |
| Rumus belum sepenuhnya terverifikasi | Tiap tahap dimulai dengan membuka dan memverifikasi rumus sheet terkait |
| Data harian lama tidak ada di sistem | Saldo awal dan 18 angka historis, data harian Excel tetap disimpan sebagai arsip |

## 12. Urutan Pengerjaan

1. Tahap 0: master data, anggaran, saldo awal, tanggal peralihan.
2. Tahap 1: Penerimaan TBS dan Shift, lalu indikator TBS Proses, Kapasitas, UF Commercial otomatis.
3. Tahap 2: Lab, lalu ALB, Oil Losses, Kernel Losses otomatis.
4. Tahap 3: Stok tangki dan Pengiriman, lalu OER dan KER otomatis.
5. Tahap 4 (opsional): Mutu TBS, By-product, Power.
6. Biaya setelah file Limpah ada.
