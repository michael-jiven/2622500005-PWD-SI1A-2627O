<?php
session_start();

require_once("fungsi.php");
require_once("koneksi.php");

$sql = "SELECT * FROM tbl_kontak_2622500005";
$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
  die("Kueri SELECT gagal dijalankan");
}

$dataKontak = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
  $dataKontak[] = $baris;
}

echo "<pre>";
var_dump($dataKontak);
echo "</pre>";

$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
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
  
  // Checkbox dapat mengirimkan lebih dari satu nilai.
  if (!is_array($minat)) {
    foreach ($minatInput as $pilihan) {
      if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
        $minatValid[] = $pilihan;
      }
    }
  }

  if(strlen($nama) < 3 || strlen($nama) > 50) {
    $errors[] = "Nama lengkap harus memiliki panjang antara 3 hingga 50 karakter.";
  }

  if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
  }

  $semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);

  if($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) {
    $errors[] = "Semester harus berupa bilangan bulat antara 1 dan 14.";
  }

  $tanggalValid = false;

  if(preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    $bagianTanggal = explode('-', $tanggal);

    $tanggalValid = checkdate(
      (int) $bagianTanggal[1],
      (int) $bagianTanggal[2],
      (int) $bagianTanggal[0]
    );
  }

  if(!$tanggalValid) {
    $errors[] = "Tanggal kunjungan tidak valid.";
  }
  
  if(!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
    $errors[] = "Jenis pesan tidak valid.";
  }

  if(count($minatValid) === 0) {
    $errors[] = "Pilih minimal satu topik yang diminati.";
  }

  if (!in_array($prodi, ["SI", "TI", "BD", "PTI"], true)) {
    $errors[] = "Program studi tidak valid.";
  }

  if(pesan === "" || strlen($pesan) > 300) {
    $errors[] = "Pesan wajib diisi dan tidak boleh lebih dari 300 karakter.";
  }
  if(count($minatValid) === 0) {
    $errors[] = "Pilih minimal satu topik yang diminati.";
  }

  $oldInput = [
    "nama"        => $nama,
    "email"       => $email,
    "semester"    => $semesterForm,
    "tanggal"     => $tanggal,
    "jenis_pesan" => $jenisPesan,
    "minat"       => $minatValid,
    "prodi"       => $prodi,
    "pesan"       => $pesan,
  ];

  if (count($errors) > 0) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old_input"] = $oldInput;

    header("Location: index.php#contact");
    exit;
  } else {
    $minat = implode(", ", $minatValid);
  }

  // Menyimpan semua data formulir ke dalam satu larik asosiatif di session.
  $_SESSION["form_data"] = [
    "nama"        => $nama,
    "email"       => $email,
    "semester"    => $semesterForm,
    "tanggal"     => $tanggal,
    "jenis_pesan" => $jenisPesan,
    "minat"       => $minatValid,
    "prodi"       => $prodi,
    "pesan"       => $pesan,
  ];

  // PRG: mengarahkan kembali ke halaman sebelum menghasilkan keluaran HTML.
  header("Location: index.php#contact");
  exit;
}

$nama = "";
$errors = '';
if (isset($_POST['nama'])){
  $nama = $_POST['nama'];
  $email = $_POST['email'] ?? '';
  $semesterForm = $_POST['semester'] ?? '';
  $tanggal = $_POST ['tanggal'] ?? '';
  $jenisPesan = $_POST['jenis_pesan'] ?? '';
  $prodi = $_POST['prodi'] ?? '';
  $pesan = $_POST['pesan'] ?? '';
  $minatInput = $_POST['minat'] ?? [];
  $minatValid = [];


  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (trim($nama ?? '') === ''){
      $errors[] .= 'Nama lengkap wajib diisi. ' ; 
    }

    if (trim($email) === '') {
      $errors[] .= 'Email wajib diisi.' ;
    }

    if (trim($semesterForm) === '') {
      $errors[] .= 'Semester wajib diisi.' ; 
    }

    if (trim($tanggal) === '') {
      $errors[]  .= 'Tanggal kunjungan wajib diisi.' ;
    }

    if ($jenisPesan === '') {
      $errors[] .= 'Jenis pesan wajib dipilih.' ;
    }

    if ($prodi === '') {
      $errors[] .= 'Program studi wajib dipilih.' ;
    }

    if (trim($pesan) === '') {
      $errors[] .= 'Pesan wajib diisi.' ;
    }

    if (empty($minatValid)) {
      $errors[] .= 'Minat wajib dipilih minimal satu.' ;
    }

    if (trim($semesterForm) !== '') {
      $semesterValid = filter_var (
        $semesterForm,
        FILTER_VALIDATE_INT
      );

      if (
        $semesterValid === false || $semesterValid < 1 || $semesterValid > 14
      ) {
        $errors[] .= 'Semester harus berupa bilangan bulat antara 1 dan 14.' ;
      }
    }
    if (trim($email) !== '') {
      if(filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] .= 'Format email tidak valid.' ;
      }
    }
    if (!in_array($jenisPesan, ['pertanyaan', 'saran'], true)) {
      $errors[] .= 'Jenis pesan tidak valid. ';
    }

    if (!in_array($prodi, ['SI', 'TI', 'BD', 'PTI'], true)) {
      $errors[] .= 'Program studi tidak valid.' ;
    }

    $minatDiizinkan = ['HTML', 'CSS'];

    if (!is_array($minatValid)) {
      $errors[] .= 'Format pilihan topik tidak valid. ';
    } else {
      foreach ($minatValid as $topik) {
        if (!in_array($topik, $minatDiizinkan, true)) {
          $errors[] .= 'Pilihan topik tidak valid.' ;
          break;
        }
      }
    }
  }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $_SESSION['errors'] = $errors;

  $_SESSION['nama'] = $nama;
  $_SESSION['email'] = $email;
  $_SESSION['semester'] = $semesterForm;
  $_SESSION['tanggal'] = $tanggal;
  $_SESSION['jenis_pesan'] = $jenisPesan;
  $_SESSION['prodi'] = $prodi;
  $_SESSION['minat'] = $minatValid;
  $_SESSION['pesan'] = $pesan;

  header('Location: index.php');
  exit;
}

$errors = $_SESSION['errors'] ?? [];

$nama = $_SESSION['nama'] ?? '';
$email = $_SESSION['email'] ?? '';
$semesterForm = $_SESSION['semester'] ?? '';
$tanggal = $_SESSION['tanggal'] ?? '';
$jenisPesan = $_SESSION['jenis_pesan'] ?? '';
$prodi = $_SESSION['prodi'] ?? '';
$minat = $_SESSION['minat'] ?? [];
$pesan = $_SESSION['pesan'] ?? '';

$teknologiWeb = ["HTML", "CSS", "JavaScript" , "PHP", "MySQL"]
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="style.css" />
  </head>

  <body>
    <?php
    $nim = "2622500005";
    $namaMahasiswa = "Michael Jiven Singh";
    $programStudi = "SI";
    $tahunAkademik = "2026/2027";
    $semester = 1;
    $ipk = 3.00;
    $statusAktif = true;
    $catatanTambahan = null;
    $batasSemester = 8;
    $sisaSemester = $batasSemester - $semester;
    $semesterValid = $semester >= 1 && $semester <= $batasSemester;
    $statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

    if ($semester < 3) {
      $keteranganSemester = "Semester awal";
    } elseif ($semester <= 6) {
      $keteranganSemester = "Semester menengah";
    } else {
      $keteranganSemester = "Semester Akhir";
    }

    $namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informaatika" : (($programStudi == "BD") ? "Bisnis Digital" : (($programStudi == "PTI") ? "Pendidikan Teknologi Informatika" : "Lainnya"))); 

    switch ($programStudi) {
      case "SI" : 
        $fokusProgramStudi = "Sistem Informasi dan proses bisnis";
        break;
        case "TI" : 
        $fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
        break;
        default:
        $fokusProgramStudi = "Belum ditentukan";
    }
    const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
    const PROFIL_GITHUB = "michael-jiven";
    ?>
    <header>
      <div class="header-top">
        <h1>Profil Mahasiswa</h1>

        <button
          class="nav-toggle"
          id="navToggle"
          type="button"
          aria-label="Buka navigasi"
          aria-controls="navMenu"
          aria-expanded="false"
        >
          &#9776;
        </button>
      </div>

      <nav>
        <ul id="navMenu">
          <li><a href="#home">Beranda</a></li>
          <li><a href="#about">Tentang</a></li>
          <li><a href="#contact">Kontak</a></li>
        </ul>
      </nav>
    </header>

    <main>
      <section id="home">
        <h2>Selamat Datang</h2>
        <p>Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari <strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik <?php echo $tahunAkademik; ?>.</p>

        <img src="img/foto-profil.jpeg" alt="Foto profil Nama Mahasiswa" />
      </section>

      <section id="about">
        <h2>Tentang Saya</h2>

        <article>
          <h3>Profil Singkat</h3>
          <p>Program Studi : <?php echo $namaProdi . " (" . $programStudi .")"; ?></p>
          <p>Fokus Program Studi : <?php echo $fokusProgramStudi ?></p>
          <p>Status Mahasiswa : <?php echo $statusAktif ? "Aktif" : "Tidak Aktif"; ?></p>
          <p>Semester : <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
          <p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
          <p>Pemeriksaan rentang semester: <?php echo $statusSemester?></p>
          <p>Saya mahasiswa Program Studi Sistem Informasi.</p>
          <p>IPK : <?php echo number_format($ipk, 2, ',', '.'); ?></p>
          <p>Catatan Tambahan : <?php echo $catatanTambahan === null ? "Belum Ada" : $catatanTambahan;?></p>

          <h3>Target Belajar</h3>

          <ol>
            <?php 
            for ($i = 1; $i <= 5; $i++) {
              echo "<li>Target Belajar Ke-" . $i . ": " ;
              switch ($i) {
                case 1:
                  echo "Memahami sintaks dasar PHP.";
                  break;
                case 2:
                  echo "Menggunakan variabel dan konstanta.";
                  break;
                case 3:
                  echo "Menerapkan operator dan percabangan.";
                  break;
                case 4:
                  echo "Menggunakan perulangan for dan while.";
                  break;
                default:
                echo "Belum dipetakan.";
                break;
              }
              echo "</li>";
            }
            ?>
          </ol>

          <h3>Teknologi Web yang Dipelajari</h3>

          <p>
            Teknologi pertama yang dipelajari : 
            <?= bersihkan($teknologiWeb[0]); ?>
          </p>
          
          <p>Daftar teknologi yang dipelajari:</p> 
          
          <ul> 
            <?php foreach ($teknologiWeb as $teknologi): ?> 
              <li><?= bersihkan($teknologi); ?></li>
            <?php endforeach; ?>
          </ul>
              
              </article>
        <article> 
          <h3>Semester (Perulangan While):</h3>
          <ol>
            <?php 
            $nomorSemester = 1;
            while ($nomorSemester <= 3) {
              echo "<li>Semester " . $nomorSemester . "</li>";
              $nomorSemester++;
            }
            ?>
          <article>
      </section>
      </section>

      <section id="contact">
        <h2>Kontak</h2>
        <?php if (count($errors) > 0): ?>
          <ul class="form-feedback-errors">
            <?php foreach ($errors as $error): ?>
              <li><?= bersihkan($error); ?></li>
            <?php endforeach; ?>

          <?php 
          unset(
            $_SESSION['errors']
          )
          ?>
        <?php endif; ?>

        <p>
          Kunjungi
          <a target="_blank" href="https://github.com/<?= PROFIL_GITHUB ?>">Profil GitHub saya</a>.
        </p>

        <form id="contactForm" action="index.php" method="post" novalidate>
          <div class="form-group">
            <label for="nama">Nama Lengkap</label><br />

            <input
              class="input-form"
              type="text"
              id="nama"
              name="nama"
              placeholder="Masukkan nama lengkap"
              minlength="3"
              maxlength="50"
              required
            />
          </div>

          <div class="form-group">
            <label for="email">Email</label><br />

            <input
              class="input-form"
              type="email"
              id="email"
              name="email"
              placeholder="nama@email.com"
              required
            />
          </div>

          <div class="form-group">
            <label for="semester">Semester</label><br />

            <input
              class="input-form"
              type="number"
              id="semester"
              name="semester"
              min="1"
              max="14"
              required
            />
          </div>

          <div class="form-group">
            <label for="tanggal">Tanggal Kunjungan</label><br />

            <input
              class="input-form"
              type="date"
              id="tanggal"
              name="tanggal"
              required
            />
          </div>

          <div class="form-group">
            <p>Jenis Pesan</p>

            <input
              type="radio"
              id="pertanyaan"
              name="jenis_pesan"
              value="pertanyaan"
              required
            />
            <label for="pertanyaan">Pertanyaan</label>

            <input type="radio" id="saran" name="jenis_pesan" value="saran" />
            <label for="saran">Saran</label>
          </div>

          <div class="form-group">
            <p>Topik yang Diminati</p>

            <input type="checkbox" id="minat-html" name="minat[]" value="HTML" />
            <label for="minat-html">HTML</label>

            <input type="checkbox" id="minat-css" name="minat[]" value="CSS" />
            <label for="minat-css">CSS</label>
          </div>

          <div class="form-group">
            <label for="prodi">Program Studi</label><br />

            <select class="input-form" id="prodi" name="prodi" required>
              <option value="">-- Pilih Program Studi --</option>
              <option value="SI">Sistem Informasi</option>
              <option value="TI">Teknik Informatika</option>
              <option value="BD">Bisnis Digital</option>
              <option value="PTI">Pendidikan Teknologi Informasi</option>
            </select>
          </div>

          <div class="form-group">
            <label for="pesan">Pesan</label><br />

            <textarea
              class="input-form"
              id="pesan"
              name="pesan"
              maxlength="300"
              placeholder="Tulis pesan Anda"
              required
            ></textarea>
          </div>

          <button type="submit">Kirim</button>
          <button type="reset">Batal</button>
          <p id="formFeedback"></p>
        </form>

        <article id="hasilKontak" class="submission-result" aria-live="polite">
          <h3>Data kontak dari Basis Data</h3>
          <?php if (count($dataKontak) > 0): ?>
            <?php foreach($dataKontak as $data): ?>
             <section>
                <p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>
                <p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p>
                <p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p>
                <p><strong>Semester:</strong> <?= bersihkan($data["semester"]); ?></p>
                <p><strong>Tanggal Kunjungan:</strong> <?= bersihkan($data["tanggal"]); ?></p>
                <p><strong>Jenis Pesan:</strong> <?= bersihkan($data["jenis_pesan"]); ?></p>
                <p><strong>Topik yang Diminati:</strong> <?= bersihkan($data["minat"]); ?></p>
                <p><strong>Program Studi:</strong> <?= bersihkan($data["prodi"]); ?></p>
                <p><strong>Pesan:</strong> <?= nl2br (bersihkan($data["pesan"])); ?></p>
              </section>
            <?php endforeach; ?>
          <?php else: ?>
            <p>Belum ada data kontak yang tersimpan.</p>
          <?php endif; ?>
        </section>
        <?php if (!empty($nama)): ?>
          <h3> Data yang Diterima Peladen </h3>

          <p>Nama : 
            <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>Email : 
          <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>Semester : 
          <?= htmlspecialchars($semesterForm, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>Tanggal kunjungan : 
          <?= htmlspecialchars($tanggal, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>Jenis Pesan : 
          <?= htmlspecialchars($jenisPesan, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>Program Studi : 
          <?= htmlspecialchars($prodi, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>Minat :</p>

        <?php if (is_array($minat) && count($minat) > 0): ?>
          <ul>
            <?php foreach ($minat as $topik): ?>
            <li>
                <?= htmlspecialchars((string) $topik, ENT_QUOTES, 'UTF-8') ?>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php else: ?>
            <p>Tidak ada minat yang dipilih. </p>
          <?php endif; ?>

          <p>Pesan:</p>

            <p><?= nl2br(htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8')) ?></p>
        <?php endif; ?>
      </section>
    </main>

    <footer>
      <p>&copy; <?= date("Y") ?> <?php echo $namaMahasiswa; ?> [<?= $nim ?>]</p>
    </footer>

    <script src="script.js"></script>
  </body>
</html>