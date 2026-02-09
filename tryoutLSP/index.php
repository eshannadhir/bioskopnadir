<?php
// Meng-include file data.php

// Jadi data tidak ditulis ulang di halaman ini
include 'data.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <!-- Mengatur karakter agar bisa membaca huruf Indonesia -->
  <meta charset="utf-8">

  <!-- Supaya tampilan menyesuaikan ukuran layar HP / laptop -->
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <!-- Judul halaman -->
  <title>Tiket Bioskop</title>


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Kartu produk agar isinya di tengah */
    .product-card {
      text-align: center;
      padding: 12px;
    }

    /* Mengatur gambar produk */
    .product-card img {
      width: 100%;          /* Lebar penuh */
      height: 200px;        /* Tinggi tetap */
      object-fit: cover;    /* Gambar tidak gepeng */
      border-radius: 10px;  /* Sudut membulat */
    }

    /* Bagian banner atas (hero) */
    .hero-plain {
      min-height: 360px;
      background-image:
        linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.45)),
        url('img/bioskop.png'); /* Gambar background */
      background-size: cover;
      background-position: center;
      padding: 64px 0;
      color: #fff; /* Warna teks putih */
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">

    <!-- Nama website -->
    <a class="navbar-brand" href="#">Tiket Bioskop</a>

    <!-- Tombol menu saat layar kecil -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu navigasi -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#produk">daftar film</a></li>
        
      </ul>
    </div>
  </div>
</nav>


<section class="hero-plain d-flex align-items-center">
  <div class="container text-center">
    <!-- h1 -->
    <h1 class="display-5 fw-bold mb-2">Bioskop</h1>

    <!-- Tombol scroll ke produk -->
    <a href="#tiket" class="btn btn-light btn-lg">lihat film</a>
  </div>
</section>

<div class="container mt-5">
  <section id="produk">
    <h2 class="text-center mb-4">Daftar Film</h2>

    <div class="row">
      <?php
      // Perulangan foreach untuk menampilkan semua PS
      // $indexarray = index array (0,1,2)
      // $nilai = isi data PS
      foreach ($tikets as $indexarray => $nilai) {
      ?>
        <div class="col-md-4 mb-4">
          <div class="product-card">

            <!-- Menampilkan gambar film -->
            <img src="img/<?= htmlspecialchars($nilai[1]) ?>">
                

            <!-- Menampilkan nama film -->
            <h5 class="mt-2"><?= htmlspecialchars($nilai[0]) ?></h5>
           

            <!-- Tombol pesan ke halaman pesan.php -->
            <form method="POST" action="pesan.php" style="display:inline;">
              <input type="hidden" name="film" value="<?= $nilai[0] ?>">
              <button type="submit" class="btn btn-outline-secondary mt-2">Pesan</button>
            </form>
          </div>
        </div>
      <?php } ?>
    </div>
  </section>
</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
