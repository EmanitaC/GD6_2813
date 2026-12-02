# GD6_2813
## Jawaban Pertanyaan 
Mengapa jumlah baris tetap 3 dan 5 saat `migrate:fresh --seed` dijalankan berulang kali? 
Karena perintah "migrate:fresh" akan menghapus (drop) seluruh tabel beserta isinya terlebih dahulu sebelum membuat ulang tabel dari awal dari file migration. Setelah tabel bersih dan kosong, perintah '--seed' akan memasukkan kembali data awal dari 'DatabaseSeeder' dari keadaan nol. Oleh karena itu, jumlah barisnya akan selalu tetap (tidak berlipat ganda atau bertambah) setiap kali perintah tersebut dijalankan ulang.

## 1. mengapa filter ini aman dari SQL injection walau nilainya berasal dari pengguna?
Filter ini aman dari SQL injection karena Laravel Query Builder menggunakan PDO Parameter Binding (prepared statements). Nilai input pengguna pada $kota tidak digabungkan langsung sebagai string mentah ke dalam kueri SQL, melainkan dikirim terpisah sebagai parameter terikat sehingga karakter khusus SQL diperlakukan murni sebagai data literal, bukan perintah SQL.

## 2. apa bedanya status 401 dan 403, dan token mana yang menghasilkan masing-masing?
401 Unauthorized berarti klien belum terautentikasi (tidak mengirim token, format header salah, atau token tidak valid/sudah dicabut). Contohnya saat mengakses endpoint admin tanpa header Bearer token atau memakai token yang sudah di-logout. 403 Forbidden berarti klien sudah terautentikasi (token valid dan dikenali server), tetapi tidak memiliki hak akses (ability/permission) yang dipersyaratkan endpoint. Contohnya saat mengakses GET /api/admin/pesanan memakai token dengan ability ['konser:baca'].

## 3. mengapa token yang tidak pernah kedaluwarsa berbahaya bila bocor?
Token yang tidak pernah kedaluwarsa memberi celah akses tanpa batas waktu apabila token tersebut bocor (misalnya tersimpan di log, screenshot, atau perangkat yang dicuri). Penyerang dapat terus menyamar sebagai admin selamanya sampai admin menyadari kebocoran dan mencabut token tersebut secara manual.

## 4. setelah kata sandi diganti, nilai ADMIN_PASSWORD di .env menjadi usang. Apa dampaknya bila php artisan migrate:fresh --seed dijalankan lagi?
Apabila php artisan migrate:fresh --seed dijalankan kembali, seluruh isi database akan dihapus dan di-seed ulang menggunakan nilai ADMIN_PASSWORD yang ada di .env. Akibatnya, kata sandi baru yang diubah lewat halaman web akan terhapus dan kata sandi akun admin kembali menjadi nilai lama dari .env.

## 5. mengapa balasan hapus memakai 204 dan bukan 200? Dan mengapa konser dengan pesanan tidak boleh dihapus begitu saja?
Status 204 No Content digunakan pada operasi hapus karena permintaan berhasil diproses dan resource tersebut sudah tidak ada lagi di server, sehingga server tidak perlu mengirimkan body JSON apa pun. Konser dengan pesanan dilarang dihapus untuk menjaga integritas data riwayat transaksi dan laporan keuangan (referential integrity). Jika konser dihapus paksa, data pesanan pelanggan yang sudah masuk akan kehilangan referensi konsernya atau menyebabkan error relasi database.

## 6. mengapa status dicek di dalam transaksi setelah lockForUpdate?
Pengecekan status dilakukan di dalam transaksi setelah lockForUpdate() untuk mencegah race condition. Jika dua permintaan batal dikirim bersamaan, baris pesanan akan dikunci oleh transaksi pertama hingga selesai mengubah status menjadi batal. Transaksi kedua harus menunggu kunci dilepas, lalu saat membaca status terbaru yang sudah berubah menjadi batal, transaksi kedua akan ditolak dengan 409 sehingga stok tiket tidak dikembalikan dua kali.

## 7. mengapa menghitung di database lebih baik daripada mengambil semua pesanan lalu menjumlahkannya di PHP?
Menghitung langsung di database menggunakan fungsi agregasi (COUNT, SUM, GROUP BY) jauh lebih efisien dari sisi memori dan kecepatan karena database hanya mengembalikan satu baris hasil ringkasan. Jika semua baris pesanan dimuat ke PHP (Pesanan::all()), penggunaan RAM server akan membengkak seiring bertambahnya ribuan data pesanan dan proses transfer data dari database ke PHP menjadi lambat.
