<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$testimonials = getTestimonials($conn);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Tentang Kami - Wahana Edukasi</title>
  <meta name="description" content="Kenali lebih dekat platform pembelajaran digital Wahana Edukasi">
  <meta name="keywords" content="tentang wahana edukasi, platform kursus online">

  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body>

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <a href="index.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <h1 class="sitename">Wahana Edukasi</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php">Beranda</a></li>
          <li><a href="tentang-kami.php" class="active">Tentang Kami</a></li>
          <li><a href="katalog.php">Katalog</a></li>
          <li><a href="faq.php">FAQ</a></li>
          <li><a href="kontak.php">Kontak</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a href="admin/login.php" class="btn btn-primary rounded-pill px-4">Login</a>

    </div>
  </header>

  <main class="main">

    <section class="page-title bg-light py-5">
      <div class="container text-center">
        <h1 class="mb-3">Fitur Unggulan</h1>
        <p class="text-muted">Temukan keunggulan platform kursus kin yang dirancang khusus untuk mendukung pembelajaran digital di Indonesia</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="text-center mb-5">
          <div class="btn-group mb-4" role="group">
            <button type="button" class="btn btn-primary rounded-pill px-4 me-2" id="btnBelajar">Belajar Fleksibel</button>
            <button type="button" class="btn btn-outline-primary rounded-pill px-4 me-2" id="btnInstruktur">Kursus Berkualitas</button>
            <button type="button" class="btn btn-outline-primary rounded-pill px-4" id="btnKarier">Dukungan Karier</button>
          </div>
        </div>

        <div id="contentBelajar" class="row align-items-center">
          <div class="col-lg-6" data-aos="fade-right">
            <h2 class="mb-4">Akses Materi Kapan Saja</h2>
            <p class="text-muted mb-4">Belajar tidak terikat waktu dan tempat dari device manapun dan kapan pun.</p>
            <ul class="list-unstyled">
              <li class="mb-3">
                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                Video pembelajaran yang dapat diakses kapan saja
              </li>
              <li class="mb-3">
                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                Timeline aplikasi modul dan desktop
              </li>
              <li class="mb-3">
                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                Cocok untuk pelajar, mahasiswa, hingga profesional
              </li>
            </ul>
          </div>
          <div class="col-lg-6" data-aos="fade-left">
            <img src="assets/img/hero-img.png" class="img-fluid rounded" alt="Belajar Fleksibel">
          </div>
        </div>

        <div id="contentInstruktur" class="row align-items-center d-none">
          <div class="col-lg-6" data-aos="fade-right">
            <h2 class="mb-4">Instruktur Berpengalaman</h2>
            <p class="text-muted mb-4">Semua kursus dikurasi dari pengajar bela praktis industri dan akademisi terpercaya.</p>
            <ul class="list-unstyled">
              <li class="mb-3">
                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                Sertifikat resmi setelah menyelesaikan kursus
              </li>
              <li class="mb-3">
                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                Update materi sesuai tren industri
              </li>
              <li class="mb-3">
                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                Forum diskusi dan komunitas pembelajar
              </li>
            </ul>
          </div>
          <div class="col-lg-6" data-aos="fade-left">
            <img src="assets/img/hero-img.png" class="img-fluid rounded" alt="Instruktur Berpengalaman">
          </div>
        </div>

        <div id="contentKarier" class="row align-items-center d-none">
          <div class="col-lg-6" data-aos="fade-right">
            <h2 class="mb-4">Siap Menghadapi Dunia Kerja</h2>
            <p class="text-muted mb-4">Platform kami siap membantu meraih CV professional.</p>
            <ul class="list-unstyled">
              <li class="mb-3">
                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                Konsultasi karir dan pembukuaan CV
              </li>
              <li class="mb-3">
                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                Akses ke lowongan kerja eksklusif mitra kursus kin
              </li>
              <li class="mb-3">
                <i class="bi bi-check-circle-fill text-primary me-2"></i>
                Pelatihan interview dan pengembangan soft skill
              </li>
            </ul>
          </div>
          <div class="col-lg-6" data-aos="fade-left">
            <img src="assets/img/hero-img.png" class="img-fluid rounded" alt="Dukungan Karier">
          </div>
        </div>
      </div>
    </section>

    <section class="section light-background">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-3 col-md-6" data-aos="fade-up">
            <div class="card h-100 border-0 shadow-sm text-center p-4">
              <div class="icon-box bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-award fs-2 text-warning"></i>
              </div>
              <h5 class="mb-3">Sertifikat Resmi</h5>
              <p class="text-muted small mb-0">Dapatkan sertifikat setelah mencoba berbagai yang membuktikan kompetensi dan menambah CV Anda portfolio</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100 border-0 shadow-sm text-center p-4">
              <div class="icon-box bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-people fs-2 text-primary"></i>
              </div>
              <h5 class="mb-3">Instruktur Terpercaya</h5>
              <p class="text-muted small mb-0">Belajar langsung dari praktisi industri dan akademisi terpercaya di bidangnya</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="card h-100 border-0 shadow-sm text-center p-4">
              <div class="icon-box bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-clock-history fs-2 text-success"></i>
              </div>
              <h5 class="mb-3">Akses Seumur Hidup</h5>
              <p class="text-muted small mb-0">Setelah membeli kursus, kamu bisa akses materi kapan saja tanpa batas lalu ternyata via selamanya</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="card h-100 border-0 shadow-sm text-center p-4">
              <div class="icon-box bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-shield-check fs-2 text-danger"></i>
              </div>
              <h5 class="mb-3">Komunitas Belajar</h5>
              <p class="text-muted small mb-0">Gabung bersama ribuan pelajar lainnya untuk saling diskusi dan belajar bersama dalam forum komunitas</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section bg-primary text-white">
      <div class="container text-center" data-aos="fade-up">
        <h2 class="mb-3">Periksa Semua Testimoni</h2>
        <p class="mb-4">Kami menerima banyak feedback positif dari peserta yang telah menggunakan layanan kami dan mengalami peningkatan keterampilan!</p>
        <a href="#testimonials" class="btn btn-outline-light btn-lg rounded-pill px-4">Lihat Semua Testimoni</a>
      </div>
    </section>

    <section id="testimonials" class="testimonials section">
      <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
          <h2 class="mb-3">Testimoni Peserta</h2>
          <p class="text-muted">Berbagai pengalaman nyata dari peserta yang telah menggunakan platform kami</p>
        </div>

        <div class="row g-4">
          <?php if (count($testimonials) > 0): ?>
            <?php foreach ($testimonials as $index => $testimonial): ?>
              <div class="col-lg-6" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="card border-0 shadow-sm p-4">
                  <div class="d-flex align-items-center mb-3">
                    <?php if ($testimonial['image']): ?>
                      <img src="<?php echo htmlspecialchars($testimonial['image']); ?>" alt="<?php echo htmlspecialchars($testimonial['name']); ?>" class="rounded-circle me-3" style="width: 60px; height: 60px; object-fit: cover;">
                    <?php else: ?>
                      <div class="rounded-circle me-3 bg-primary text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-person-fill fs-4"></i>
                      </div>
                    <?php endif; ?>
                    <div>
                      <h6 class="mb-0"><?php echo htmlspecialchars($testimonial['name']); ?></h6>
                      <small class="text-muted"><?php echo htmlspecialchars($testimonial['role'] ?? 'Peserta'); ?></small>
                    </div>
                  </div>
                  <div class="mb-3">
                    <?php 
                    $rating = $testimonial['rating'] ?? 5;
                    for ($i = 0; $i < $rating; $i++): ?>
                      <i class="bi bi-star-fill text-warning"></i>
                    <?php endfor; ?>
                    <?php for ($i = $rating; $i < 5; $i++): ?>
                      <i class="bi bi-star text-warning"></i>
                    <?php endfor; ?>
                  </div>
                  <p class="text-muted mb-0"><?php echo htmlspecialchars($testimonial['testimonial'] ?? ''); ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12 text-center">
              <p class="text-muted">Belum ada testimoni tersedia</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section class="section bg-primary text-white">
      <div class="container text-center" data-aos="fade-up">
        <h2 class="mb-3">Sudah Siap Jadi Bagian dari Mereka?</h2>
        <p class="mb-4">Bergabunglah bersama ribuan peserta lainnya yang telah merasakan manfaat kursus kami. Mulailah langkah barumu hari ini!</p>
        <a href="katalog.php" class="btn btn-outline-light btn-lg rounded-pill px-4">Registrasi</a>
      </div>
    </section>

  </main>

  <footer id="footer" class="footer bg-light">
    <div class="container footer-top py-5">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.php" class="logo d-flex align-items-center mb-3">
            <h4 class="sitename mb-0">Wahana Edukasi</h4>
          </a>
          <p class="text-muted mb-3">Nama Pencairan Anda<br>Alamat Lengkap Perusahaan Anda [setelah]</p>
          <div class="footer-contact">
            <p class="mb-2"><strong>Phone:</strong> <span>08123456789</span></p>
            <p class="mb-2"><strong>Email:</strong> <span>info@wahanaedu.com</span></p>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h5 class="mb-3">Beranda</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="index.php" class="text-muted text-decoration-none">Service</a></li>
            <li class="mb-2"><a href="katalog.php" class="text-muted text-decoration-none">Kursus yang Sering Dibeli</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h5 class="mb-3">Tentang Kami</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="tentang-kami.php" class="text-muted text-decoration-none">Fitur Unggulan</a></li>
            <li class="mb-2"><a href="tentang-kami.php#testimonials" class="text-muted text-decoration-none">Testimoni Peserta</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h5 class="mb-3">Katalog</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="katalog.php?category=1" class="text-muted text-decoration-none">Multimedia Sistem</a></li>
            <li class="mb-2"><a href="katalog.php?category=2" class="text-muted text-decoration-none">Game Development</a></li>
            <li class="mb-2"><a href="katalog.php?category=3" class="text-muted text-decoration-none">Marketing</a></li>
            <li class="mb-2"><a href="katalog.php" class="text-muted text-decoration-none">IT & Software</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h5 class="mb-3">Lainnya</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="faq.php" class="text-muted text-decoration-none">FAQ</a></li>
            <li class="mb-2"><a href="kontak.php" class="text-muted text-decoration-none">Kontak</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="container copyright text-center py-4 border-top">
      <p class="mb-2">© <strong class="px-1">Wahana Edukasi</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/" class="text-decoration-none">BootstrapMade</a>
      </div>
    </div>
  </footer>

  <a href="https://wa.me/6281234567890" class="whatsapp-button position-fixed bottom-0 end-0 m-4 btn btn-success rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; z-index: 1000;">
    <i class="bi bi-whatsapp fs-3"></i>
  </a>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <script src="assets/js/main.js"></script>

  <script>
    document.getElementById('btnBelajar').addEventListener('click', function() {
      showContent('Belajar');
    });
    document.getElementById('btnInstruktur').addEventListener('click', function() {
      showContent('Instruktur');
    });
    document.getElementById('btnKarier').addEventListener('click', function() {
      showContent('Karier');
    });

    function showContent(type) {
      document.getElementById('contentBelajar').classList.add('d-none');
      document.getElementById('contentInstruktur').classList.add('d-none');
      document.getElementById('contentKarier').classList.add('d-none');
      
      document.getElementById('btnBelajar').classList.remove('btn-primary');
      document.getElementById('btnBelajar').classList.add('btn-outline-primary');
      document.getElementById('btnInstruktur').classList.remove('btn-primary');
      document.getElementById('btnInstruktur').classList.add('btn-outline-primary');
      document.getElementById('btnKarier').classList.remove('btn-primary');
      document.getElementById('btnKarier').classList.add('btn-outline-primary');
      
      document.getElementById('content' + type).classList.remove('d-none');
      document.getElementById('btn' + type).classList.remove('btn-outline-primary');
      document.getElementById('btn' + type).classList.add('btn-primary');
    }
  </script>

</body>

</html>
