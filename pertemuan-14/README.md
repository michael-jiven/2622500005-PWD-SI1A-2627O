# PWD – Pertemuan 14 (UPDATE II)
## Identitas Pengembangan
- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 14
- Topik: CRUD – UPDATE II: Validasi dan Penyimpanan Perubahan Data
- Direktori pengembangan: `pertemuan - 14/`
- Baseline: Kode final P13
## Ruang Lingkup P14
Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan
perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_nim`.
Ruang lingkup pengembangan meliputi:
1. Pemrosesan formulir edit menggunakan metode POST.
2. Validasi primary key dan data masukan di sisi peladen.
3. Normalisasi masukan sebelum penyimpanan.
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
5. Penerapan PRG dan flash message berbasis session.
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil.
7. Pengujian UPDATE dan verifikasi hasil melalui READ.
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub.
Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan
P14.
## Catatan Tahapan Pengembangan
**Tahap A – Pendahuluan**
- Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13.
- Fokus pengembangan: Validasi dan penyimpanan perubahan data.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.

## B.1 Pemeriksaan Artefak P13
- Direktori sumber: `pertemuan - 13/`
- Status aplikasi: Dapat 
- Tampilan profil dan navigasi: Berfungsi
- Fitur READ: Data berhasil ditampilkan
- Formulir edit: Data record berhasil ditampilkan
- Fitur CREATE: Berhasil
**Catatan hasil pemeriksaan:**
Tuliskan hasil pemeriksaan aktual aplikasi P13, termasuk kondisi daftar data, formulir edit, dan
formulir tambah.
Berhasil. Aplikasi P13 berhasil dibuka, konfisi daftar data masih sama dengan yang ada di database, formulir edit dan formulir tambah juga berhasil.
**Status pemeriksaan:** Berhasil
**Catatan kendala:** Tidak ada

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan
**Lokasi direktori proyek:**
`C: \ laragon \ www\ pwd\ direktori - proyek \ pertemuan - 14 \ `
**Hasil pemeriksaan struktur direktori:**
- `index.php`: Tersedia
- `fungsi.php`: Tersedia
- `koneksi.php`: Tersedia
- `script.js`: Tersedia
- `style.css`: Tersedia
- `README.md`: Tersedia
- `database p13.sql`: Tersedia
- Direktori `img/` dan berkas `foto - profil.jpg`: Tersedia
**Hasil pemeriksaan layanan:**
- Apache: Berjalan
- MySQL: Berjalan
**Alamat aplikasi P14:**
`http://localhost/pwd/direktori - proyek/pertemuan - 14/`
**Hasil pengujian aplikasi:**
- Halaman utama: Dapat diakses
- Tampilan profil dan navigasi: Sesuai
- Penyajian data kontak: Data berhasil ditampilkan
**Catatan hasil pemeriksaan:** Berhasil. Struktur direktori, layanan, akses aplikasi berhasil dan berjalan sesuai yang ditulis.
**Status pemeriksaan:** Berhasil
**Catatan kendala:** Tidak ada 

## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- Nama basis data: `db_pwd_nim`
- Nama tabel: `tbl_kontak_nim`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: Ya
- Jumlah record saat pemeriksaan: Isi jumlah aktual
- Record yang tersedia untuk pengujian: Isi ID aktual
**Hasil pemeriksaan:**
- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Struktur atribut sesuai: Ya
- Primary key dan `AUTO_INCREMENT` sesuai: Ya
- Record kontak tersedia : Ya
**Catatan hasil pemeriksaan:**
Tuliskan hasil pemeriksaan aktual basis data, struktur tabel, dan record yang tersedia.
Basis data, struktur tabel dan record yang telah diinput sudah sesuai dengan yang ada di databse db_pwd_2622500005 dan tabel tbl_kontak_2622500005
**Status pemeriksaan:** Berhasil
**Catatan kendala:** Tidak ada

## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data
Materi yang telah dipelajari:
1. Alur UPDATE tahap kedua.
2. Pengiriman data formulir edit menggunakan POST.
3. Pemeriksaan metode permintaan dan aksi formulir.
4. Validasi primary key sebelum UPDATE.
5. Normalisasi dan validasi data masukan.
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
7. Pola Post - Redirect - Get (PRG) dan flash message.
8. Pemertahanan nilai masukan menggunakan session.
9. Verifikasi perubahan melalui operasi READ.
**Hasil pemahaman:**
Klik edit pada tampilan data lama di localhost - Perubhaan data menggunakan metode POST - Memeriksa metode permintaan, aksi formulir dan primary key - Menormalisasi serta memvalidasi data masukan - Memastikan record yang akan diubah tersedia di basis data.
**Status pembelajaran:** Selesai
**Perubahan kode:** Belum ada. Pembahasan bagian C berfokus pada pemahaman konsep dan alur pengembangan P14

## D.1 Pemeriksaan Struktur Formulir Edit
- Berkas yang diperiksa: `index.php`
- Elemen formulir: `#contactForm`
- Metode formulir: `POST`
- Tujuan pengiriman: `index.php`
- Pencegahan pengiriman pada mode edit: Ditemukan
- Data lama pada formulir edit: Ditampilkan
- Tombol formulir tambah: Tersedia
**Hasil pemeriksaan aktual:** Struktur formulir pada mode tambah dan edit tetap sesuai. Mode tambah bisa mengirimkan atau memnbatalkan input sedangkan Mode edit tidak bisa mengirimkan atau membatalkan input baru pada P13.

## D.2 Mengaktifkan Pengiriman Formulir Edit
- Berkas: `index.php`
- Lokasi perubahan: Elemen pembuka `#contactForm`
- Metode pengiriman: `POST`
- Atribut `onsubmit="return false;"`: Sudah dihapus
**Hasil pemeriksaan aktual:** Pada mode eidt (index.php?id=1#contact), formulir menampilkan data lama dan belum dapat mengirimkan perubahan karena memakai onsubmit="return false;". Pada mode tambah, tombol Kirim dan Batal masih tersedia
**Status:** Selesai
**Catatan:** Pengiriman formulir telah diaktifkan. Informasi aksi dan primary key akan ditambhakan pada tahap berikutnya. 

## D.3 Menambahkan Aksi Formulir dan Primary Key
- Berkas: `index.php`
- Lokasi penambahan: Setelah elemen pembuka `<form>` dan sebelum `form - feedback`.
- Input tersembunyi `aksi`: Sudah ditambahkan
- Input tersembunyi `id` pada mode edit: Sudah ditambahkan
**Hasil pemeriksaan formulir edit:**
- Nilai `aksi`: update
- Nilai `id`: 2
**Hasil pemeriksaan formulir tambah:**
- Nilai `aksi`: tambah
**Status:** Selesai
**Catatan kendala:** Tidak ada

## D.4 Pemisahan Tombol Formulir Tambah dan Edit
**Hasil pemeriksaan formulir tambah:**
- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan
**Hasil pemeriksaan formulir edit:**
- Tombol Simpan Perubahan: Ditampilkan
- Tautan Batal: Ditampilkan
- Tujuan tautan Batal: Sesuai
**Hasil pemeriksaan record tidak ditemukan:**
- Tombol pengiriman formulir: Tidak ditampilkan
**Catatan hasil pengujian:** Pada fomrulir tambah, tombol Kirim dan Batal ditampilkan. Pada formulir edit dengna ?id=1, tombol Simpan Perubahan dan tautan batal ditampilkan dan tautan Batal mengarah ke index.php#contact tanpa mengirim perubahan. Pada ?id=999, tidak ada tombol pengiriman yang ditampilkan. Tidak ada kendala
**Status:** Selesai
**Catatan kendala:** Tidak ada

## E.1 Pemeriksaan Metode Permintaan
- Berkas: `index.php`
- Pemeriksaan: `$_SERVER["REQUEST_METHOD"] === "POST"`
- Posisi pemeriksaan: Sebelum pemrosesan data formulir.
**Hasil pemeriksaan aktual:** Pemeriksaan $_SERVER["REQUEST_METHOD"] === "POST" masih tersedia di index.php dan berada tepat sebelum pengambilan data formulri ($_POST). Tidak ada perubahan kode pada tahap ini.
**Status:** Selesai 

## E.2 Pemeriksaan Aksi Formulir
- Berkas: `index.php`
- Variabel aksi: `$aksiForm`
- Nilai yang diizinkan: `tambah` dan `update`
- Pemeriksaan menggunakan: `in_array()`
- Penanganan aksi tidak valid: Session, redirect, dan `exit`.
**Hasil pemeriksaan aktual:** Pemeriksaan aksi ditempatkan di dalam blok if($_SESSION["REQUEST_METHOD"] === "POST") dan sebelum pengambilan data formulir. Nilai yang diizinkan (tambah dan update) sesuai dengan nilai input hidden aksi pada fomrulri tambah dan edit. Aksi tidak valid ditangani dengan session, redirect dan exit.
**Status:** Selesai
**Catatan kendala:** Tidak ada

## E.3 Validasi Primary Key
- Berkas: `index.php`
- Variabel masukan: `$idInput`
- Variabel hasil validasi: `$idUpdate`
- Sumber nilai: `$_POST["id"]`
- Fungsi validasi: `FILTER_VALIDATE_INT`
- Batas minimum: `1`
- Penanganan primary key tidak valid: Session, redirect, dan `exit`.
**Hasil pemeriksaan aktual:** Validasi primary key berada setelah pemeriksaan aksi dan sebelum pengambilan data formulir. Nilai id diambil dari $_POST["id"] ke $idInput, divalidasi dengan FILTER_VALIDATE_INT ke $idUpdate, dan hanya dijalankan untuk aksi update. ID tidak valid ditangani dengna session, redirect dan exit.
**Status:** Selesai

## E.4 Pemeriksaan Penanganan Permintaan Tidak Valid
**Hasil pemeriksaan kode:**
- Aksi formulir tidak valid: Ditangani
- Primary key tidak valid: Ditangani
- Pesan kesalahan disimpan melalui session: Ya
- Redirect dilakukan: Ya
- Pemrosesan dihentikan menggunakan `exit`: Ya
- Urutan pemeriksaan: Sesuai
**Catatan hasil pemeriksaan:** Aksi formulri tidak valid dan primary key tidak valid sudah ditangani. Pesan kesalahan disimpan melalui session, redirect ke index.php#contact dilakukan, dan pemrosesan dihentikan dengan exit pada kedua kondisi. Urutan pemeriksaan sesuai (aksi dulu, baru primary key), dan kode pengambilan data formulir baseline masih berada di bawah blok tersebut.
**Status:** Selesai
**Catatan kendala:** Tidak ada 

## F.1 Pengambilan Data Masukan Formulir
- Berkas: `index.php`
- Sumber data: `$_POST`
- Data teks: nama, email, semester, tanggal, jenis pesan, program studi, dan pesan.
- Data checkbox: `minat`
- Pemeriksaan tipe data: `is_string()` dan `is_array()`
- Pembatasan pilihan checkbox: `HTML` dan `CSS`
- Penghapusan pilihan ganda: `array_unique()`
**Hasil pemeriksaan aktual:** Seluruh data formulir (nama, email, semester, tanggal, jenis pesan, program studi, pesan) diambil melalui $_POST dan diperiksa dengna is_string() serta trim(). Kode berada di dalam blok POST setelah pemeriksaan aksi dan primary key.
**Status:** Selesai
**Catatan kendala:** Tidak ada

## F.2 Normalisasi Data Masukan
- Normalisasi teks: `trim()`
- Pembatasan checkbox: `in_array()` dengan nilai `HTML` dan `CSS`
- Penghapusan duplikasi: `array_unique()`
- Penyusunan ulang indeks: `array_values()`
**Hasil pemeriksaan aktual:** Normalisasi teks memakai trim() pada seluruh data teks. Pilihan checkbox dibatasi pada HTML dan CSS dengan in_array(). Baris normalisasi berada setelah proses foreach dan di dalam blok POST
**Status:** Selesai
**Catatan kendala:** Tidak ada

## F.3 Validasi Data Masukan
Validasi sisi peladen telah disesuaikan untuk memeriksa nama, email, semester, tanggal, jenis
pesan, minat, program studi, dan pesan.
**Hasil pemeriksaan aktual:**
- Nama: Sesuai
- Email: Sesuai
- Semester: Sesuai
- Tanggal: Sesuai
- Jenis pesan: Sesuai
- Minat: Sesuai
- Program studi: Sesuai
- Pesan: Sesuai
**Status:** Selesai
**Catatan kendala:** Tidak ada

## F.4 Penyusunan Nilai Masukan
- Nama larik: `$oldInput`
- Jumlah elemen: 8
- Data yang disimpan: nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan.
**Hasil pemeriksaan aktual:** Larik $oldInput memuat delapan elemen : nama, email, semester, tanggal, jenis_pesan, minat, prodi dan pesan. Semester memakai $semesterForm dan minat memakai $minatValid. Nama kunci sesuai dengan nama elemen formulir, dan tidak ada larik baru dengan nama berbeda.
**Status:** Selesai
**Catatan kendala:** Tidak ada

## F.5 Penanganan Kesalahan Validasi
- Pemeriksaan kesalahan: `count($errors) > 0`
- Session pesan kesalahan: `$_SESSION["form_errors"]`
- Session nilai masukan: `$_SESSION["old_input"]`
- Penghapusan pesan keberhasilan sebelumnya: `unset($_SESSION["status_validasi"])`
- Proses penyimpanan hanya dilanjutkan jika tidak terdapat kesalahan.
**Hasil pemeriksaan aktual:** Percabangan count($errors) > 0 menyimpan pesan kesalahan ke $_SESSION["form_errors"] dan nilai masukan ke $_SESSION["old_input"]. Proses INSERT berada di cabang else, sehingga hanya berjalan ketika tidak ada kesalahan validasi. Kode CREATE baseline tidak dihapus.
**Status:** Selesai
**Catatan kendala:** Tidak ada

## G.1 Pemeriksaan Keberadaan Record
- Berkas: `index.php`
- Variabel kueri: `$sqlCek`
- Tabel: `tbl_kontak_nim`
- Kondisi pencarian: `WHERE id = ?`
- Variabel statement: `$stmtCek`
- Variabel hasil pemeriksaan: `$recordAda`
- Parameter: `$idUpdate`
- Tipe parameter: `i`
**Hasil pemeriksaan aktual:** Pemeriksaan keberadaan record memakai kueri SELECT id FROM tbl_kontak_2622500005 WHERE id = ? yang disiapkan dengna mysqli_prepare(). Parammeter $idUpdate diikat dengan tipe i, hasil dibaca dengna mysqli_stmt_result() dan dicek dengna mysqli_num_rows() sehingga $recordAda bernilai true hanya jika ada satu record. Hasil dibebaskan dan statement ditutup.
**Status:** Selesai
**Catatan kendala:** Tidak ada

## G.2 Penyusunan Kueri UPDATE
- Nama tabel: `tbl_kontak_nim`
- Variabel kueri: `$sqlUpdate`
- Jumlah atribut yang diperbarui: 8
- Kondisi record: `WHERE id = ?`
- Penggabungan pilihan minat: `implode(", ", $minatValid)
**Hasil pemeriksaan aktual:** Kueri UPDATE $sqlUpdate memperbarui delapan atribut (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan) pada tabel tbl_kontak_2622500005 dengna okndisi WHERE id = ?. Pilihan minat digabung dengna implode sebelum dipakai. Kolom pada kueri sesuai dengan struktur tabel.
**Status:** Selesai

## G.3 Persiapan Kueri UPDATE
- Fungsi: `mysqli_prepare()`
- Koneksi: `$koneksi`
- Kueri: `$sqlUpdate`
- Variabel statement: `$stmtUpdate`
**Hasil pemeriksaan aktual:** Fungsi mysqli_prepare() dipanggil dengan koneksi $koneksi dan kueri $sqlUpdate, hasilnya pada $stmtUpdate. Kode diletakkan tepat setelah deklarasi $sqlUpdate di cabang update.
**Status:** Selesai

## G.4 Pengikatan Parameter UPDATE
- Fungsi: `mysqli_stmt_bind_param()`
- Statement: `$stmtUpdate`
- String tipe: `ssisssssi`
- Jumlah parameter: 9
- Primary key: `$idUpdate`
**Hasil pemeriksaan aktual:** Pengikatan parameter memakai mysqli_stmt_bind_param() pada $stmtUpdate dengan string tipe ssissssi. Ada sembilan placeholder pada $sqlUpdate dan sembilan variabel ayng diikat, dengan urutan $nama, $email, $semesterValid, $tanggal, $jenisPesan, $minat, $prodi, $pesan, $idUpdate. Urutan dan tipe sesuai dengan kueri.
**Status:** Selesai

## G.5 Eksekusi Kueri UPDATE
- Fungsi eksekusi: `mysqli_stmt_execute()`
- Statement: `$stmtUpdate`
- Pesan keberhasilan: `$_SESSION["status_validasi"]`
- Pesan kegagalan: `$_SESSION["form_errors"]`
- Pemertahanan nilai masukan: `$_SESSION["old_input"]`
- Penutupan statement: `mysqli_stmt_close()`
**Hasil pemeriksaan aktual:** Eksekusi UPDATE memakai mysqli_stmt_execute($stmtUpdate) yang dipanggil setelah mysqli_stmt_bind_param() di dalam if ($stmtUpdate). Hasil berhasil menyimpan di $_SESSION["status_validasi"] dan menghapus form_errors serta old_input. Hasil gagal menyimpan pesan di $_SESSION["form_errrors"] dan mempertahankan nilai masukan di $_SESSION["old_input"]. Statement ditutup dengan mysqli_stmt_close().
**Status:** Selesai


## G.6 Penanganan Hasil dan Kegagalan UPDATE
**Hasil pemeriksaan kode:**
- Record tidak ditemukan atau tidak dapat diperiksa: Ditangani
- Kueri UPDATE gagal disiapkan: Ditangani
- Eksekusi UPDATE gagal: Ditangani
- Eksekusi UPDATE berhasil: Ditangani
- Nilai masukan dipertahankan ketika gagal: Ya
- Statement ditutup: Ya
- Kode CREATE P13 tetap dipertahankan: Ya
**Catatan hasil pemeriksaan:** Cabang UPDATE sudah menangani record yang tidak ditermukan, kueri yang gagal disiapkan, eksekusi yang gagal, dan eksekusi yang berhasil. Nilai masukan dipertahnkan lewat $_SESSION["old_input"] ketika gagal, statement ditutup dengan mysqli_stmt_close(), dan kode CREATE tetap ada di cabang else.
**Status:** Selesai
**Catatan kendala:** Tidak ada

## H.1 Memahami Pola PRG
- Metode pengiriman formulir: POST
- Metode setelah redirect: GET
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`
- Penyimpanan pesan sementara: Session
**Hasil pemeriksaan aktual:** Formulir tambah dan edit memakai method="POST". Blok pemrosesan POST berada sebelum HTML ditampilkan dan diakhiri header("Location: index.php#contact").
**Status:** Selesai

## H.2 Penentuan Tujuan Redirect
- Variabel pemeriksaan: `$updateGagal`
- Kondisi: Aksi `update` dan terdapat pesan kesalahan.
- Tujuan ketika UPDATE gagal: `index.php?id={id}#contact`
- Tujuan ketika UPDATE berhasil: `index.php#contact`
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`
**Hasil pemeriksaan aktual:** Variabel $updateGagal bernilai true bila aksi update adn terdapat pesan di $_SESSION["form_errors"]. Jika gagal, tujuan redirect index.php?id={id}#contact. Jika berhasil atauu proses CREATE, tujuan index.php#contact. header() dan exit berada di akhir blok POST dan hanya ada satu redirect.
**Status:** Selesai
**Catatan kendala:** Tidak ada

## H.3 Pemertahanan Konteks Edit
**Hasil pemeriksaan kode:**
- Kondisi kegagalan UPDATE: Sesuai
- Primary key disertakan pada tujuan redirect ketika gagal: Ya
- Tujuan redirect ketika gagal: `index.php?id={id}#contact`
- Tujuan redirect ketika berhasil: `index.php#contact`
**Catatan hasil pemeriksaan:** Kondisi $updateGagal memakai aksi update dan pesan di $_SESSION["form_errors"] sehingga mencakup kegagaln validsai record tidak ditemukan, statement gagal disiapkan dan eksekusi UPDATE gagal. Ketika gagal, tujuan redirect index.php?id={id}#contact memuat id yang sama. Ketika berhasil, tujuan redirect index.php#contact tanpa id
**Status:** Selesai

## H.3 Pemertahanan Konteks Edit
**Hasil pemeriksaan kode:**
- Kondisi kegagalan UPDATE: Sesuai
- Primary key disertakan pada tujuan redirect ketika gagal: Ya
- Tujuan redirect ketika gagal: `index.php?id={id}#contact`
- Tujuan redirect ketika berhasil: `index.php#contact`
**Catatan hasil pemeriksaan:** Pesan kesalahan tersedia melalui $errors dengna kelas form-feedback_errro, dan pesan keberhasilan terseida melalui $statusValidasi dengan kelas form_-feedback-success. Keduanya ditampilkan dengan bersihkan() dan berada sebelum formulir Kontak. Pesan kesalahan diprioritaskan di atas pesan keberhasilan.
**Status:** Selesai

## H.5 Pengelolaan Flash Message dan Session
**Hasil pemeriksaan aktual:**
- Pengambilan `form_errors`: Sesuai
- Pengambilan `status_validasi`: Sesuai
- Pengambilan `old_input`: Sesuai
- Pemeriksaan `hasOldInput`: Sesuai
- Pengambilan `blokir_form`: Sesuai
- Penghapusan session setelah diambil: Sesuai
**Status:** Selesai
**Catatan kendala:** Tidak ada

## I.1 Penyimpanan Nilai Masukan ke Session
**Hasil pemeriksaan kode:**
- Validasi gagal: Tersedia
- Record tidak ditemukan: Tersedia
- Kueri UPDATE gagal disiapkan: Tersedia
- Eksekusi UPDATE gagal: Tersedia
**Catatan hasil pemeriksaan:** Penyimpanan $oldInput ke $_SESSION["old_input"] tersedia pada validasi gagal, record tidak ditemukan, kueri UPDATE gagal disiapkan, dan eksekusi UPDATE gagal.
**Status pemeriksaan:** Sesuai
**Catatan kendala:** Tidak ada

## I.2 Pengambilan Nilai Masukan dari Session
**Hasil pemeriksaan kode:**
- Pengambilan `$oldInput`: Sesuai
- Deklarasi `$hasOldInput`: Sesuai
- Penghapusan `$_SESSION["old_input"]`: Sesuai
- Urutan penempatan kode: Sesuai
**Catatan hasil pemeriksaan:** $oldInput diambil dari $_SESSION["old_input"] dengan nilai awal larik kosong. $hasOldInput dideklarasikan tepat setelahnya memakai isset($_SESSION["old_input"]). Penghapusan unset($_SESSION["old_input"]) berada setelah keduanya, dan seluruh urutan ini berada sebelum penentuan sumber nilai formulir
[Tuliskan hasil pemeriksaan aktual.]
**Status pemeriksaan:** Sesuai
**Catatan kendala:** Tidak ada

## I.3 Penentuan Sumber Nilai Formulir
**Hasil pemeriksaan kode:**
- `$nilaiForm` menggunakan `$dataEdit` ketika record ditemukan dan tidak terdapat old input:
Sesuai
- `$nilaiForm` menggunakan `$oldInput` ketika old input tersedia: Sesuai
- `$minatForm` menggunakan sumber nilai yang sesuai: Sesuai
**Catatan hasil pemeriksaan:** $nilaiForm memakai $dataEdit ketika record ditemukan dan tidak ada masukan sebelumnya, dan memakai $oldInput ketika masukan sebelumnya tersedia. $minatForm memakai kondisi yang samam dengan $recordDitemukan && !$hasOldInput. Keduanya berada setelah pengambilan nilai session.
**Status pemeriksaan:** Sesuai
**Catatan kendala:** Tidak ada

## I.4 Pengujian Pemertahanan Nilai Formulir
**Data record yang diuji:**
- ID record: 1
- Nama: michael
**Hasil pengujian:**
| Elemen formulir | Hasil tampilan |
| -------------------- | --------------------- |
| Nama | Sesuai |
| Email | Sesuai |
| Semester | Sesuai |
| Tanggal | Sesuai |
| Radio jenis pesan | Sesuai |
| Checkbox minat | Sesuai |
| Select program studi | Sesuai |
| Pesan | Sesuai |
**Catatan hasil pengujian:** Pada record ID 1, seluruh elemn formulir edit menampilkna data awal seusai record. Setelah Semester diubah menjadi 0 lalu disimpan, browser kembali ke index.php?id=1#contact, pesan kesalahan semester tampil dan seluruh nilai yang dikirim sebelumnya (nama, email, semester, tanggal, radio, checkbox, select, pesan) tampil kembali. Setelah halaman di refresh, nilai kebali ke data dari database
**Status pengujian:** Berhasil
**Catatan kendala:** Tidak

## I.5 Pengujian Primary Key dan Record Tidak Ditemukan
**Hasil pengujian primary key tidak valid:**
- ID yang diuji: abc, 9999, 0
- Pesan kesalahan: Ditampilkan
- Formulir: Diblokir
**Hasil pengujian record tidak ditemukan:**
- ID yang diuji: 9999
- Pesan kesalahan: Ditampilkan
- Formulir edit: Ditampilkan
- Tombol Simpan Perubahan: Ditampilkan
**Catatan hasil pengujian:** Pada ?id=abc, pesna "ID data tida valid" ditampilkan. Formulir tidak memiliki tombol Simpan Perubhana maupun input tersembunyi sehingga tidak dapat dikirim. Pada ?id=9999, pesan "Data dengan ID tersebut tidak ditemukan" ditampilkan, formulir edit tidak beridi data dan tombol Simpan Perubahan tidak tersedia.
**Status pengujian:** Berhasil
**Catatan kendala:** Tidak ada

## J.1 Memastikan Pemisahan Aksi Formulir
**Hasil pemeriksaan formulir tambah:**
- Nilai `aksi`: tambah
- Primary key: Tidak dikirimkan
**Hasil pemeriksaan formulir edit:**
- Nilai `aksi`: update
- Primary key: 9999
**Hasil pemeriksaan record tidak ditemukan:**
- Aksi UPDATE: Tidak dikirimkan
- Primary key UPDATE: Tidak dikirimkan
**Catatan hasil pemeriksaan:** Pada mode tambah, forulri hanya mengirim input tersembunyi aksi bernilai tambah tanpa primary key. Pada mode edit dengan ?id=1 formulir mengirim aksi bernilai update dan id bernilai 1. Pada ?id=9999, tidak ada input tersembunyi aksi maupun id, sehingga aksi UPDATE dan primary key tidak dikirimkan
**Status:** Selesai 

## J.2 Memastikan Formulir Edit Berdasarkan Record
**Hasil pemeriksaan record ditemukan:**
- Data awal formulir: Ditampilkan
- Tombol Simpan Perubahan: Ditampilkan
- Tautan Batal: Ditampilkan
**Hasil pemeriksaan record tidak ditemukan:**
- Pesan data tidak ditemukan: Ditampilkan
- Tombol pengiriman formulir: Tidak ditampilkan
**Hasil pemeriksaan mode tambah:**
- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan
**Catatan hasil pengujian:** Pada record yang tersedia ?id=1, data awal ditampilkan, tombol Simpan Perubahan dan tautan Batas atmbpil, dan tautan Batal mengarah ke index.php#contact. Pada ?id=9999, pesan data tidak ditemukan tampil dan tombol pengiriman tidak tersedia. Pada mode tambah, tombol Kirim dan tombol reset tetap tampil
**Status:** Selesai

## J.3 Menerapkan dan Menguji Kondisi Penampilan Formulir
- Kondisi penampilan: `if (!$blokirForm)`
- Pengujian kondisi normal: Formulir ditampilkan
- Pengujian sementara `$blokirForm = true`: Formulir disembunyikan
- Setelah perintah sementara dihapus: Formulir ditampilkan
- Perintah pengujian sementara: Sudah dihapus
**Catatan hasil pengujian:** Kondisi if (!blokirForm) dipasang sebelum <form> dan endif setelah </form>. Pada kondisi normal, formulir tampil. Dengan $blokirForm = true sementara, formulir tidak tampil. Setelah baris sementara dihapus, formulir tampil kembali
**Status:** Selesai

## J.4 Memverifikasi Hasil UPDATE melalui READ
**Data record yang diuji:**
- ID record: 1
- Nama sebelum UPDATE: jiven
- Nama setelah UPDATE: Karunia
**Hasil pengujian:**
- Proses UPDATE: Berhasil
- Pesan keberhasilan: Ditampilkan
- Data terbaru pada READ: Ditampilkan
- Kesesuaian data hasil READ: Sesuai
**Catatan hasil pengujian:** Pada record ID 1, nama diubah dari "jiven" menjadi "Karunia", email diubah dari "jiven@gmail.com" menjadi "karunia@gmail.com", checkbox yagn awalnya "CSS" menjadi "HTML,CSS"
**Status:** Berhasil
**Catatan kendala:** Tidak ada
