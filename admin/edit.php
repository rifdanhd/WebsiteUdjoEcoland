<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$id = intval($_GET['id']);

// ambil data lama
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM artikel WHERE id=$id"));

if (isset($_POST['update'])) {

  $judul = $_POST['judul'];
  $isi = $_POST['isi'];
  $tanggal = $_POST['tanggal'];
  $penulis = $_POST['penulis'];

  $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $judul)));

  // gambar utama
  $gambar = $data['gambar'];

  if (!empty($_FILES['gambar']['name'])) {

    $gambar = $_FILES['gambar']['name'];

    move_uploaded_file(
      $_FILES['gambar']['tmp_name'],
      "../assets/images/" . $gambar
    );
  }


  // gambar tengah
  $middle_image = $data['middle_image'];

  if (!empty($_FILES['middle_image']['name'])) {

    $middle_image = $_FILES['middle_image']['name'];

    move_uploaded_file(
      $_FILES['middle_image']['tmp_name'],
      "../assets/images/" . $middle_image
    );
  }

  // gambar ketiga
  $third_image = $data['third_image'];

  if(!empty($_FILES['third_image']['name'])){

    $third_image =
    $_FILES['third_image']['name'];

    $tmp =
    $_FILES['third_image']['tmp_name'];

    move_uploaded_file(
    $tmp,
    "../assets/images/" . $third_image
    );
  }

  mysqli_query($conn, "UPDATE artikel SET 
  judul='$judul',
  slug='$slug',
  isi='$isi',
  gambar='$gambar',
  middle_image='$middle_image',
  third_image='$third_image',
  tanggal='$tanggal',
  penulis='$penulis'
  WHERE id=$id
  ");

  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Artikel</title>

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

    img{
      width:120px;
      margin-bottom:10px;
      border-radius:10px;
    }
  </style>
</head>

<body>

<div class="container">

  <h1>Edit Artikel</h1>

  <form method="POST" enctype="multipart/form-data">

    <input type="text" name="judul" value="<?php echo $data['judul']; ?>" required>

    <textarea name="isi" rows="6" required><?php echo $data['isi']; ?></textarea>

    <input type="date" name="tanggal" value="<?php echo $data['tanggal']; ?>" required>

    <input type="text" name="penulis" value="<?php echo $data['penulis']; ?>" required>

    <label>Gambar Utama</label>
    <?php if(!empty($data['gambar'])): ?>

    <img src="../assets/images/<?php echo $data['gambar']; ?>"
    width="150" style="display:block;margin-bottom:10px;border-radius:10px;">

    <p style="font-size:14px;color:#666;">
    File sekarang:
    <?php echo $data['gambar']; ?>
    </p>

    <?php endif; ?>
    <input type="file" name="gambar">

    <label>Gambar Tengah</label>
    <?php if(!empty($data['middle_image'])): ?>

    <img src="../assets/images/<?php echo $data['middle_image']; ?>"
    width="150" style="display:block;margin-bottom:10px;border-radius:10px;">

    <p style="font-size:14px;color:#666;">
    File sekarang:
    <?php echo $data['middle_image']; ?>
    </p>

    <?php endif; ?>
    <input type="file" name="middle_image">

    <label>Gambar Ketiga</label>
    <?php if(!empty($data['third_image'])): ?>

    <img src="../assets/images/<?php echo $data['third_image']; ?>"
    width="150" style="display:block;margin-bottom:10px;border-radius:10px;">

    <p style="font-size:14px;color:#666;">
    File sekarang:
    <?php echo $data['third_image']; ?>
    </p>

    <?php endif; ?>
    <input type="file" name="third_image">

    <button type="submit" name="update">Update</button>

  </form>

</div>

</body>
</html>