# Fresh Consultant

Fresh Consultant 1.4.0 adalah tema WordPress klasik untuk katalog pelatihan, detail pelatihan, dan pendaftaran. Tema memakai Bootstrap 5.3 dan mendukung editor blok Gutenberg.

**Persyaratan** — WordPress 6.6 atau lebih baru dan PHP 8.1 atau lebih baru. Untuk memasang konten contoh, Media Library harus bisa menerima unggahan dan server harus mendukung pemrosesan gambar WebP. Dependensi sudah disertakan di folder tema.

## Cara memasang

1. Kloning repositori ini atau ambil folder `fresh-consultant` dari repositori.
2. Salin folder `fresh-consultant` ke `wp-content/themes/` pada instalasi WordPress. Pastikan berkas tema berada di `wp-content/themes/fresh-consultant/style.css`.
3. Masuk ke dasbor WordPress sebagai administrator. Buka **Tampilan → Tema**, lalu aktifkan **Fresh Consultant**. Pada dasbor berbahasa Inggris, buka **Appearance → Themes**.
4. Untuk menyiapkan tampilan berdasarkan desain referensi, buka **Tampilan → Konten contoh Fresh**, lalu klik **Pasang konten contoh**. Langkah ini menambahkan halaman, pos pelatihan, gambar, kategori, dan menu yang bisa diedit.
5. Buka **Pengaturan → Membaca**. Pilih halaman yang memakai templat **Katalog pelatihan** sebagai beranda statis dan **Artikel** sebagai halaman pos. Buka **Tampilan → Menu** untuk memeriksa penempatan **Navigasi utama** dan **Navigasi footer**.
6. Buka **Tampilan → Sesuaikan → Fresh Consultant**. Pilih halaman kontak dan pendaftaran, isi detail perusahaan, dan atur **Email penerima pendaftaran**. Pengaturan penerima yang kosong menggunakan email administrator WordPress.
7. Kirim satu pendaftaran uji dari situs dan pastikan email masuk ke kotak masuk penerima. Tinjau tanggal, kontak, tautan sosial, dan gambar contoh sebelum menerbitkan situs.

## Mengelola konten

| Bagian | Cara mengubahnya |
| --- | --- |
| Judul dan foto beranda | Edit halaman **Katalog pelatihan**. Ubah judul halaman, kutipan untuk label “Program Pelatihan”, dan gambar unggulan. |
| Kartu dan detail pelatihan | Buat pos dengan templat **Detail pelatihan**. Isi judul, foto, tanggal, serta kategori sertifikasi, metode, dan lokasi. Gunakan pola Gutenberg **Bagian detail pelatihan** untuk kurikulum, persyaratan, fasilitas, dan jadwal. |
| Formulir pendaftaran | Tetapkan templat **Pendaftaran pelatihan** pada halaman tujuan. Judul, kutipan, gambar unggulan, dan pengantar dapat diedit dari halaman tersebut. |
| Header dan footer | Kelola tautan di **Tampilan → Menu**. Ubah logo, kontak, dan media sosial di **Tampilan → Sesuaikan**. |
| Durasi skeleton | Buka **Tampilan → Sesuaikan → Fresh Consultant → Durasi skeleton (ms)**. Nilai awalnya **850 ms**. Rentangnya **0–3000 ms**. Pilih **0** untuk menghilangkan skeleton dan jeda demo. |

## Penggunaan AI

**ChatGPT melalui Codex** membantu pengembangan tema, mulai dari analisis desain hingga verifikasi hasil.

- **Analisis referensi.** AI membantu mengurai tiga screenshot menjadi komponen yang bisa digunakan ulang. Tata letak, ukuran, jarak, dan warna diperiksa kembali lewat perbandingan screenshot dengan dimensi yang sama.
- **Implementasi.** AI membantu menulis dan memperbaiki templat PHP WordPress, gaya responsif Bootstrap, pola Gutenberg, validasi formulir, animasi Anime.js, dan skeleton loading. Konten situs dikelola melalui fitur bawaan WordPress.
- **Pengolahan aset.** Foto dan logo contoh diturunkan dari screenshot yang disediakan. Beberapa gambar dipotong atau direkonstruksi untuk memisahkan tulisan dan kontrol antarmuka dari foto. Aset dapat diganti melalui Media Library.
- **Pengujian.** AI membantu menyiapkan dan menjalankan pemeriksaan browser pada ukuran desktop, tablet, dan ponsel. Pengujian mencakup pencarian, filter, menu, pengeditan Gutenberg, serta pengiriman formulir ke kotak masuk SMTP lokal. Skenario gagal kirim diuji dengan simulasi. Pengiriman email produksi perlu diuji pada hosting tujuan.

AI digunakan selama proses pengembangan. Situs yang dipasang berjalan dengan WordPress serta aset Bootstrap dan JavaScript lokal.

Dokumentasi teknis tambahan ada di `README.md` dalam folder tema.
