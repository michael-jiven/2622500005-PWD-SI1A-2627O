# pertemuan-13 CRUD - UPDATE I: Pemilihan Data dan Formulir Edit 


=== Fitur dan Pengembangan ===
[Pemeriksaan_Artefak_Baseline] : melakukan pemeriksaan untuk memasitkan aplikasi P12 dapat dijalankan dan fitur READ serta CREATE tetap berfungsi.

[Pemeriksaan_Struktur_Direktori] : melakukan penyalinan dan pemeriksaan struktur direktori P12 ke P13

[Pemeriksaan_Basis_Data_&_Tabel_Kontak] : melakukan pemeriksaan untuk memastikan basis data db_pwd_2622500005 dan tbl_kontak_2622500005 tersedia pada MySQL.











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
**Lokasi direktori proyek:**
`C:\Laragon\www\2622500005-PWD-SI1A-2627O\pertemuan-13\`
**Hasil pemeriksaan struktur direktori:**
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
`http://localhost/pwd/0344300002 - PWD- TI1A - 2627O/pertemuan - 13/`
**Hasil pengujian aplikasi:**
- Halaman utama: [Dapat diakses]
- Tampilan profil dan navigasi: [Sesuai/ ]
- Formulir Kontak: [Dapat ditampilkan]
- Penyajian data kontak: [Data berhasil ditampilkan]
**Catatan hasil pemeriksaan:** Berhasil. Aplikasi P13 dpapat diakses melalui localhost dan data kontak dapat ditampilkan
**Status pemeriksaan:** Berhasil
**Catatan kendala:** Tidak Ada























=== RIWAYAT PENGEMBANGAN (COMMIT) ===
[Pemeriksaan_Artefak_Baseline] : Pemeriksaan Artefak Baseline P12
[Pemeriksaan_Struktur_Direktori] : Menyiapkan direktori dan lingkungan pengembagan pertemuan-13
[Pemeriksaan_Basis_Data_&_Tabel_Kontak] : Menyiapkan direktori dan lingkungan pengembangan pertemuan-13