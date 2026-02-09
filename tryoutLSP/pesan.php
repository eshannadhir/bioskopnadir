<?php
include 'data.php';

// Ambil film
$namaFilm = $_POST['film'] ?? '';

// Cari gambar film
$gambarFilm = '';
foreach ($tikets as $film) {
  if ($film[0] == $namaFilm) {
    $gambarFilm = $film[1];
  }
}

// Default
$total = 0;
$biayaAdmin = 2500;

$jam = $_POST['jam'] ?? '';
$ruangan = $_POST['ruangan'] ?? '';
$jumlah = (int)($_POST['jumlah'] ?? 0);

$hargaTiket = 0;

// Tentukan harga tiket
$hargaTiket = 0;

// Jika jam >= 18:00 maka harga naik
$hargaMalam = ($jam >= '18:00');

// Tentukan harga tiket berdasarkan ruangan + jam
if ($ruangan == 'VIP') {
  $hargaTiket = $hargaMalam ? 175000 : 150000;
} elseif ($ruangan == 'Reguler') {
  $hargaTiket = $hargaMalam ? 100000 : 75000;
}


// Jika HITUNG ditekan
if (isset($_POST['hitung'])) {
  if ($jam == '' || $ruangan == '' || $jumlah < 1) {
    echo "<script>alert('Lengkapi jam tayang, ruangan, dan jumlah tiket!');</script>";
  } else {
    $total = ($hargaTiket * $jumlah) + ($biayaAdmin * $jumlah);
  }
}

// Jika PESAN ditekan
if (isset($_POST['pesan'])) {
  if ($jam == '' || $ruangan == '' || $jumlah < 1) {
    echo "<script>alert('Lengkapi jam tayang, ruangan, dan jumlah tiket!');</script>";
  } else {
    // Pastikan total sudah ada (kalau user langsung klik Pesan)
    $total = ($hargaTiket * $jumlah) + ($biayaAdmin * $jumlah);

    $adminTotal = $biayaAdmin * $jumlah;

    echo "<script>
      alert(
        'DETAIL TRANSAKSI\\n' +
        'Film : $namaFilm\\n' +
        'Jam Tayang : $jam\\n' +
        'Ruangan : $ruangan\\n' +
        'Jumlah Tiket : $jumlah\\n' +
        'Biaya Admin : Rp " . number_format($adminTotal, 0, ',', '.') . "\\n\\n' +
        'TOTAL BAYAR : Rp " . number_format($total, 0, ',', '.') . "\\n' 
      );
      window.location = 'index.php';
    </script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Pesan Tiket</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <h2 class="text-center mb-5">Film yang Dipilih</h2>

  <div class="row justify-content-center">
    <div class="col-md-4 text-center">

      <img src="img/<?php echo $gambarFilm; ?>" style="width: 100%; border-radius: 10px; margin-bottom: 20px;">
      <h3><?php echo $namaFilm; ?></h3>

      <form method="post" class="mt-4">
        <input type="hidden" name="film" value="<?php echo $namaFilm; ?>">
<div class="mb-2 text-start">
  <label>Jam Tayang</label><br>

  <?php
  $listJam = ['10:00','12:00','16:00','18:00','20:00'];
  foreach ($listJam as $j) {
  ?>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="radio" name="jam" value="<?= $j ?>" required
        <?= ($jam == $j) ? 'checked' : '' ?>>
      <label class="form-check-label"><?= $j ?></label>
    </div>
  <?php } ?>
</div>


        <div class="mb-2 text-start">
          <label>Jenis Ruangan</label>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="ruangan" value="Reguler" required <?= ($ruangan=='Reguler')?'checked':''; ?>>
            <label class="form-check-label">Reguler</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="ruangan" value="VIP" <?= ($ruangan=='VIP')?'checked':''; ?>>
            <label class="form-check-label">VIP</label>
          </div>
        </div>

        <div class="mb-3 text-start">
          <label>Jumlah Tiket</label>
          <input type="number" name="jumlah" class="form-control" min="1" required value="<?= $jumlah ?: '' ?>">
        </div>

        <!-- Tombol Hitung -->
        <button type="submit" name="hitung" class="btn btn-primary w-100">
          Hitung Total
        </button>

        <!-- TAMPIL TOTAL DI HALAMAN -->
        <?php if ($total > 0): ?>
          <div class="mt-3 text-start">
            <label class="form-label">Total (termasuk admin)</label>
            <input type="text" class="form-control" value="Rp <?= number_format($total, 0, ',', '.') ?>" readonly>
          </div>

          <!-- Tombol Pesan muncul setelah hitung -->
          <button type="submit" name="pesan" class="btn btn-success w-100 mt-3">
            Pesan
          </button>
        <?php endif; ?>

      </form>

    </div>
  </div>
</div>

</body>
</html>
