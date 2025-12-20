<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$success = false;
$error = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            if (saveContactMessage($conn, $name, $email, $subject, $message)) {
                $success = true;
            } else {
                $error = true;
            }
        } else {
            $error = true;
        }
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Hubungi Kami - Wahana Edukasi</title>
  <meta name="description" content="Hubungi kami untuk pertanyaan atau bantuan">
  <meta name="keywords" content="kontak, hubungi kami, customer service">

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
          <li><a href="tentang-kami.php">Tentang Kami</a></li>
          <li><a href="katalog.php">Katalog</a></li>
          <li><a href="faq.php">FAQ</a></li>
          <li><a href="kontak.php" class="active">Kontak</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a href="admin/login.php" class="btn btn-primary rounded-pill px-4">Login</a>

    </div>
  </header>

  <main class="main">

    <section class="page-title bg-light py-5">
      <div class="container text-center">
        <h1 class="mb-3">Hubungi Kami</h1>
        <p class="text-muted">Punya pertanyaan atau butuh bantuan? Tim kami siap membantu kapan saja!</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100 bg-primary text-white p-4">
              <h4 class="mb-4 text-white">Informasi Kontak</h4>
              <p class="mb-4">Kami siap membantu kebutuhan kamu. Silakan hubungi kami lewat informasi di bawah ini.</p>
              
              <div class="mb-4">
                <div class="d-flex align-items-start mb-3">
                  <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                    <i class="bi bi-geo-alt fs-4"></i>
                  </div>
                  <div>
                    <h6 class="mb-1 text-white">Lokasi Kami</h6>
                    <p class="mb-0 small">Jl. Mawar Kuali 8,<br>Sukapura, Kec. Kiaracondong, Kota Bandung</p>
                  </div>
                </div>

                <div class="d-flex align-items-start mb-3">
                  <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                    <i class="bi bi-telephone fs-4"></i>
                  </div>
                  <div>
                    <h6 class="mb-1 text-white">Nomor Telepon</h6>
                    <p class="mb-0 small">+62 1234 1234 +9<br>+62 1234 1234 +2</p>
                  </div>
                </div>

                <div class="d-flex align-items-start">
                  <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                    <i class="bi bi-envelope fs-4"></i>
                  </div>
                  <div>
                    <h6 class="mb-1 text-white">Alamat Email</h6>
                    <p class="mb-0 small">wahanamediadidital@gmail.com<br>wahanamediadidital@example.com</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4">
              <h4 class="mb-4">Kirim Pesan</h4>
              <p class="text-muted mb-4">Isi form di bawah ini, dan kami akan segera menghubungi kamu kembali.</p>

              <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <i class="bi bi-check-circle me-2"></i>
                  Pesan Anda telah berhasil dikirim. Terima kasih!
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
              <?php endif; ?>

              <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <i class="bi bi-exclamation-triangle me-2"></i>
                  Terjadi kesalahan. Mohon periksa kembali data Anda.
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
              <?php endif; ?>

              <form method="post" action="kontak.php">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" placeholder="Nama Anda" required>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                  </div>

                  <div class="col-12">
                    <label class="form-label">Judul Pertanyaan</label>
                    <input type="text" name="subject" class="form-control" placeholder="Judul pertanyaan Anda" required>
                  </div>

                  <div class="col-12">
                    <label class="form-label">Detail Pertanyaan</label>
                    <textarea name="message" class="form-control" rows="5" placeholder="Tulis pertanyaan Anda di sini..." required></textarea>
                  </div>

                  <div class="col-12">
                    <button type="submit" class="btn btn-primary rounded-pill px-5">
                      Kirim Pesan
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section bg-primary text-white">
      <div class="container text-center" data-aos="fade-up">
        <h2 class="mb-3">Ayo Mulai Sekarang!</h2>
        <p class="mb-4">Jangan tunggu nanti! Ayo, wujudkan dan dan impian kamu bersama kami. Tim kami siap membantu dari awal sampai sukses!</p>
        <a href="katalog.php" class="btn btn-outline-light btn-lg rounded-pill px-4">Daftar Sekarang</a>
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

</body>

</html>
