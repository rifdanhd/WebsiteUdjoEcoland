<?php
include 'koneksi.php';

$slug = $_GET['slug'] ?? '';

$query = mysqli_query($conn,
"SELECT * FROM artikel WHERE slug='$slug'");

$data = mysqli_fetch_assoc($query);

if (!$data) {
  echo "Artikel tidak ditemukan";
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
<?php echo $data['judul']; ?> - Udjo Ecoland
</title>

<!-- Favicon -->
  <link rel="icon" type="image/png" sizes="16x16" href="assets/images/ecoland-favicon.png">

<link rel="stylesheet"
href="assets/css/style.css">

<style>
body{
font-family:'Be Vietnam Pro',sans-serif;
background:#fff;
margin:0;
padding:40px 20px;
}

.artikel-container{
max-width:900px;
margin:auto;
}

.back-link{
display:inline-block;
margin-bottom:25px;
color:#485C11;
text-decoration:none;
font-weight:600;
}

.artikel-header{
text-align:center;
margin-bottom:40px;
}

.artikel-header h1{
font-family:'Playfair Display',serif;
font-size:42px;
color:#111;
}

.artikel-date{
color:#777;
font-size:14px;
margin-bottom:20px;
}

.artikel-image img{
width:100%;
border-radius:20px;
margin-bottom:25px;
}

.artikel-content{
font-size:16px;
line-height:1.8;
text-align:justify;
}

.middle-image{
margin:40px 0;
text-align:center;
}

.middle-image img{
width:100%;
max-width:850px;
border-radius:20px;
object-fit:cover;
box-shadow:0 8px 24px rgba(0,0,0,.08);
}

</style>
</head>

<body>

<div class="artikel-container">

<a href="artikel.php#artikel-home"
class="back-link">
← Semua Artikel
</a>

<div class="artikel-header">
<h1><?php echo $data['judul']; ?></h1>

<div class="artikel-date">
<?php echo date('d F Y',
strtotime($data['tanggal'])); ?>
</div>
</div>

<div class="artikel-image">
<img
src="assets/images/<?php echo $data['gambar']; ?>"
alt="<?php echo $data['judul']; ?>">
</div>

<div class="artikel-content">

<?php
$paragraphs = explode("\n", $data['isi']);

foreach ($paragraphs as $index => $paragraph) {

  if (trim($paragraph) !== '') {
    echo "<p>" . nl2br(htmlspecialchars($paragraph)) . "</p>";
  }

  // FOTO KEDUA
  if (
    $index == 8 &&
    !empty($data['middle_image'])
  ) {
?>

<div class="middle-image">
  <img
    src="assets/images/<?php echo $data['middle_image']; ?>"
    alt="Gambar Tengah">
</div>

<?php
  }

  // FOTO KETIGA
  if (
    $index == 14 &&
    !empty($data['third_image'])
  ) {
?>

<div class="middle-image">
  <img
    src="assets/images/<?php echo $data['third_image']; ?>"
    alt="Gambar Ketiga">
</div>

<?php
  }
}
?>

</div>

</div>

</body>
</html>