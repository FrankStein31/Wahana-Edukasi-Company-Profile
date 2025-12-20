<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$faqs = getFaqs($conn);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>FAQ - Wahana Edukasi</title>
  <meta name="description" content="Pertanyaan yang sering diajukan tentang Wahana Edukasi">
  <meta name="keywords" content="faq, pertanyaan, jawaban">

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
          <li><a href="faq.php" class="active">FAQ</a></li>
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
        <h1 class="mb-3">Punya pertanyaan? Cek FAQ ini dulu</h1>
        <p class="text-muted">Di sini kamu bisa temukan pertanyaan dari pertanyaan yang sering diajukan.<br>Lebih enak, nggak perlu nunggu lama.</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="accordion" id="faqAccordion">
              <?php if (count($faqs) > 0): ?>
                <?php foreach ($faqs as $index => $faq): ?>
                  <div class="accordion-item border-0 mb-3 shadow-sm" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <h2 class="accordion-header">
                      <button class="accordion-button <?php echo $index > 0 ? 'collapsed' : ''; ?> fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?php echo $faq['id']; ?>">
                        <?php echo htmlspecialchars($faq['question']); ?>
                      </button>
                    </h2>
                    <div id="faq<?php echo $faq['id']; ?>" class="accordion-collapse collapse <?php echo $index == 0 ? 'show' : ''; ?>" data-bs-parent="#faqAccordion">
                      <div class="accordion-body">
                        <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div class="accordion-item border-0 mb-3 shadow-sm">
                  <h2 class="accordion-header">
                    <button class="accordion-button fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                      Bagaimana cara mendaftar di platform ini?
                    </button>
                  </h2>
                  <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                      Cukup klik tombol "Daftar" di pojok kanan atas, isi data yang tersedia, dan konfirmasi email kamu. Setelah itu, kamu bisa langsung login dan memulai belajar!
                    </div>
                  </div>
                </div>

                <div class="accordion-item border-0 mb-3 shadow-sm">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                      Apakah layanan ini berbayar?
                    </button>
                  </h2>
                  <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                      Kami menyediakan kursus gratis dan berbayar. Versi gratis punya akses terbatas, sementara versi berbayar memberi kamu semua fitur premium tanpa batas.
                    </div>
                  </div>
                </div>

                <div class="accordion-item border-0 mb-3 shadow-sm">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                      Bagaimana cara menghubungi tim support?
                    </button>
                  </h2>
                  <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                      Kamu bisa menghubungi lewat email di support@wahanaedu.com, atau langsung kirim email ke admin@wahanaedu.com. Kami balas dalam waktu 24 jam.
                    </div>
                  </div>
                </div>

                <div class="accordion-item border-0 mb-3 shadow-sm">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                      Ac odio tempor orci dapibus. Aliquam eleifend mi in nulla?
                    </button>
                  </h2>
                  <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                      Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.
                    </div>
                  </div>
                </div>

                <div class="accordion-item border-0 mb-3 shadow-sm">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                      Tempus quam pellentesque nec nam aliquam sem et tortor consequat?
                    </button>
                  </h2>
                  <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                      Molestie a iaculis at erat pellentesque adipiscing commodo. Dignissim suspendisse in est ante in. Nunc vel risus commodo viverra maecenas accumsan. Sit amet nisl suscipit adipiscing bibendum est. Purus gravida quis blandit turpis cursus in
                    </div>
                  </div>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section bg-primary text-white">
      <div class="container text-center" data-aos="fade-up">
        <h2 class="mb-3">Call To Action</h2>
        <p class="mb-4">Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in<br>culpa qui officia deserunt mollit anim id est laborum.</p>
        <a href="katalog.php" class="btn btn-outline-light btn-lg rounded-pill px-4">Call To Action</a>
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
