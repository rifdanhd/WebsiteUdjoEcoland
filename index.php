<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="Udjo Ecoland merupakan agrowisata Bandung yang menghadirkan wisata edukatif, wisata keluarga, dan suasana alam yang nyaman sebagai media promosi agrowisata lokal." />
  <meta name="author" content="Raisya Aulia Farah Dhiba" />

  <!-- Favicon -->
  <link rel="icon" type="image/png" sizes="16x16" href="assets/images/ecoland-favicon.png">

  <title>Udjo Ecoland - Agrowisata Bandung</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
    rel="stylesheet"
  />

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
    crossorigin="anonymous"
  />

  <!-- Font Awesome -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  />

<!-- Template CSS -->
<link rel="stylesheet" href="assets/css/templatemo-digimedia-v3.css" />
<link rel="stylesheet" href="assets/css/animated.css" />
<link rel="stylesheet" href="assets/css/owl.css" />

<!-- Custom style kamu -->
<link rel="stylesheet" href="assets/css/style.css" />

</head>

<body>

 <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
   <div class="preloader-inner">
    <span class="dot"></span>
    <div class="dots">
      <span></span>
      <span></span>
      <span></span>
    </div>
   </div>
  </div>
<!-- ***** Preloader End ***** -->

<!-- ***** Header Area Start ***** -->
<nav class="navbar">
  <div class="logo">
    <img src="assets/images/HIJAU.png" alt="Logo Udjo Ecoland" />
  </div>

  <button class="menu-toggle" id="menuToggle">
    <span class="menu-icon">☰</span>
    <span class="menu-text">Menu</span>
  </button>

  <ul class="nav-links" id="navLinks">
    <li><a href="#home">Home</a></li>
    <li><a href="#kegiatan">Program</a></li>
    <li><a href="#artikel-home">Dokumentasi</a></li>
    <li><a href="#testimoni">Testimoni</a></li>
    <li><a href="#area">Area</a></li>
    <li><a href="#visimisi">Visi Misi</a></li>
    <li><a href="#kontak">Kontak</a></li>
    <li><a href="#lokasi">Lokasi</a></li>
  </ul>
</nav>
<!-- ***** Header Area End ***** -->

<!-- ***** Home Section Start ***** -->
<section id="home" class="home section">
  <div
    class="main-banner wow fadeIn"
    id="top"
    data-wow-duration="1s"
    data-wow-delay="0.5s"
  >
    <div class="container">
      <div class="row justify-content-center">
        <!-- Udjo Ecoland Home Content -->
        <div class="col-lg-8">
          <div
            class="left-content show-up header-text wow fadeInUp"
            data-wow-duration="1s"
            data-wow-delay="1s"
          >
            <h1>Udjo Ecoland</h1>
            <p class="tagline">Nurturing Future</p>
            <p>
              Udjo Ecoland merupakan kawasan ekowisata edukatif yang
              mengedepankan keseimbangan antara pelestarian lingkungan dan
              kegiatan pembelajaran. Melalui berbagai program berbasis alam,
              kami berkomitmen menciptakan pengalaman bermakna yang menumbuhkan
              kesadaran akan pentingnya keberlanjutan.
            </p>
          </div>
        </div>

        <!-- Foto Kambing -->
        <div
          class="right-image wow fadeInDown"
          data-wow-duration="1s"
          data-wow-delay="0.5s"
        >
          <img
            src="assets/images/kambing.png"
            alt="Tanah berbentuk kepala kambing di area camping"
          />
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ***** Home Section End ***** -->

<!-- ***** Program Section Start ***** -->
<section id="kegiatan" class="kegiatan-section" style="background:#485C11 !important;">
  <div class="container">
            <h2 class="kegiatan-title">Program di Udjo Ecoland</h2>
            <p class="section-subtitle">
              Komitmen kami hadir melalui setiap langkah dan kegiatan yang membawa dampak nyata.
            </p>
  </div>

          <!-- Program-program -->
          <div class="kegiatan-row">
            <article class="kegiatan-item">
              <img src="assets/images/agro-walk.png" alt="Program Agro Walk di Udjo Ecoland" class="kegiatan-icon">
              <h3>Agro Walk</h3>
              <p>
                Program jelajah biodiversitas Tatar Sunda. Agro Walk merupakan aktivitas menarik untuk mengenali alam,
                berdurasi 90 menit dan dipandu oleh fasilitator serta permainan menyenangkan oleh game master.
              </p>
            </article>

            <article class="kegiatan-item">
              <img src="assets/images/workshopangklung.png" alt="Workshop Angklung di Udjo Ecoland" class="kegiatan-icon">
              <h3>Workshop Angklung</h3>
              <p>
                Kegiatan membuat angklung untuk memahami keterampilan membuatnya sekaligus memperdalam pemahaman
                tentang budaya dan seni musik tradisional Indonesia.
              </p>
            </article>

            <article class="kegiatan-item">
              <img src="assets/images/workshopcincau.png" alt="Workshop Cincau di Udjo Ecoland" class="kegiatan-icon">
              <h3>Workshop Cincau</h3>
              <p>
                Belajar membuat cincau yang melibatkan pemahaman tentang teknik ekstraksi dan pengelolaan bahan
                untuk mendapatkan tekstur dan rasa yang tepat.
              </p>
            </article>

            <article class="kegiatan-item">
              <img src="assets/images/agrocamp.png" alt="Program Agro Camp di Udjo Ecoland" class="kegiatan-icon">
              <h3>Agro Camp</h3>
              <p>
                Bermalam di alam dengan suasana hutan bambu dan udara terbuka di perbukitan yang dekat dengan Kota Bandung.
              </p>
            </article>

            <article class="kegiatan-item">
              <img src="assets/images/kaulinanbarudak.png" alt="Permainan tradisional Kaulinan Barudak di Udjo Ecoland" class="kegiatan-icon">
              <h3>Kaulinan Barudak</h3>
              <p>
                Mengajak generasi muda merasakan kembali energi masa lalu—dari bakiak hingga gobak sodor—yang mengasah
                keterampilan, strategi, dan kerja sama kelompok.
              </p>
            </article>

            <article class="kegiatan-item">
              <img src="assets/images/workshoppeyeum.png" alt="Workshop Peuyeum di Udjo Ecoland" class="kegiatan-icon">
              <h3>Workshop Peuyeum</h3>
              <p>
                Mengenalkan makanan tradisional melalui proses pembuatan peyeum: dari penanganan bahan, fermentasi,
                hingga pendampingan langsung oleh fasilitator.
              </p>
            </article>

            <article class="kegiatan-item">
              <img src="assets/images/craftingbambu.png" alt="Crafting Bambu di Udjo Ecoland" class="kegiatan-icon">
              <h3>Crafting Bambu</h3>
              <p>
                Proses membuat produk kerajinan dari bambu melalui teknik pemotongan, anyaman, pembentukan, dan finishing.
                Mencerminkan kearifan lokal serta keberlanjutan sumber daya alam.
              </p>
            </article>
          </div>

          <!-- Foto program -->
          <div class="kegiatan-image wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.5s">
            <img src="assets/images/kegiatan.jpg" alt="Udjo Ecoland pada malam hari">
          </div>
</section>
<!-- ***** Program Section End ***** -->

<!-- ***** Artikel Section Start ***** -->
<section id="artikel-home" class="artikel-home">
  <div class="container">

    <div class="artikel-home-header">
      <h2>Dokumentasi Kegiatan Udjo Ecoland</h2>
      <p>
        Jelajahi dokumentasi kegiatan, program edukasi, wisata alam, dan pengalaman pengunjung di Udjo Ecoland Bandung.
      </p>
    </div>

    <div class="artikel-home-grid">

<?php
$query = mysqli_query($conn, 
  "SELECT * FROM artikel ORDER BY tanggal DESC LIMIT 3"
);

while($row = mysqli_fetch_assoc($query)) :
?>

  <article class="artikel-home-card">

    <img src="assets/images/<?php echo $row['gambar']; ?>"
         alt="<?php echo $row['judul']; ?>">

    <div class="artikel-home-content">

      <span class="artikel-date">
        <?php echo date('d F Y', strtotime($row['tanggal'])); ?>
      </span>

      <h3><?php echo $row['judul']; ?></h3>

      <p><?php echo substr($row['isi'], 0, 100); ?>...</p>

      <a href="detail-artikel.php?slug=<?php echo $row['slug']; ?>"
         class="artikel-home-btn">
        Baca Selengkapnya
      </a>

    </div>

  </article>

<?php endwhile; ?>

</div>

    <div class="artikel-home-more">
      <a href="artikel.php" class="lihat-semua-btn">
        Lihat Semua Dokumentasi
      </a>
    </div>

  </div>
</section>
<!-- ***** Artikel Section End ***** -->


<!-- ***** Testimoni Section Start ***** -->
<section id="testimoni" class="testimoni">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="section-heading wow fadeInDown" data-wow-duration="1s" data-wow-delay="0.5s">
          <h2>Testimoni</h2>
          <p>Testimoni pelanggan menjadi bukti komitmen kami dalam menghadirkan kepuasan dan profesionalisme.</p>
        </div>
      </div>
    </div>

    <div class="row align-items-start">
      <!-- Kolom Kiri: Testimoni -->
      <div class="col-lg-7 col-md-12 wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0.3s">
        <div class="testimoni-list">

          <!-- Testimoni 01 -->
          <article class="testimoni-item">
            <span class="testimoni-number">01</span>
            <div class="testimoni-content">
              <h3>Rifani Nurfadhila</h3>
              <blockquote>
                “Happy banget nemuin tempat ini… btw, ini camping ground sih sebenernya. Lega bangettt. Ada tempat edukasi kebun, peternakan, hutan, dll.”
                “Gak ekspek sebagus ini, karena pas masuk ketemu pohon kayu yang cukup rimbun dan jalannya berbatu, tapi deke kok buat pakai motor atau jalan kaki (menurutku mobil kayaknya kurang deh).”
              </blockquote>
            </div>
          </article>

          <!-- Testimoni 02 -->
          <article class="testimoni-item">
            <span class="testimoni-number">02</span>
            <div class="testimoni-content">
              <h3>Alyaa Saidah</h3>
              <blockquote>
                “Tempatnya rapih, bersih, warga sekitar juga ramah, hanya saja akses untuk masuk masih kurang jelas...”
                “So far tempatnya nyaman dan rutenya cenderung aman, tidak terlalu ramai, tapi tidak sepiii.”
              </blockquote>
            </div>
          </article>

          <!-- Testimoni 03 -->
          <article class="testimoni-item">
            <span class="testimoni-number">03</span>
            <div class="testimoni-content">
              <h3>Nengrina</h3>
              <blockquote>
                “Tempat yang asri, adem dan sejuk. Beberapa kali ke sini dalam rangka mengikuti kegiatan komunitas fotografi.”
              </blockquote>
            </div>
          </article>

          <!-- Testimoni 04 -->
          <article class="testimoni-item">
            <span class="testimoni-number">04</span>
            <div class="testimoni-content">
              <h3>Sidik Nurpatah Ali Hidayat Tullah</h3>
              <blockquote>
                “Lokasinya bagus vibesnya juga bagus. Asli ini tempatnya recommended banget, tempat kempingnya strategis, wc dan toiletnya bagus...”
              </blockquote>
            </div>
          </article>

        </div>
      </div>

      <!-- Kolom Kanan: Gambar -->
      <div class="col-lg-5 col-md-12 wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.5s">
        <div class="testimoni-image">
          <img src="assets/images/testimoni.jpg" alt="Suasana camping malam hari di Udjo Ecoland" class="img-fluid rounded shadow">
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ***** Testimoni Section End ***** -->

<!-- ***** Area Section Start ***** -->
<hr class="section-divider">
<section id="area" class="area section">
  <div class="container">
    <div class="area-header text-center mb-4">
      <h2>Area Udjo Ecoland</h2>
      <p>Setiap langkah di area ini mengajakmu lebih dekat dengan alam dan nilai keberlanjutan.</p>
    </div>

    <div class="area-table">
      <div class="table-header">
        <div class="th">Area</div>
        <div class="th"></div>
        <div class="th">Fasilitas</div>
      </div>

      <div class="table-row">
        <div class="td">✓ Bale Panglihan</div>
        <div class="td">✓ Kandang Domba</div>
        <div class="td">✓ Toilet</div>
      </div>

      <div class="table-row">
        <div class="td">✓ Bale Rancagge</div>
        <div class="td">✓ Patung Domba</div>
        <div class="td">✓ Mushola</div>
      </div>

      <div class="table-row">
        <div class="td">✓ Bale Karesmen</div>
        <div class="td">✓ Pakebonan</div>
        <div class="td">✓ Parkiran</div>
      </div>

      <div class="table-row">
        <div class="td">✓ Bale Leleson</div>
        <div class="td">✓ Rancage</div>
        <div class="td">✓ Guest House</div>
      </div>

      <div class="table-row">
        <div class="td">✓ Panggung Pakebonan</div>
        <div class="td">✓ Buana Sasaka</div>
        <div class="td">✓ Warung Anginangin</div>
      </div>

      <div class="table-row">
        <div class="td">✓ Lapangan Karesmen</div>
        <div class="td"></div>
        <div class="td">✓ Kantor Atas</div>
      </div>
    </div> 
  </div> 
</section>
<hr class="section-divider">
<!-- ***** Area Section End ***** -->
  
<!-- ***** Visi Misi Section Start ***** -->
<section id="visimisi" class="section visimisi">
  <div class="container">
    <!-- Judul Section -->
    <div class="row">
      <div class="col-lg-8 offset-lg-2 text-center">
        <div class="section-heading">
          <h2>Visi Misi</h2>
        </div>
      </div>
    </div>

    <div class="section-divider"></div>

    <!-- Visi -->
    <div class="section-item">
      <h3 class="section-number">01</h3>
      <p class="section-text">
        Visi Saung Udjo Ecoland adalah menjadi lembaga edukasi dan konservasi bambu yang berperan aktif dalam menumbuhkan kesadaran generasi muda terhadap pentingnya pelestarian alam dan budaya sebagai warisan keberlanjutan. Melalui pendekatan pembelajaran yang menyatu dengan alam, Ecoland ingin menciptakan pengalaman edukatif yang memadukan pengetahuan ekologis, seni, serta budaya Sunda yang lestari.
      </p>
    </div>

    <div class="section-divider"></div>

    <!-- Misi -->
    <div class="section-item">
      <h3 class="section-number">02</h3>
      <p class="section-text">
        Saung Udjo Ecoland memiliki misi untuk melaksanakan kegiatan konservasi bambu secara berkelanjutan sebagai upaya menjaga keseimbangan ekosistem dan kelestarian lingkungan. Selain itu, Saung Udjo Ecoland turut berperan dalam memperkenalkan nilai-nilai pelestarian alam melalui kegiatan pembelajaran, inisiatif budaya, dan pengembangan wisata edukatif. Misi ini diwujudkan dengan mengintegrasikan fungsi konservasi bambu dan pendidikan lingkungan berbasis budaya Sunda.
      </p>
      <div class="section-image">
        <img src="assets/images/visimisi.jpg" alt="Udjo Ecoland">
      </div>
    </div>
  </div>
</section>
 <!-- ***** Visi Misi Section End ***** -->

<!-- ***** Kontak Section Start ***** -->
<section id="kontak" class="section contact">
  <div class="contact-container">
    <h2 class="contact-title">Hubungi Kami</h2>
    <p class="contact-desc">
      Hubungi kami untuk informasi lebih lanjut atau kerja sama.
    </p>
    <a href="https://wa.me/6285211117757" target="_blank" class="contact-btn">
      WhatsApp ↗
    </a>
  </div>
</section>
<!-- ***** Kontak Section End ***** -->

<!-- ***** Lokasi Section Start ***** -->
<section id="lokasi" class="section lokasi">

  <div class="section-heading text-center">
    <h2>Lokasi Udjo Ecoland</h2>
  </div>

  <div class="map-container">
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.107514025845!2d107.6563262!3d-6.877720799999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e77083cc8bdd%3A0x83b0eb37cd42699!2sUdjo%20Ecoland!5e0!3m2!1sen!2sid!4v1760081323212!5m2!1sen!2sid"
      width="100%"
      height="450"
      style="border:0;"
      allowfullscreen=""
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>
</section>
<!-- ***** Lokasi Section End ***** -->

<!-- ***** Footer Start ***** -->
<footer class="site-footer">
  <div class="footer-container">
    <div class="footer-logo">
      <img src="assets/images/PUTIH.png" alt="Logo Udjo Ecoland Bandung">
    </div>

    <div class="footer-info">
      <p>© 2025 Udjo Ecoland. All rights reserved.</p>
      <address>
        Jl. Padasuka No.118, Cimenyan, Kota Bandung, Jawa Barat, Indonesia
      </address>
      <p class="footer-tagline">
        Wisata edukasi dan agrowisata berbasis alam di Bandung.
      </p>
    </div>

    <div class="footer-socials">
      <a href="https://www.facebook.com/UdjoEcoland" target="_blank" aria-label="Facebook">
        <img src="assets/images/facebook.png" alt="">
      </a>
      <a href="https://www.instagram.com/udjoecoland" target="_blank" aria-label="Instagram">
        <img src="assets/images/instagram.png" alt="">
      </a>
      <a href="https://www.tiktok.com/@udjoecoland" target="_blank" aria-label="TikTok">
        <img src="assets/images/tiktok.png" alt="">
      </a>
      <a href="https://wa.me/6285211117757" target="_blank" aria-label="WhatsApp">
        <img src="assets/images/wa.png" alt="">
      </a>
    </div>
  </div>
</footer>
<!-- ***** Footer End ***** -->

<!-- Scripts -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/owl-carousel.js"></script>
<script src="assets/js/animation.js"></script>
<script src="assets/js/imagesloaded.js"></script>
<script src="assets/js/custom.js"></script>

<script>
// ===== Mobile Menu Toggle =====
const menuToggle = document.getElementById('menuToggle');
const navMenu = document.getElementById('navLinks');
const navItems = document.querySelectorAll(".nav-links a");

menuToggle.addEventListener('click', () => {
  navMenu.classList.toggle('show');
  menuToggle.classList.toggle('active');
});

// Auto close menu after click (mobile)
navItems.forEach(item => {
    item.addEventListener("click", function () {
      navMenu.classList.remove("show");
      menuToggle.classList.remove("active");
    });
  });

// ===== Active Navbar on Scroll =====
  const sections = document.querySelectorAll("section");

  window.addEventListener("scroll", () => {
    let current = "";

    sections.forEach((section) => {
      const sectionTop = section.offsetTop - 120;
      const sectionHeight = section.clientHeight;

      if (
        window.scrollY >= sectionTop &&
        window.scrollY < sectionTop + sectionHeight
      ) {
        current = section.getAttribute("id");
      }
    });

    navItems.forEach((link) => {
      link.classList.remove("active");

      if (link.getAttribute("href") === `#${current}`) {
        link.classList.add("active");
      }
    });
  });
</script>

</body>
</html>