# RESLVD Easy Backup: Panduan Cadangan dan Pemulihan

Cadangan manual untuk **instalasi WordPress tunggal**. Tidak ada Bash, tidak ada `mysqldump`, tidak ada job cron server, tidak ada pendaftaran eksternal, dan tidak ada ketergantungan pada cloud.

## Pemasangan

[Lihat alur cadangan dan layar gambar](https://reslvd.com/reslvd-easy-backup/#tour-title)

1. Dalam WordPress, buka **Plugin → Tambah Plugin Baru → Unggah Plugin** dan pilih `reslvd-easy-backup.2.0.1.zip`.
2. Aktifkan plugin dan pilih **Easy Backup** di bagian atas sidebar admin WordPress.
3. Periksa folder cadangan yang disarankan. Harus **di luar akar web publik** dan dapat ditulis oleh PHP. Jika WordPress tidak dapat membuat folder secara otomatis, masukkan jalur server absolut yang sesuai dan klik **Simpan pengaturan**.
4. Pilih apakah Anda ingin mengekspor hanya tabel dengan awalan WordPress atau semua tabel dalam basis data. Anda juga dapat mengganti alamat email tujuan notifikasi. Secara bawaan, RESLVD Easy Backup menggunakan alamat email administrator WordPress. Notifikasi dapat dinonaktifkan di Pengaturan.
5. Klik **Buat cadangan** dan biarkan tab peramban tetap terbuka. Setelah pencadangan selesai, unduh berkas ZIP. Jika koneksi terputus, buka kembali halaman dan klik **Lanjutkan**. Jika server mendeteksi penulisan yang terputus, cadangan yang belum selesai akan dibuang dan Anda harus memulai lagi dari awal.

## Apa yang termasuk dalam cadangan?

- `site/`: Semua berkas reguler dan folder kosong **di dalam `ABSPATH`** (direktori instalasi WordPress).
- `database.sql.gz` berisi hasil ekspor SQL dari tabel dengan awalan WordPress secara bawaan. Anda juga dapat memilih semua tabel dasar dalam basis data yang sama.
- `external-config/wp-config.php`: Dikirimkan secara tambahan ketika berkas konfigurasi WordPress berada di direktori di atas `ABSPATH`.
- `manifest.json`: Data metadata dasar tentang cadangan, seperti URL situs, waktu pembuatan, versi WordPress, cakupan tabel, dan jumlah berkas.

**Penting:** Berkas situs secara reguler disimpan tanpa kompresi tambahan sehingga arsip dapat ditulis dalam langkah-langkah singkat yang dapat diresum. Ekspor SQL dikompresi dengan gzip dan secara teknis terdiri dari beberapa anggota gzip standar. Untuk membuka ekspor basis data, Anda dapat menggunakan perintah seperti `gzip -dc database.sql.gz > database.sql` pada sistem yang memiliki gzip. Berkas situs eksternal di luar `ABSPATH` (kecuali untuk `wp-config.php` eksternal yang terdeteksi) tidak termasuk.

## Pemulihan secara manual

**Uji pemulihan terlebih dahulu di lingkungan staging atau pengembangan.** Versi 2.0.1 **tidak** memiliki tombol pemulihan dan belum diverifikasi di lingkungan produksi.

1. Ekstrak berkas ZIP di komputer Anda dan baca `manifest.json`. Pastikan arsip tersebut berasal dari situs yang benar dan berisi tabel yang diinginkan.
2. Sebelum melakukan perubahan, buat cadangan tambahan untuk situs tujuan dan basis datanya.
3. Salin kembali isi `site/` ke direktori instalasi WordPress yang benar. Jika semula `wp-config.php` berada satu tingkat di atas direktori tersebut, salin `external-config/wp-config.php` ke lokasi semula. **Jangan memindahkannya secara otomatis ke direktori utama web yang dapat diakses publik.**
4. Ekstrak `database.sql.gz` sepenuhnya dengan program yang mendukung gzip. Gunakan klien yang sesuai untuk mengimpor hasil ekspor SQL ke basis data MySQL atau MariaDB yang benar. Berkas ini memuat perintah `DROP TABLE IF EXISTS` dan **menggantikan tabel yang disertakan**. Impor ke situs aktif dapat menimpa data secara permanen.
5. Periksa kredensial basis data, awalan tabel, dan URL. Jika memulihkan situs ke domain lain, gunakan alat pencarian dan penggantian yang mendukung data terserialisasi.

Basis data WordPress dapat berubah selama proses pencadangan bertahap. Hasil ekspor **bukan snapshot basis data yang menjamin konsistensi transaksi**. Jika konsistensi transaksi sangat penting, aktifkan mode pemeliharaan atau hentikan operasi penulisan dan buat juga cadangan server yang konsisten di lokasi eksternal.

## Kebutuhan dan keterbatasan

- WordPress 6.4+ dan PHP 7.4+.
- Diperlukan **PHP 64-bit** karena dukungan ZIP64 diperlukan untuk cadangan yang lebih besar.
- Ekstensi PHP **zlib** harus tersedia untuk ekspor basis data menggunakan gzip.
- Diperlukan direktori lokal yang dapat ditulis **di luar akar web publik** dengan ruang penyimpanan yang cukup. Hak akses berkas dan kemungkinan akses melalui alias server web tergantung pada lingkungan hosting.
- **Tanpa tautan simbolik** – Jika ditemukan tautan simbolik di direktori instalasi, proses akan berhenti agar cadangan yang tidak lengkap tidak dilaporkan berhasil.
- Ekspor tampilan (view) basis data belum didukung. Jika cakupan yang dipilih mencakup sebuah tampilan, plugin akan menampilkan pesan kesalahan.
- Field basis data yang sangat besar, tabel besar, batas proxy, memori PHP yang rendah, atau daftar direktori yang sangat besar masih dapat mencegah cadangan meskipun desain chunk-nya ada.
- Kontrol CRC ZIP dihitung saat menulis. Plugin **tidak** melakukan verifikasi otomatis pemulihan.
- Tidak ada cadangan otomatis, penyimpanan cloud, cadangan inkremental, cadangan multisite, atau pemulihan satu-klik pada versi 2.0.1.
- Hak akses administratif (`manage_options`) diperlukan untuk menjalankan, mengunduh, dan menghapus cadangan. WordPress nonces juga digunakan.
- Folder cadangan tetap berada di server setelah plugin dinonaktifkan atau dihapus. **Jangan hapus cadangan kecuali Anda sudah menyimpan salinan terpisah di luar server.**

## Catatan teknis

- Plugin hanya menyimpan berkas sementara dan status tugas di folder cadangan pribadi. Cadangan baru tersedia setelah seluruh arsip berhasil ditulis. Setelah itu, cadangan sebelumnya dihapus.
- Data arsip ditulis dalam bagian-bagian. Jika koneksi jaringan terputus, pekerjaan yang dapat diresumikan dapat dilanjutkan. Jika plugin mendeteksi operasi penulisan yang tidak lengkap, cadangan parsial akan dihapus.
- Penggunaan disk hampir sama dengan ukuran berkas WordPress yang tidak dikompresi **plus** data cadangan SQL dan data arsip sementara. Karena isi berkas tidak dikompresi di dalam arsip ZIP, harus tersedia ruang kosong yang cukup.
- Pemberitahuan sukses dan kesalahan menggunakan `wp_mail()`. Gunakan tombol **Kirim email uji coba** untuk memeriksa apakah WordPress menerima pesan. Hasil sukses tidak menjamin pengiriman ke kotak masuk; konfigurasikan transportasi SMTP yang andal dan periksa filtrasi spam jika email tidak muncul.

## Bantuan pribadi

RESLVD hanya menyediakan bantuan dalam bahasa Inggris dan Jerman.

Cadangan berjalan secara lokal tanpa koneksi ke layanan dukungan. Untuk menghubungi RESLVD melalui HTTPS, buka **Easy Backup → Bantuan**. Mengirimkan formulir dukungan akan mengirimkan URL situs, ID administrator pseudonim, dan detail permintaan ke RESLVD. Plugin tidak menempelkan cadangan atau log. Jangan salin password atau rahasia lain ke dalam tiket.

Termasuk detail sistem adalah opsional. Buka **Tiket saya** untuk membaca balasan dan melanjutkan, atau kirim email ke [hello@reslvd.com](mailto:hello@reslvd.com). Lihat [Dukungan dan privasi](https://reslvd.com/support/).

## Dukung Easy Backup

**[Traktir saya secangkir kopi, atau dua cangkir!](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Terima kasih banyak ♥

## Lisensi

GPL-2.0-or-later · [LICENSE.txt](../LICENSE.txt)

## Plugin Check dan nama direktori plugin

Jika Plugin Check mengharapkan `reslvd-manual-backup` sementara domain teksnya adalah `reslvd-easy-backup`, pastikan Anda memilih plugin baru di **Peralatan → Plugin Check**, bukan salinan lama. Plugin harus terletak di `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`. Nonaktifkan plugin lama dan pasang ZIP terbaru dari **Plugin → Tambah Plugin Baru → Unggah Plugin**. Setelah memastikan instalasi baru berfungsi, hapus folder plugin lama yang tidak aktif; tidak pernah menghapus direktori penyimpanan cadangan pribadi.

Untuk pengiriman di WordPress.org, tim peninjau harus menetapkan permalink yang diminta `reslvd-easy-backup`. ZIP tidak dapat mengubah permalink yang disediakan di WordPress.org. Nama plugin dan domain teks tetap **RESLVD Easy Backup** / `reslvd-easy-backup`.
