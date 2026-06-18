<?php
include 'koneksi.php';

/* PAGINATION */

$limit = 6; // jumlah artikel per halaman
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

/* hitung total artikel */
$total_query = mysqli_query(
$conn,
"SELECT COUNT(*) as total
FROM artikel"
);

$total_data = mysqli_fetch_assoc($total_query);
$total_pages = ceil($total_data['total'] / $limit);

/* ambil artikel */
$query = mysqli_query(
$conn,
"SELECT * FROM artikel
ORDER BY tanggal DESC
LIMIT $start, $limit"
);
?>

<!DOCTYPE html>
<html lang="id">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport"
      content="width=device-width, initial-scale=1.0">

      <title>Artikel Udjo Ecoland</title>

      <link rel="icon"
      type="image/png"
      sizes="16x16"
      href="assets/images/ecoland-favicon.png">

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
        max-width:1100px;
        margin:auto;
        }

        .back-link{
        display:inline-block;
        margin-bottom:25px;
        color:#485C11;
        text-decoration:none;
        font-weight:600;
        }

        .back-link:hover{
        text-decoration:underline;
        }

        .artikel-header{
        text-align:center;
        margin-bottom:50px;
        }

        .artikel-header h1{
        margin-bottom:10px;
        }

        .artikel-header p{
        color:#666;
        }

        .artikel-grid{
        display:grid;
        grid-template-columns:repeat(2,1fr);
        gap:30px;
        }

        .artikel-card{
        background:#fff;
        border-radius:24px;
        overflow:hidden;
        box-shadow:0 8px 24px rgba(0,0,0,.08);
        transition:.3s;
        }

        .artikel-card:hover{
        transform:translateY(-4px);
        box-shadow:0 12px 28px rgba(0,0,0,.12);
        }

        .artikel-card img{
        width:100%;
        height:260px;
        object-fit:cover;
        }

        .artikel-content{
        padding:25px;
        }

        .artikel-content h3{
        margin:12px 0;
        line-height:1.4;
        }

        .artikel-content p{
        color:#555;
        line-height:1.7;
        }

        .artikel-btn{
        background:#485C11;
        color:#fff;
        padding:12px 24px;
        border-radius:30px;
        text-decoration:none;
        display:inline-block;
        margin-top:10px;
        transition:.3s;
        }

        .artikel-btn:hover{
        opacity:.9;
        transform:translateY(-2px);
        }

        /* PAGINATION */

        .pagination{
        display:flex;
        justify-content:center;
        align-items:center;
        gap:10px;
        margin-top:50px;
        flex-wrap:wrap;
        }

        .pagination a{
        text-decoration:none;
        padding:12px 18px;
        border-radius:12px;
        background:#f2f2f2;
        color:#333;
        font-weight:600;
        transition:.2s;
        }

        .pagination a:hover{
        background:#485C11;
        color:#fff;
        }

        .active-page{
        background:#485C11 !important;
        color:#fff !important;
        }

        @media(max-width:768px){

        .artikel-grid{
        grid-template-columns:1fr;
        }

        }
      </style>
    </head>
<body>

<div class="artikel-container">

  <a href="index.php#artikel-home"
    class="back-link">
    ← Kembali ke Home
  </a>

    <div class="artikel-header">
      <h1>Semua Artikel Udjo Ecoland</h1>

      <p>
      Dokumentasi kegiatan dan pengalaman
      pengunjung Udjo Ecoland.
      </p>
    </div>

    <div class="artikel-grid">

      <?php while($row = mysqli_fetch_assoc($query)) : ?>

      <div class="artikel-card">

        <img
        src="assets/images/<?php echo $row['gambar']; ?>">

        <div class="artikel-content">

        <p>
          <?php
          echo date(
          'd F Y',
          strtotime($row['tanggal'])
          );
          ?>
        </p>

        <h3>
          <?php echo $row['judul']; ?>
        </h3>

        <p>
          <?php
          echo substr(
          strip_tags($row['isi']),
          0,
          120
          );
          ?>...
        </p>

        <a
          href="detail-artikel.php?slug=<?php echo $row['slug']; ?>"
          class="artikel-btn">

          Baca Artikel
        </a>

      </div>
    </div>

    <?php endwhile; ?>

  </div>

  <!-- PAGINATION -->

  <div class="pagination">

    <?php if($page > 1): ?>

      <a href="?page=<?php echo $page - 1; ?>">
      ← Prev
      </a>

    <?php endif; ?>

    <?php for($i = 1; $i <= $total_pages; $i++) : ?>

      <a
        href="?page=<?php echo $i; ?>"
        class="<?php echo ($page == $i) ? 'active-page' : ''; ?>">

        <?php echo $i; ?>
      </a>

    <?php endfor; ?>

    <?php if($page < $total_pages): ?>

      <a href="?page=<?php echo $page + 1; ?>">
        Next →
      </a>

    <?php endif; ?>

  </div>

</div>

</body>
</html>