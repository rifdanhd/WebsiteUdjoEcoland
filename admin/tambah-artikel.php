<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

if (isset($_POST['simpan'])) {

  $judul = $_POST['judul'];
  $isi = $_POST['isi'];
  $tanggal = $_POST['tanggal'];
  $penulis = $_POST['penulis'];

  // slug otomatis
  $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $judul)));

  // upload gambar utama
  $gambar = $_FILES['gambar']['name'];
  $tmp = $_FILES['gambar']['tmp_name'];

  move_uploaded_file(
    $tmp,
    "../assets/images/" . $gambar
  );

  // upload gambar tengah
  $middle_image = '';

  if (!empty($_FILES['middle_image']['name'])) {

    $middle_image = $_FILES['middle_image']['name'];
    $tmp_middle = $_FILES['middle_image']['tmp_name'];

    move_uploaded_file(
      $tmp_middle,
      "../assets/images/" . $middle_image
    );
  }

    //Upload gambar ketiga
    $third_image =
    $_FILES['third_image']['name'];

    $tmp_third =
    $_FILES['third_image']['tmp_name'];

    move_uploaded_file(
      $tmp_third,
      "../assets/images/" . $third_image
    );

  // simpan ke database
  mysqli_query($conn, "INSERT INTO artikel 
  (
  judul,
  slug,
  isi,
  gambar,
  middle_image,
  third_image,
  tanggal,
  penulis
  )
  VALUES 
  (
  '$judul',
  '$slug',
  '$isi',
  '$gambar',
  '$middle_image',
  '$third_image',
  '$tanggal',
  '$penulis'
  )
  ");

  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Artikel</title>

  <link rel="icon" type="image/png" href="../assets/images/ecoland-favicon.png">

  <style>
    body{
      font-family: Arial;
      background:#f4f4f4;
      margin:0;
      padding:0;
    }

    .container{
      max-width:700px;
      margin:80px auto;
      background:#fff;
      padding:30px;
      border-radius:12px;
    }

    input, textarea{
      width:100%;
      padding:10px;
      margin-bottom:15px;
    }

    button{
      padding:10px 15px;
      background:#485C11;
      color:#fff;
      border:none;
      cursor:pointer;
    }

    a{
      display:inline-block;
      margin-bottom:15px;
      color:#485C11;
      text-decoration:none;
    }
  </style>
</head>

<body>

<div class="container">

  <a href="index.php">← Kembali</a>

  <h1>Tambah Artikel</h1>

  <form method="POST" enctype="multipart/form-data">

    <input type="text" name="judul" placeholder="Judul artikel" required>

    <textarea name="isi" placeholder="Isi artikel" rows="6" required></textarea>

    <input type="date" name="tanggal" required>

    <input type="text" name="penulis" placeholder="Nama penulis" required>

    <label>Gambar Utama (Thumbnail)</label>
    <input type="file" name="gambar" required>

    <label>Gambar Tengah Artikel</label>
    <input type="file" name="middle_image">

    <label>Foto Ketiga</label>
    <input type="file" name="third_image">

    <button type="submit" name="simpan">Simpan</button>

  </form>

</div>

</body>
</html>