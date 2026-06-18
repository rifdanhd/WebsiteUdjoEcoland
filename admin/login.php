<?php
session_start();
include '../koneksi.php';

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
  $data = mysqli_fetch_assoc($query);

  if ($data) {
    $_SESSION['admin'] = $data['username'];
    header("Location: index.php");
    exit;
  } else {
    $error = "Username atau password salah!";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login Admin</title>
  <link rel="icon" type="image/png" href="../assets/images/ecoland-favicon.png">
  <style>
    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family:'Segoe UI',sans-serif;
    }

    body{
      min-height:100vh;
      display:flex;
      justify-content:center;
      align-items:center;

      background:
      linear-gradient(
        rgba(72,92,17,.82),
        rgba(72,92,17,.82)
      ),
      url('../assets/images/kegiatan.jpg');

      background-size:cover;
      background-position:center;
      padding:24px;
    }

    .login-container{
      width:100%;
      display:flex;
      justify-content:center;
      align-items:center;
    }

    .box{
      width:100%;
      max-width:430px;
      background:rgba(255,255,255,.96);

      border-radius:28px;
      padding:42px 38px;

      box-shadow:
      0 20px 60px rgba(0,0,0,.18);

      backdrop-filter: blur(10px);
    }

    .logo{
      text-align:center;
      margin-bottom:18px;
    }

    .logo img{
      width:90px;
    }

    h2{
      text-align:center;
      color:#2d3a0a;
      font-size:34px;
      margin-bottom:8px;
    }

    .subtitle{
      text-align:center;
      color:#666;
      font-size:14px;
      margin-bottom:34px;
      line-height:1.6;
    }

    .input-group{
      margin-bottom:18px;
    }

    .input-group label{
      display:block;
      margin-bottom:8px;
      font-size:14px;
      font-weight:600;
      color:#333;
    }

    input{
      width:100%;
      height:56px;
      border:1.5px solid #d7d7d7;
      border-radius:14px;
      padding:0 18px;
      font-size:15px;
      outline:none;
      transition:.25s;
    }

    input:focus{
      border-color:#485C11;
      box-shadow:
      0 0 0 4px rgba(72,92,17,.12);
    }

    button{
      width:100%;
      height:56px;
      border:none;
      border-radius:14px;

      background:#485C11;
      color:white;

      font-size:16px;
      font-weight:600;

      cursor:pointer;
      transition:.25s;
      margin-top:8px;
    }

    button:hover{
      transform:translateY(-2px);
    }

    .error{
      background:#ffebee;
      color:#c62828;
      padding:14px;
      border-radius:12px;
      text-align:center;
      margin-bottom:20px;
      font-size:14px;
    }
  </style>
</head>

<body>

    <div class="login-container">

      <div class="box">

        <div class="logo">
          <img src="../assets/images/HIJAU.png" alt="">
        </div>

        <h2>Admin Login</h2>

        <p class="subtitle">
          Sistem Manajemen Artikel<br>
          Udjo Ecoland
        </p>

        <?php if(isset($error)) : ?>
          <div class="error">
            <?php echo $error; ?>
          </div>
        <?php endif; ?>

        <form method="POST">

          <div class="input-group">
            <label>Username</label>
            <input
              type="text"
              name="username"
              placeholder="Masukkan username"
              required
            >
          </div>

          <div class="input-group">
            <label>Password</label>
            <input
              type="password"
              name="password"
              placeholder="Masukkan password"
              required
            >
          </div>

          <button type="submit" name="login">
            Login
          </button>

        </form>

      </div>

    </div>
  </body>
  
</html>