# RESLVD Easy Backup – Mencadangkan dan memulihkan situs

Sebelum memperbarui situs, simpan berkas dan basis data WordPress dalam satu ZIP di komputer atau server Anda.

[Lihat tur 20 detik](https://reslvd.com/reslvd-easy-backup/#tour-title)

## Pengaturan awal

1. Pasang **RESLVD Easy Backup** dari direktori WordPress atau unggah `reslvd-easy-backup.2.1.2.zip` melalui **Plugin → Tambah Plugin Baru → Unggah Plugin**. Aktifkan plugin.
2. Buka **Easy Backup → Pengaturan**. Untuk mencadangkan ke server, biarkan **Pilih folder cadangan secara otomatis** aktif. Untuk menentukan jalur sendiri, nonaktifkan opsi ini. Di **Folder cadangan**, pilih folder privat yang dapat ditulisi di luar WordPress dan direktori web publik.
3. Di bagian **Tabel basis data**, pilihan **Dengan awalan WordPress** biasanya cukup. Jika Anda memilih **Semua tabel**, tabel aplikasi lain di basis data ini juga dicadangkan dan akan ditimpa saat pemulihan.
4. Ingin menerima notifikasi? Periksa alamat email dan aktifkan notifikasi. Gunakan **Kirim email uji coba** untuk memeriksa penerimaan email tanpa menyimpan perubahan.
5. Klik **Simpan pengaturan**.

## Simpan ZIP ke komputer

**Easy Backup → Cadangan → Simpan ZIP ke komputer**. Biarkan tab ini terbuka. Tunggu hingga pencadangan selesai sebelum menyunting situs. Simpan ZIP yang tidak terenkripsi di tempat aman.

Gunakan HTTPS dan peramban terbaru. Tanpa akses berkas langsung, peramban dapat menyimpan hingga 256 MiB di memori. Untuk cadangan yang lebih besar, gunakan peramban dengan akses langsung atau simpan ZIP di server.

## ZIP di server Anda

1. Buka **Easy Backup → Cadangan**. Periksa cakupan cadangan di bagian **Cadangkan situs Anda**.
2. Klik **Buat cadangan**. Biarkan tab terbuka dan jangan sunting situs hingga pencadangan selesai.
3. Klik **Unduh cadangan**. Untuk mengunduhnya nanti, buka **Cadangan terakhir → Unduh ZIP**.
4. Simpan salinan di tempat aman di luar server. ZIP dapat berisi data login dan data pribadi.

**Koneksi terputus?** Buka kembali Easy Backup dan klik **Lanjutkan**. Jika proses penulisan terhenti, Anda mungkin perlu memulai pencadangan baru.

**Batal** membuang cadangan yang belum selesai. **Hapus** menghapus ZIP yang sudah jadi dari server. Salinan yang sudah diunduh tetap ada.

## Isi ZIP

- `site/` berisi semua berkas biasa dan folder di bawah `ABSPATH`, termasuk folder kosong.
- `database.sql.gz` berisi ekspor SQL terkompresi dari tabel yang dipilih.
- `manifest.json` mencantumkan situs, waktu, versi WordPress, cakupan tabel, dan jumlah berkas.
- Jika berkas konfigurasi ditemukan satu tingkat di atas `ABSPATH`, berkas itu disertakan sebagai `external-config/wp-config.php`. Berkas eksternal lainnya tidak disertakan.

## Memulihkan situs secara manual

**Uji dahulu di instalasi terpisah.**

**Cadangkan dulu berkas dan basis data tujuan.** Saat impor, tabel dengan nama yang sama dihapus dengan `DROP TABLE IF EXISTS` lalu dibuat ulang. Data yang lebih baru bisa hilang secara permanen.

1. Ekstrak ZIP. Periksa situs, tanggal, dan cakupan di `manifest.json`.
2. Salin isi `site/` ke folder WordPress. Jika `wp-config.php` sebelumnya berada satu tingkat di atasnya, kembalikan `external-config/wp-config.php` ke sana.
3. Ekstrak **semua** aliran gzip dalam `database.sql.gz`. Jalankan `gzip -dc database.sql.gz > database.sql` di folder kerja kosong.
4. Pastikan **basis data tujuan** sudah benar. Impor berkas SQL dengan klien MySQL atau MariaDB.
5. Periksa data akses basis data dan awalan tabel di `wp-config.php`. Periksa URL situs. Jika berganti domain, gunakan alat pencarian dan penggantian yang mendukung data berseri.
6. Masuk ke WordPress dan periksa halaman, pos, gambar, serta fungsi utama situs.

## Persyaratan dan batasan

- WordPress 6.4 atau lebih baru untuk satu situs, PHP 7.4 64-bit atau lebih baru, dan zlib dengan `gzencode()`. Arsip besar menggunakan ZIP64.
- **ZIP di server Anda** — Folder privat yang dapat ditulisi. Server Unix harus mendukung izin `0700`. Pastikan alias server web tidak membuat folder ini bisa diakses publik.
- Hak administrator (`manage_options`). Nonce WordPress turut melindungi permintaan. **Simpan ZIP ke komputer** (`install_plugins`).
- Free membuat cadangan penuh secara manual. Penjadwalan, pencadangan inkremental, penyimpanan cloud, dan Multisite tidak didukung.
- Tautan simbolis atau tampilan basis data yang dipilih akan menghentikan pencadangan. Tabel, bidang, atau folder besar bisa melampaui batas memori atau waktu.
- Folder cadangan tetap ada setelah plugin dihapus. Simpan salinan di luar server sebelum menghapus folder.

## Catatan teknis

**ZIP di server Anda** · **Ruang penyimpanan.** Sediakan ruang untuk berkas situs tanpa kompresi, ekspor SQL dalam format gzip, berkas sementara, dan cadangan sebelumnya.

**ZIP di server Anda** · **Proses.** Pencadangan berlangsung bertahap tanpa Bash, `mysqldump`, atau cron. Berkas kerja tetap di folder privat. ID tugas yang sedang berjalan tidak disertakan dalam ekspor.

**Konsistensi.** Tabel dibaca berurutan. Pesanan baru bisa mengubah data saat pencadangan. Jika perlu, hentikan penulisan sementara dan buat cadangan server terpisah dengan data yang konsisten. Pemeriksaan CRC pada ZIP tidak memastikan pemulihan berhasil.

**Email.** Penerimaan pesan oleh `wp_mail()` tidak menjamin email sampai. Jika email uji belum masuk, periksa alamat, folder spam, dan pengaturan SMTP.

## Bantuan

Bantuan hanya tersedia dalam bahasa Inggris dan Jerman.

Buka **Easy Backup → Bantuan** atau kirim email ke [hello@reslvd.com](mailto:hello@reslvd.com). Lihat balasan di **Tiket saya**.

Saat Anda mengirim formulir, URL situs, ID akun yang disamarkan, dan detail tiket dikirim ke RESLVD melalui HTTPS. RESLVD memverifikasi permintaan melalui situs Anda. Versi plugin, WordPress, PHP, dan status zlib bersifat opsional. Pencadangan tidak memerlukan koneksi ke layanan dukungan.

Cadangan dan log tidak dilampirkan. Jangan kirim kata sandi, log, atau berkas pribadi. [Bantuan dan privasi](https://reslvd.com/support/)

## Dukung Easy Backup

**[Traktir saya secangkir kopi, atau dua?](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Terima kasih banyak! ♥

## Lisensi

GPL-2.0-or-later · [Teks lisensi](../LICENSE.txt)

## Plugin Check menampilkan nama folder lama

Jika Plugin Check mengharapkan `reslvd-manual-backup`, pilih instalasi saat ini di **Peralatan → Plugin Check**. Jalur yang benar adalah `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`.

Nonaktifkan versi lama dan pasang ZIP plugin terbaru. Periksa instalasi sebelum menghapus folder plugin lama. **Jangan hapus folder cadangan privat Anda.**

Nama plugin adalah **RESLVD Easy Backup** dan domain teksnya `reslvd-easy-backup`. Tim peninjau WordPress.org menentukan slug direktori. Mengganti nama ZIP tidak mengubah slug.
