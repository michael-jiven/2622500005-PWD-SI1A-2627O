# pertemuan-12
CRUD - CREATE: Penyimpanan Data
dengan MySQLi Prepared Statement

=== Fitur dan Pengembangan === 
[pertemuan-11] : menyalin artefak pertemuan-11 ke pertemuan-12 sebagai baseline

[https://localhost/2622500005-PWD-SI1A-2627O/pertemuan-12/index.php] : menyipakan direktori dan lingkungan pengembangan pertemuan-12 

[db_pwd_2622500005] : Memeriksa kesiapan basis data dan tabel kontak P12

[session] : Mengaktifkan session pada index.php

[$errors] : Larik untuk menampung pesan kesalahan hasil validasi.

[is_string] : pemeriksaan nilai teks pada formulir

[trim] : penghilangan spasi pada awal dan akhir input pada formulir

[$errros[]] : Menerapkan validasi sisi peladen pada formulir P12

[Olah_Validasi_Checkbox] : Mengolah pilihan checkbox dan menyiapkan nilai data 

[Pengujian_Validasi] : Menguji validasi dan menormalisasi data formulir P12

[sqlInsert] : Menambahkan record baru ke dalam tabel

[mysqli_prepare] : menerima koneksi basis data dan perintah SQL sebagai parameter dan keberhasilan persiapan statement menggunakan if else

[mysqli_stmt_bind_param()] : menghubungkan nilai variabel dengan placeholder serta menentukan tipe data setiap parameter

[mysqli_stmt_execute()] : Menghasilkan nilai yang diperiksa menggunakan percabangan if

[mysqli_stmt_close()] : penutupan state setelah hasil eksekusi dipersika.

[implementasi_INSERT] : Pengujian untuk memastikan data fomrulir dapat disimpan ke tabel tbl_kontak_2622500005.




=== Langkah Pengujian dan Hasil Aktual ===
[session] 
[LANGKAH PENGUJIAN : 
<?php
session_start();

require_once("fungsi.php");
require_once("koneksi.php");]
[HASIL AKTUAL : Berhasil. session telah ditulis pada index.php]

[$errors]
[LANGKAH PENGUJIAN : 
$errors = []; pada
if ($_SERVER["REQUEST_METHOD"] === "POST") {]
[HASIL AKTUAL : Berhasil. $errors ditulis di atas request method post pada index.php]

[is_string] [trim]
[LANGKAH PENGUJIAN : 
 $nama = is_string($_POST["nama"] ?? null)
  ? trim($_POST["nama"])
  : '';
  $email = is_string($_POST["email"] ?? null)
  ? trim($_POST["email"])
  : '';

  $semesterForm = is_string($_POST["semester"] ?? null)
  ? trim($_POST["semester"])
  : '';

  $tanggal = is_string($_POST["tanggal"] ?? null)
  ? trim($_POST["tanggal"])
  : '';

  $jenisPesan = is_string($_POST["jenis_pesan"] ?? null)
  ? trim($_POST["jenis_pesan"])
  : '';

  $prodi = is_string($_POST["prodi"] ?? null)
  ? trim($_POST["prodi"])
  : '';

  $pesan = is_string($_POST["pesan"] ?? null)
  ? trim($_POST["pesan"])
  : '';
  pada index.php setelah if ($_SERVER["REQUEST_METHOD"] === "POST") {] ]
[HASIL AKTUAL : Berhasil. is_string dan trim telah ditulis pada index.php]

[$erros[]] 
[LANGKAH PENGUJIAN : 
$pesanKesalahan  = $errors[] ]
[HASIL AKTUAL : Berhasil. seluruh variabel $pesanKesalahan untuk sisi peladen telah diganti menjadi $error]

[Olah_Validasi_Checkbox]
[LANGKAH PENGUJIAN : 
$minatInput = $_POST["minat"] ?? [];
$minatValid = [];
if (is_array($minatInput)) {
foreach ($minatInput as $pilihan) {
if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
$minatValid[] = $pilihan;
}
}
}
// Validasi topik yang diminati.
if (count($minatValid) === 0) {
$errors[] = "Pilih minimal satu topik yang diminati."; 
} ]
[HASIL AKTUAL : Berhasil. pilihan checkbox dan penyiapan nilai data sudah ditulis pada index.php]

[Pengujian_Validasi]
[LANGKAH PENGUJIAN : 
Menginput formulir sesuai ketentuan  dan tidak sesuai ketentuan]
[HASIL AKTUAL : Berhasil, Data formulir yang diinput berhasil masuk ke database. Berhasil. Data yang tidak sesuai ketentuan tidak terkirim

Hasil Input : 
ID : 4
Nama : sdsd
Email : budi@gmail.com
Semester : 7
Tanggal Kunjungan : 2026-12-03
Jenis Pesan : pertanyaan
Topik yang Diminati : HTML, CSS
Program Studi : SI
Pesan : sd]

[sqlInsert]
[LANGKAH PENGUJIAN : 
$sqlInsert = "INSERT INTO tbl_kontak_2622500005 (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";]
[HASIL AKTUAL : Berhasil. Telah ditulis pada index.php setelah seluruh data berhasil divalidasi dan pilihan checkbox digabungkan]

[mysqli_prepare] 
[HASIL AKTUAL : 
$stmt = mysqli_prepare($koneksi, $sqlInsert);

    if ($stmt) {
    } else {
      $_SESSION["form_erros"] = [
        "Kueri penyimpanan data gagal disiapkan."
      ];

      $_SESSION["old_input"] = $oldInput;
      unset($_SESSION["status_validasi"]);
    }]
[HASIL AKTUAL : Berhasil. Kode telah di tulis pada index.php setelah INSERT]

[mysqli_stmt_bind_param()]
[LANGKAH PENGUJIAN : 
mysqli_stmt_bind_param(
      $stmt,
      "ssisssss",
      $nama,
      $email,
      $semesterForm,
      $tanggal,
      $jenisPesan,
      $minat,
      $prodi,
      $pesan
    );]
[HASIL AKTUAL : Berhasil. Kode telah ditulis pada index.php setelah mysqli_prepare]

[mysqli_stmt_execute()] 
[LANGKAH PENGUJIAN : 
if (mysqli_stmt_execute($stmt)) {
      $_SESSION["status_validasi"] = "Data berhasil disimpan.";
      unset($_SESSION["form_errors"]);
      unset($_SESSION["old_input"]);
    } else {
      $_SESSION["form_errors"] = [
        "Kueri penyimpanan data gagal dijalankan."
      ];

      $_SESSION["old_input"] = $oldInput;
      unset($_SESSION["status_validasi"]);
    }]
[HASIL AKTUAL : Berhasil]

[mysqli_stmt_close()]
[LANGKAH PENGUJIAN : 
mysqli_stmt_close($stmt);]
[HASIL AKTUAL : Berhasil.]

[implementasi_INSERT]
[LANGKAH AKTUAL : Membuka laragon - klik Start pada laragon - buka http://2622500005-PWD-SI1A-2627O/pertemuan-12/index.php - mengisi selruuh elemen formulir dengan data valid - kirim dan periksa pesan yang ditampilkan - buka phpMyAdmin - database db_pwd_262250005 - tbl_kontak_2622500005 - cek pesan yang tersimpan pada aplikasi dalam session]
[HASIL AKTUAL : Berhasil. "Data berhasil disimpan ke database"]

=== Riwayat Pengembangan (COMMIT) === 
[pertemuan-11] : Menyalin artefak pertemuan-11 ke pertemuan-12 sebagai baseline
[https://localhost/2622500005-PWD-SI1A-2627O/pertemuan-12/index.php] : Menyiapkan  direktori dan lingkungan pengembangan pertemuan-12
[db_pwd_2622500005] : Memeriksa kesiapan basis data dan tabel kontak P12
[session] : Mengaktifkan session pada halaman utama P12
[$errors] : Menambahkan pemeriksaan metode POST pada P12
[is_string] [trim] : Mengambil dan menormalisasi data formulir P12
[$errors[]] : Menerapkan validasi sisi peladen pada formulir P12
[Olah_Validasi_Checkbox] : Mengolah dan memvalidasi pilihan checkbox P12
[Pengujian_Validasi] : Menguji validasi dan normalisasi data formulir P12
[sqlInsert] : Menentukan kueri INSERT data kontak P12
[mysqli_prepare] : Menyiapkan statement INSERT menggunakan mysqli_prepare
[mysqli_stmt_bind_param()] : Mengikat parameter kueri INSERT menggunakan MySQLi
[mysqli_stmt_execute()] : Menjalankan kueri INSERT menggunakan MySQLi
[mysqli_stmt_close()] : Menutup statement setelah proses INSERT P12
[implementasi_INSERT] : Menguji penyimpanan data dan pengangan INSERT P12