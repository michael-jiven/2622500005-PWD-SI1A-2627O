# pertemuan-13 CRUD - UPDATE I: Pemilihan Data dan Formulir Edit 


=== Fitur dan Pengembangan ===
[Pemeriksaan_Artefak_Baseline] : melakukan pemeriksaan untuk memasitkan aplikasi P12 dapat dijalankan dan fitur READ serta CREATE tetap berfungsi.

[Pemeriksaan_Struktur_Direktori] : melakukan penyalinan dan pemeriksaan struktur direktori P12 ke P13

[Pemeriksaan_Basis_Data_&_Tabel_Kontak] : melakukan pemeriksaan untuk memastikan basis data db_pwd_2622500005 dan tbl_kontak_2622500005 tersedia pada MySQL.

[Pengujian_Primary_Key_Tautan_Edit] : pengujian pengiriman primary key melalui tautan edit

[Penerima_Validasi_Primary_Key_GET] : menerima dan memvalidasi primary key melalui get dengan tautan edit

[Pengambilan_Satu_Record_MySQLi_Prepared_Statement] : pengambilan satu record dari menggunakan mysqli prepared statement dari table tbl_kontak_262250005.

[Penentuan_Sumber_Nilai_Formulir_Mode] : penentuan satu mode sumber nilai formulir yang membedakan mode edit (data dari $dataEdit) dan mode tambah (data dari $oldInput) pada formulri kontak tbl_kontak_2622500005

[Pengubahan_Data_Minat_Larik_Prefill_Checkbox] : pengubahan teks minat yang dipisahkan koma pada table tbl_kontak_2622500005 menjadi larik agar setiap checkbox dapat diperiksa. 

[Menampilkan_Nilai_Awal_Input_Teks_Textarea] : Menampilkan nilai awal input teks dan textarea pada formulir

[Menampilkan_Pilihan_Radio_Checkbox_Select] : Menampilkan pilihan radio, checkbox, select berdasarkan nilai yang sesuai dengan mode formulir. 

[Menonaktifkan_Pengiriman_Formulir_Edit] : Menonaktifkan pengiriman formulir edit

=== LANGKAH PENGUJIAN DAN HASIL ATKUAL ===
[Pemeriksaan_Artefak_Baseline]
[LANGKAH PENGUJIAN : 
Buka VS - Folder Laragon/www/2622500005-PWD-SI1A-2627O - Buka Laragon - Start Laragon - http://localhost/2622500005-PWD-SI1A-2627O/pertemuan-12/index.php - Input pada formulir] 
[HASIL AKTUAL : 
- Direktori sumber : `pertemuan-12/`
- Status aplikasi : Dapat dijalankan 
- Tampilan profi dan navigasi : Berfungsi
- Formulir Kontak : Dapat ditampilkan 
- Fitur READ : Data kontak berahsil ditampilkan 
- Fitur CREATE : Data kontak baru berhasil disimpan]

- Catatan hasil pemeriksaan : 
Aplikasi P12 dapat dijalankan melalui localhost. Data kontak dari tabel `tbl_kontak_2622500005` berhasil ditampilkan. Formulir tambah juga dapat digunakan untuk menyimpan data kontak baru. 
**Status pemeriksaan:** Berhasil. 
**Catatan kendala:** Tidak Ada 

[Pemeriksaan_Struktur_Direktori]
[LANGKAH PENGUJIAN : 
Copy direktori P12 - Paste direktori P12 di folder P13]
[HASIL AKTUAL : 

- `index.php`: [Sesuai]
- `fungsi.php`: [Tersedia]
- `koneksi.php`: [Tersedia]
- `script.js`: [Tersedia]
- `style.css`: [Tersedia]
- `README.md`: [Tersedia]
- `db_pwd_nim.sql`: [Tersedia]
- Direktori `img/` dan berkas `foto - profil.jpg`: [Tersedia]
**Hasil pemeriksaan layanan:**
- Apache: [Berjalan]
- MySQL: [Berjalan]
**Alamat aplikasi P13:**
`http://localhost/2622500005-PWD-SI1A-26270/pertemuan-13/index.php`
**Hasil pengujian aplikasi:**
- Halaman utama: [Dapat diakses]
- Tampilan profil dan navigasi: [Sesuai]
- Formulir Kontak: [Dapat ditampilkan]
- Penyajian data kontak: [Data berhasil ditampilkan]
**Catatan hasil pemeriksaan:**
Penyalinan Berhasil. Tidak ada kendala yang ditemukan. Aplikasi P13 dapat diakses melalui loaclhost dan data kontak dapat ditampilkan. 
**Status pemeriksaan:** Berhasil
**Catatan kendala:** Tidak Ada]

[Pemeriksaan_Basis_Data_&_Tabel_Kontak]
[LANGKAH PENGUJIAN : 
Input pada formulir - Login pada phpmyadmin - Cek database db_pwd_2622500005]
[HASIL AKTUAL : 
- Nama basis data: db_pwd_2622500005
- Nama tabel: tbl_kontak_2625200005
- Atribut primary key: id
- Tipe data id: INT
- AUTO_INCREMENT: Ya
- Jumlah record saat pemeriksaan: 1
- Record yang tersedia untuk pengujian: 2
Hasil pemeriksaan:
- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya 
- Primary key dan AUTO_INCREMENT sesuai: Ya 
- Record kontak tersedia: Ya 
Catatan: Tidak ada]

[Pengujian_Primary_Key_Tautan_Edit]
[LANGKAH PENGUJIAN : 
tambahkan tautan Edit pada foreach $data - 
tautan Edit : <p><a href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a></p>

<?php foreach ($dataKontak as $data): ?>
    <section>
    <!-- Data ditampilkan di sini. -->
        <p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>
        <p><a href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a></p>
        <p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p>
[HASIL AKTUAL : 
**Hasil pemeriksaan tautan Edit:**
| ID Record | Tautan Edit | Parameter ID pada URL | Hasil |
| 1 | Dipilih | `id=1` | Sesuai | http://localhost/2622500005-PWD-SI1A-2627O/pertemuan-13/index.php?id=1#contact
| 9 | Dipilih | `id=9` | [Sesuai ] |
| 10 | Dipilih | `id=10` | [Sesuai ] |
**Contoh URL yang dihasilkan:**
- Record ID 9: `index.php?id=9#contact`
- Record ID 10: `index.php?id=10#contact`
**Catatan hasil pengujian:** Berhasil. Tautan Edit pada database yang muncul pada Data Kontak Dari Basis Data bisa diedit.
**Status pengujian:** Berhasil
**Catatan kendala:** Tidak Ada]

[Penerima_Validasi_Primary_Key_GET] 
[LANGKAH PENGUJIAN : 

---KODE---
- Menerima Parameter menggunakan $_GET
**setelah //P11 dan sebelum // P12: Mengambil dan memvalidasi data formulir**
$pesanEdit = "";
$dataEdit = null;
if (isset($_GET["id"])) {
// Memastikan parameter ID berupa teks.
$idInput =  

- Memvalidasi ID Menggunakan FILTER_VALIDATE_INT
**sebelum tanda kurung kurawal pada parameter menggunakan $_GET**

$idValid = filter_var(
$idInput,
FILTER_VALIDATE_INT,
["options" => ["min_range" => 1]]
);

- Menangani ID Tidak Valid 
**setelah Memvalidasi ID Menggunakan FILTER_VALIDATE_INT dan masih didalam tanda kurung kurawal

if ($idValid === false) {
$pesanEdit = "ID data tidak valid.";
} else {
// Proses 
}

- Penampilan Pesan ID data tidak valid
**setelah </form> dan sebelum id=hasil_kontak**
<?php if (isset($_GET["id"])): ?>
<p><?= bersihkan($pesanEdit); ?></p>
<?php endif; ?> ]
[HASIL AKTUAL : 
**Hasil pengujian:**
| Parameter ID | Kondisi yang Diuji | Hasil Aktual |
| `1.0` | Bilangan desimal | Ditolak |
| `9` | Bilangan bulat positif | [Lolos validasi] |
| `abc` | Bukan bilangan bulat | [Ditolak] |
| `0` | Di bawah batas minimal 1 | [Ditolak] |
**Contoh URL yang diuji:**
- ID valid: `index.php?id=9#contact`
- ID tidak valid: `index.php?id=abc#contact`
- ID tidak valid: `index.php?id=0#contact`
**Catatan hasil pengujian:**
Gagal. ID tidak valid menghasilkan epsan kesalahan validsai. Nilai `abc` serta `0` menghasilkan pesan `ID data tidak valid
**Status pengujian:** Berhasil
**Catatan kendala:** Berhasil

[Pengambilan_Satu_Record_MySQLi_Prepared_Statement]
[LANGKAH PENGUJIAN : 

---KODE--- 
- F1 Menentukan Kueri SELECT Berdasarkan Primary Key
**Temukan blok else yang masih kosong setelah Memvalidasi ID Menggunakan FILTER_VALIDATE_INT**
$sqlEdit = "SELECT * FROM tbl_kontak_nim WHERE id = ?";

- F2 Menyiapkan Statement Menggunakna mysqli_prepare()
**Setelah deklarasi $sqlEdit**
$stmtEdit = mysqli_prepare($koneksi, $sqlEdit);
**Setelah pemanggilan mysqli_prepare**
if (!$stmtEdit) {
$pesanEdit = "Kueri pengambilan data gagal disiapkan.";
} else {

- F3 Mengikat Parameter ID Menggunakan mysqli_stmt_bind_param() 
**Di dalam blok else yang masih kosong pada if (!$stmtEdit)**
mysqli_stmt_bind_param($stmtEdit, "i", $idValid);

- F4 Menjalankan Kueri dan Mengambil Hasil Record 
**Setelah pemanggilan mysqli_stmt_bind_param()**
if (!mysqli_stmt_execute($stmtEdit)) {
$pesanEdit = "Kueri pengambilan data gagal dijalankan.";
} else {
$hasilEdit = mysqli_stmt_get_result($stmtEdit);
}

- F5 Menangani Kondisi Data Tidak Ditemukan dan Kegagalan SELECT
**Setelah pemeriksaan mysqli_stmt_execute()**
if ($hasilEdit === false) {
$pesanEdit = "Hasil pengambilan data gagal dibaca.";
} else {
// kosong
}
**Pada else kosong**
$dataEdit = mysqli_fetch_assoc($hasilEdit);
if ($dataEdit === null) {
    $pesanEdit = "Data dengan ID tersebut tidak ditemukan.";
} else {
    $pesanEdit = "Data berhasil ditemukan.";
}
mysqli_free_result($hasilEdit);

- F6 Menyimpan Data Record ke dalam Variabel $dataEdit
**Pada akhir $stmtEdit**
mysqli_stmt_close($stmtEdit);

---UJI---
1. http://localhost/www/2622500005-PWD-SI1A-2627O/pertemuan-13/index.php
2. Klik edit pada salah satu record tersedia
3. Pastikan "Data berhasil ditemukan."
4. Ubah nilai parameter id pada URL dengan bilangan positif yang belum ada pada tabel_kontak_2622500005
5. Pastikan "Data dengna ID tersebut tidak ditemukan."

[HASIL AKTUAL : 
### 1. Kueri SELECT
Kueri yang digunakan untuk mengambil satu record berdasarkan primary key:
```sql
SELECT * FROM tbl_kontak_2622500005 WHERE id = ?
```
### 2. Penggunaan MySQLi Prepared Statement
- `mysqli_prepare()`: menyiapkan statement SELECT.
- `mysqli_stmt_bind_param()`: mengikat parameter ID menggunakan tipe `i` (integer).
- `mysqli_stmt_execute()`: menjalankan statement.
- `mysqli_stmt_get_result()`: mengambil hasil kueri.
- `mysqli_fetch_assoc()`: mengambil satu record dalam bentuk larik asosiatif.
- `mysqli_free_result()`: melepaskan hasil kueri.
- `mysqli_stmt_close()`: menutup statement.
### 3. Penanganan Kondisi
| Kondisi | Pesan aplikasi |
| -------------------------] | ---------------------------------------- |
| Persiapan statement gagal | Kueri pengambilan data gagal disiapkan. |
| Eksekusi kueri gagal | Kueri pengambilan data gagal dijalankan. |
| Hasil kueri gagal dibaca | Hasil pengambilan data gagal dibaca. |
| Record tidak ditemukan | Data dengan ID tersebut tidak ditemukan. |
| Record ditemukan | Data berhasil ditemukan. |
### 4. Hasil Pengujian
| ID yang Diuji | Kondisi Record | Pesan Aktual | Hasil |
| 5 | Record tidak tersedia | Data dengan ID tersebut tidak ditemukan. | Sesuai |
| 9 | Record tersedia | Data dengna ID tersebut tidak ditemukan. | Sesuai |
| 122 | Record tidak tersedia | Data dengan ID tersebut tidak ditemukan | Sesuai |
### 5. Catatan Hasil Pengujian
Berhasil. Aplikasi berhasil mengambil record berdasarkan ID dan menampilkan pesan yang sesuai ketika record tidak ditemukan.
**Status pengujian:** Berhasil
**Catatan kendala:** Tidak ada

[Penentuan_Sumber_Nilai_Formulir_Mode]
[LANGKAH PENGUJIAN : 

---KODE---
**setelah kode pengambilan pesan sementara dari session dan penghapusan data sementara unset($_SESSION["old_input"]);

$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);

$nilaiForm = $recordDitemukan ? $dataEdit : $oldInput;]
[HASIL AKTUAL : 
**Variabel yang digunakan:**
| Variabel | Fungsi |
| ------------------ | ---------------------------------------------------------- |
| `$modeEdit` | Menentukan apakah URL memuat parameter `id` |
| `$recordDitemukan` | Menentukan apakah record berhasil diperoleh melalui SELECT |
| `$nilaiForm` | Menentukan sumber nilai awal formulir |
| `$oldInput` | Mempertahankan masukan sebelumnya pada formulir tambah |
**Hasil pemeriksaan kode:**
- Kode pengambilan `$oldInput` dari session: [Tetap tersedia]
- Deklarasi `$modeEdit`: [Sesuai]
- Deklarasi `$recordDitemukan`: [Sesuai] 
**Catatan hasil pemeriksaan:** 
Sumber nilai formulir telah diberdakan antara data record hasil SELECT dan old input.
**Status pemeriksaan:** Sesuai
**Catatan kendala:** Tidak Ada

[Pengubahan_Data_Minat_Larik_Prefill_Checkbox]
[LANGKAH PENGUJIAN : 

---kode---
**setelah deklarasi $nilaiForm** 
$minatForm = $recordDitemukan
? array_map("trim", explode(",", $dataEdit["minat"]))
: ($oldInput["minat"] ?? []);]
[HASIL AKTUAL :
**Kode pengolahan:**
```php
$minatForm = $recordDitemukan
? array_map("trim", explode(",", $dataEdit["minat"]))
: ($oldInput["minat"] ?? []);
```
**Hasil pemeriksaan kode:**
- Sumber data mode edit: `$dataEdit["minat"]`
- Pemisah data: koma (`,`)
- Fungsi pemisah teks: `explode()`
- Fungsi penghapus spasi: `array_map("trim", ...)`
- Sumber data mode tambah: `$oldInput["minat"]`
**Contoh perubahan data:**
Data teks: `HTML, CSS`
Hasil larik: `["HTML", "CSS"]`
**Catatan hasil pemeriksaan:**
Kode pengolahan data minat menjadi larik untuk prefill checkbox sudah ditulis. 
**Status pemeriksaan:** Sesuai
**Catatan kendala:** Tidak ada

[Menampilkan_Nilai_Awal_Input_Teks_Textarea]
[LANGKAH PENGUJIAN : 

---kode---
**awal**
Nama : value="<?= htmlspecialchars($oldInput["nama"] ?? "", ENT_QUOTES, "UTF-8") ?>"
Email : value="<?= htmlspecialchars($oldInput["email"] ?? "", ENT_QUOTES, "UTF-8") ?>"
Semester : value="<?= htmlspecialchars($oldInput["semester"] ?? "", ENT_QUOTES, "UTF-8") ?>" 
Tanggal : value="<?= htmlspecialchars($oldInput["tanggal"] ?? "", ENT_QUOTES, "UTF-8") ?>" 
Textarea Pesan : value="<?= htmlspecialchars($oldInput["pesan"] ?? "", ENT_QUOTES, "UTF-8") ?>"]

**setelah**
Nama : value="<?= bersihkan($nilaiForm["nama"] ?? "") ?>" />
Email : value="<?= bersihkan($nilaiForm["email"] ?? "") ?>" />
Semester : value="<?= bersihkan($nilaiForm["semester"] ?? "") ?>" />
Tanggal : value="<?= bersihkan($nilaiForm["tanggal"] ?? "") ?>" />
Textarea Pesan : value="<?= bersihkan($nilaiForm["pesan"] ?? "") ?>" />

[HASIL AKTUAL : 
**Elemen formulir yang diperbarui:**
| Elemen | Sumber nilai | Pengamanan keluaran |
| -------- | ------------------------ | ------------------- |
| Nama | `$nilaiForm["nama"]` | `bersihkan()` |
| Email | `$nilaiForm["email"]` | `bersihkan()` |
| Semester | `$nilaiForm["semester"]` | `bersihkan()` |
| Tanggal | `$ nilaiForm["tanggal"]` | `bersihkan()` |
| Pesan | `$nilaiForm["pesan"]` | `bersihkan()` |
**Hasil pemeriksaan kode:**
- Input nama: [Sesuai]
- Input email: [Sesuai]
- Input semester: [Sesuai]
- Input tanggal: [Sesuai]
- Textarea pesan: [Sesuai]
**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual terhadap penggunaan `$nilaiForm` dan `bersihkan()` pada kelima
elemen.]
**Status pemeriksaan:** Sesuai
**Catatan kendala:** Tidak ada]

[Menampilkan_Pilihan_Radio_Checkbox_Select] 
[LANGKAH PENGUJIAN : 

---kode---
Radio : 
<?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : "" ?>
<?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : "" ?

Checkbox : 
<?= in_array("HTML", $minatForm, true) ? "checked" : "" ?>
…
<?= in_array("CSS", $minatForm, true) ? "checked" : "" ?>

Select : 
<option value="SI" <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : "" ?>>Sistem Informasi</option>
<option value="TI" <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : "" ?>>Teknik Informatika</option>
<option value="BD" <?= ($nilaiForm["prodi"] ?? "") === "BD" ? "selected" : "" ?>>Bisnis Digital</option>
<option value="PTI" <?= ($nilaiForm["prodi"] ?? "") === "PTI" ? "selected" : "" ?>>Pendidikan Teknologi Informasi</option>]
[HASIL AKTUAL : 
**Data pilihan pada record yang diuji:**
- ID record: [1]
- Jenis pesan: [saran]
- Minat: [CSS]
- Program studi: [Bisnis Digital]
**Hasil pemeriksaan formulir edit:**
| Elemen | Data pada record | Hasil tampilan |
| -------------------- | ----------------------- | --------------------- |
| Radio jenis pesan | [Nilai record] | [ Sesuai ] |
| Checkbox HTML | [Dipilih ] | [Sesuai ] |
| Checkbox CSS | [Dipilih ] | [Sesuai ] |
| Select program studi | [Nilai record] | [Sesuai ] |
**Pemeriksaan formulir tambah:**
- Radio jenis pesan: [Sesuai ]
- Checkbox minat: [Sesuai ]
- Select program studi: [Sesuai ]
**Catatan hasil pengujian:**
Pilihan ayng ditampilkan pada formulir edit sesuai dengna data record dan mekanisme old input pada formulir tambah tetap berfungsi
**Status pengujian:** Berhasil
**Catatan kendala:** Tidak ada

[Menonaktifkan_Pengiriman_Formulir_Edit]
[LANGKAH PENGUJIAN : 

---kode---
**pada <form>**
<form id="contactForm" class="js-contact-form <?= $modeEdit ? 'form-edit' : 'form-tambah' ?>"
<?= !$modeEdit ? 'data-validation="contact"' : '' ?>
action="index.php" method="post" novalidate
<?= $modeEdit ? 'onsubmit="return false;"' : '' ?>>

**pada tombol Kirim dan Batal**
<?php if ($modeEdit): ?>
<p>
Formulir edit sedang dalam tahap penyajian data.
Penyimpanan perubahan akan diterapkan pada P14.
</p>
<?php else: ?>
<button type="submit">Kirim</button>
<button type="reset">Batal</button>
<?php endif; ?>]
[HASIL AKTUAL : 
### 1. Mode Tambah
- Tombol Kirim: [Ditampilkan]
- Tombol Batal: [Ditampilkan]
- Validasi JavaScript: [Berfungsi]
### 2. Mode Edit
- Data awal formulir: [Sesuai]
- Tombol Kirim: [Tidak ditampilkan]
- Tombol Batal: [Tidak ditampilkan]
- Keterangan penyimpanan perubahan P14: [Ditampilkan]
- Pengiriman formulir edit: [Dicegah]
**Catatan hasil pengujian:**
Berhasil. Pemeriksaan mode tambah dan mode edit. Ofmrulir tambah tetap berfunsi dan formuliri edit hnya digunakan untuk menampilkan data awal
**Batas implementasi P13:**
Formulir edit belum memiliki mekanisme penyimpanan perubahan. Operasi UPDATE akan dikembangkan
pada P14.
**Status pengujian:** Berhasil
**Catatan kendala:** Tidak Ada]









=== RIWAYAT PENGEMBANGAN (COMMIT) ===
[Pemeriksaan_Artefak_Baseline] : Pemeriksaan Artefak Baseline P12
[Pemeriksaan_Struktur_Direktori] : Menyiapkan direktori dan lingkungan pengembagan pertemuan-13
[Pemeriksaan_Basis_Data_&_Tabel_Kontak] : Memeriksa kesiapan basis data dan tabel kontak P13
[Pengujian_Primary_Key_Tautan_Edit] : Menambahkan tautan edit pada data kontak P13
[Penerima_Validasi_Primary_Key_GET]  : Menambahkan penerimaan dan validasi id melalui GET
[Pengambilan_Satu_Record_MySQLi_Prepared_Statement] : Mengambil satu record menggunakan mysqli prepared statement P13
[Penentuan_Sumber_Nilai_Formulir_Mode] : Menentukan sumber nilai formulir tambah dan edit P13
[Pengubahan_Data_Minat_Larik_Prefill_Checkbox] : Menyiapkan data minat untuk prefill checkbox P13
[Menampilkan_Nilai_Awal_Input_Teks_Textarea] : Menampilkan nilai awal input dan textarea formulir edit P13
[Menampilkan_Pilihan_Radio_Checkbox_Select] : Menampilkan pilihan radio checkbox dan select formulir edit P13
[Menonaktifkan_Pengiriman_Formulir_Edit] : Menonaktifkan pengiriman formulir edit pada P13