<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

/* SEARCH + PAGINATION */

  $cari = $_GET['cari'] ?? '';

  $limit = 5; // jumlah artikel per halaman
  $page = $_GET['page'] ?? 1;
  $start = ($page - 1) * $limit;

  $where = "";

  if(!empty($cari)){
    $where = "WHERE judul LIKE '%$cari%'";
  }

    /* hitung total data */
    $total_query = mysqli_query($conn,
    "SELECT COUNT(*) as total
    FROM artikel
    $where");

    $total_data = mysqli_fetch_assoc($total_query)['total'];

    $total_pages = ceil($total_data / $limit);

    /* ambil data */
    $query = mysqli_query($conn,
    "SELECT * FROM artikel
    $where
    ORDER BY tanggal DESC
    LIMIT $start, $limit");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Artikel</title>

  <link rel="icon" type="image/png" href="../assets/images/ecoland-favicon.png">

  <style>
    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family:'Segoe UI', sans-serif;
    }

    body{
      background:#f3f5ef;
      padding:40px;
    }

    .container{
      max-width:1200px;
      margin:auto;
      background:#fff;
      border-radius:24px;
      padding:40px;
      box-shadow:0 10px 35px rgba(0,0,0,.08);
    }

    /* HEADER */
    .top-header{
      display:flex;
      justify-content:space-between;
      align-items:flex-start;
      margin-bottom:28px;
    }

    .title-area h1{
      font-size:46px;
      color:#1d1d1d;
      margin-bottom:8px;
    }

    .title-area p{
      color:#777;
      font-size:16px;
    }

    .btn-add{
      background:#485C11;
      color:#fff;
      text-decoration:none;
      padding:14px 24px;
      border-radius:14px;
      font-weight:600;
      transition:.3s;
    }

    .btn-add:hover{
      opacity:.9;
      transform:translateY(-2px);
    }

    /* TOOLBAR */
    .toolbar{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:20px;
      margin-bottom:35px;
    }

    .search-box{
      display:flex;
      gap:12px;
      flex:1;
      max-width:550px;
    }

    .search-box input{
      flex:1;
      height:52px;
      border:1px solid #ddd;
      border-radius:14px;
      padding:0 18px;
      font-size:15px;
      outline:none;
      transition:.3s;
    }

    .search-box input:focus{
      border-color:#485C11;
      box-shadow:0 0 0 4px rgba(72,92,17,.12);
    }

    .search-box button{
      border:none;
      background:#485C11;
      color:#fff;
      border-radius:14px;
      padding:0 24px;
      cursor:pointer;
      font-weight:600;
      transition:.3s;
    }

    .search-box button:hover{
      opacity:.9;
    }

    .logout-btn{
      background:#d32f2f;
      color:white;
      text-decoration:none;
      padding:14px 20px;
      border-radius:14px;
      font-weight:600;
      transition:.3s;
    }

    .logout-btn:hover{
      opacity:.9;
    }

    /* TABLE */
    table{
      width:100%;
      border-collapse:collapse;
    }

    thead{
      background:#f8f8f8;
    }

    th{
      padding:20px;
      text-align:left;
      color:#555;
      font-size:15px;
    }

    td{
      padding:20px;
      border-bottom:1px solid #eee;
      vertical-align:middle;
    }

    tbody tr{
      transition:.2s;
    }

    tbody tr:hover{
      background:#fafafa;
    }

    img{
      width:95px;
      height:65px;
      object-fit:cover;
      border-radius:12px;
    }

    .judul{
      max-width:500px;
      line-height:1.5;
    }

    .action a{
      display:block;
      text-decoration:none;
      font-weight:600;
      margin-bottom:6px;
    }

    .action a:first-child{
      color:#485C11;
    }

    .action a:last-child{
      color:#d32f2f;
    }

    .empty{
      text-align:center;
      padding:30px;
      color:#888;
    }

    .pagination{
      display:flex;
      justify-content:center;
      align-items:center;
      gap:10px;
      margin-top:35px;
      flex-wrap:wrap;
    }

    .pagination a{
      text-decoration:none;
      padding:10px 16px;
      border-radius:12px;
      background:#f1f1f1;
      color:#333;
      font-weight:600;
      transition:.2s;
    }

    .pagination a:hover{
      background:#485C11;
      color:white;
    }

    .active-page{
      background:#485C11 !important;
      color:white !important;
    }
  </style>
</head>

<body>

<div class="container">

  <!-- HEADER -->
  <div class="top-header">

    <div class="title-area">
      <h1>Data Artikel</h1>
      <p>Kelola artikel website Udjo Ecoland</p>
    </div>

    <a class="btn-add" href="tambah-artikel.php">
      + Tambah Artikel
    </a>

  </div>

  <!-- TOOLBAR -->
  <div class="toolbar">

    <form method="GET" class="search-box">

      <input
        type="text"
        name="cari"
        placeholder="Cari artikel..."
        value="<?php echo $cari; ?>"
      >

      <button type="submit">
        Cari
      </button>

    </form>

    <a href="logout.php" class="logout-btn">
      Logout
    </a>

  </div>

  <!-- TABLE -->
  <table>

    <thead>
      <tr>
        <th>Gambar</th>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>

    <tbody>

      <?php if(mysqli_num_rows($query) == 0): ?>

      <tr>
        <td colspan="4" class="empty">
          Artikel tidak ditemukan
        </td>
      </tr>

      <?php endif; ?>

      <?php while($row = mysqli_fetch_assoc($query)) : ?>

      <tr>

        <td>
          <img src="../assets/images/<?php echo $row['gambar']; ?>">
        </td>

        <td class="judul">
          <?php echo $row['judul']; ?>
        </td>

        <td>
          <?php echo date('d M Y', strtotime($row['tanggal'])); ?>
        </td>

        <td class="action">
          <a href="edit.php?id=<?php echo $row['id']; ?>">
            Edit
          </a>

          <a href="hapus.php?id=<?php echo $row['id']; ?>"
             onclick="return confirm('Yakin hapus?')">
            Hapus
          </a>
        </td>

      </tr>

      <?php endwhile; ?>

    </tbody>

  </table>

  <div class="pagination">

    <?php if($page > 1): ?>
      <a href="?page=<?php echo $page-1; ?>&cari=<?php echo $cari; ?>">
        ← Prev
      </a>
    <?php endif; ?>

    <?php for($i = 1; $i <= $total_pages; $i++): ?>

      <a
        href="?page=<?php echo $i; ?>&cari=<?php echo $cari; ?>"
        class="<?php echo ($page == $i) ? 'active-page' : ''; ?>"
      >
        <?php echo $i; ?>
      </a>

    <?php endfor; ?>

    <?php if($page < $total_pages): ?>
      <a href="?page=<?php echo $page+1; ?>&cari=<?php echo $cari; ?>">
        Next →
      </a>
    <?php endif; ?>

  </div>

</div>

</body>
</html>