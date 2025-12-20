<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$popularCourses = getPopularCourses($conn, 3);
$testimonials = getTestimonials($conn, 2);
$allCategories = getAllCategories($conn);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Wahana Edukasi - Platform Kursus Online Terbaik di Indonesia</title>
  <meta name="description" content="Platform pembelajaran digital untuk meningkatkan keterampilan Anda dengan materi berkualitas">
  <meta name="keywords" content="kursus online, pembelajaran digital, edukasi, kursus programming, kursus desain">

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

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <a href="index.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <h1 class="sitename">Wahana Edukasi</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php" class="active">Beranda</a></li>
          <li><a href="tentang-kami.php">Tentang Kami</a></li>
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

    <section id="hero" class="hero section">
      <div class="container d-flex flex-column justify-content-center align-items-center text-center position-relative" data-aos="zoom-out">
        <div class="badge bg-primary text-white mb-3 p-2 rounded-pill">
          <i class="bi bi-check-circle me-1"></i> Rekam untuk keberhasilan kamu
        </div>
        <h1>Raih Impian<br>Kembangkan Potensi<br><span>Bersama Kami</span></h1>
        <p>Kami hadir untuk membantu kamu belajar dengan cara yang mudah dan menyenangkan.<br>Materi lengkap, pembimbing berpengalaman, dan dukungan penuh untuk membuat kamu semakin percaya diri.</p>
        <div class="d-flex gap-3">
          <a href="katalog.php" class="btn btn-primary btn-lg rounded-pill px-4">Mulai</a>
          <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="glightbox btn btn-outline-primary btn-lg rounded-pill px-4 d-flex align-items-center gap-2">
            <i class="bi bi-play-circle"></i><span>Lihat Video</span>
          </a>
        </div>
        <img src="assets/img/hero-img.png" class="img-fluid animated mt-4" alt="Hero Image" style="max-width: 600px;">
      </div>
    </section>

    <section id="tentang-kami" class="about section light-background">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6" data-aos="fade-right">
            <div class="badge bg-primary text-white mb-3 p-2">TENTANG KAMI</div>
            <h2 class="mb-4">Belajar Tanpa Batas untuk Masa Depan<br>Lebih Baik</h2>
            <p class="text-muted mb-4">Kami hadir dengan platform pembelajaran digital yang mudah dan menyenangkan, dirancang khusus untuk membantu Anda menguasai berbagai keterampilan dengan materi berkualitas dan pembimbing berpengalaman serta dukungan penuh untuk meraih kesuksesan.</p>
            
            <div class="row g-3 mb-4">
              <div class="col-6">
                <div class="d-flex align-items-center gap-2">
                  <i class="bi bi-check-circle-fill text-primary fs-5"></i>
                  <span>Materi mudah dipahami</span>
                </div>
              </div>
              <div class="col-6">
                <div class="d-flex align-items-center gap-2">
                  <i class="bi bi-check-circle-fill text-primary fs-5"></i>
                  <span>Akses seumur hidup</span>
                </div>
              </div>
              <div class="col-6">
                <div class="d-flex align-items-center gap-2">
                  <i class="bi bi-check-circle-fill text-primary fs-5"></i>
                  <span>Belajar kapan saja</span>
                </div>
              </div>
              <div class="col-6">
                <div class="d-flex align-items-center gap-2">
                  <i class="bi bi-check-circle-fill text-primary fs-5"></i>
                  <span>Komunitas diskusi</span>
                </div>
              </div>
              <div class="col-6">
                <div class="d-flex align-items-center gap-2">
                  <i class="bi bi-check-circle-fill text-primary fs-5"></i>
                  <span>Sertifikat resmi</span>
                </div>
              </div>
            </div>

            <div class="d-flex align-items-center gap-3 mb-3">
              <img src="assets/img/team/team-1.jpg" alt="Instructor" class="rounded-circle" style="width: 60px; height: 60px; object-fit: cover;">
              <div>
                <div class="fw-bold">Hanya Satu Hargai Kamu!</div>
                <div class="text-muted small">info@wahanaedu.com</div>
              </div>
            </div>

            <div class="d-flex gap-3">
              <div>
                <i class="bi bi-telephone-fill text-primary"></i>
                <span class="ms-2">+62123-456-789</span>
              </div>
            </div>
          </div>

          <div class="col-lg-6" data-aos="fade-left">
            <div class="position-relative">
              <img src="assets/img/hero-img.png" class="img-fluid rounded" alt="About Image">
              <div class="position-absolute bottom-0 end-0 bg-primary text-white p-4 rounded shadow" style="margin: 20px;">
                <h3 class="mb-0">3+</h3>
                <p class="mb-0 small">Tahun<br>Pengalaman</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="kenali-lebih-dekat" class="section bg-primary text-white">
      <div class="container text-center" data-aos="fade-up">
        <h2 class="mb-3">Kenali Lebih Dekat Wahana Edukasi</h2>
        <p class="mb-4">Platform terpercaya kami menawarkan ribuan pelatih dan pengajar berpengalaman dalam industri yang<br>berdedikasi dan menyediakan konten berkualitas.</p>
        <a href="tentang-kami.php" class="btn btn-outline-light btn-lg rounded-pill px-4">Tentang Kami</a>
      </div>
    </section>

    <section id="layanan-kami" class="services section">
      <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
          <h2 class="mb-3">Layanan Kami</h2>
          <p class="text-muted">Kami memberikan pelayanan terbaik untuk semua yang ingin mengasah kemampuan dengan memberdayakan individu</p>
        </div>

        <div class="row g-4">
          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100 border-0 shadow-sm text-center p-4 hover-lift">
              <div class="icon-box bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-people fs-2 text-primary"></i>
              </div>
              <h5 class="mb-3">Pelatihan Interaktif</h5>
              <p class="text-muted small mb-0">Belajar lebih seru dan fokus dengan pembelajaran yang gampang dipahami</p>
              <a href="#" class="btn btn-link text-primary text-decoration-none mt-2">Selengkapnya →</a>
            </div>
          </div>

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="card h-100 border-0 shadow-sm text-center p-4 hover-lift">
              <div class="icon-box bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-journal-bookmark fs-2 text-primary"></i>
              </div>
              <h5 class="mb-3">Kelas Beragam</h5>
              <p class="text-muted small mb-0">Kursus berbagai kelas dengan materi lengkap dan praktis</p>
              <a href="#" class="btn btn-link text-primary text-decoration-none mt-2">Selengkapnya →</a>
            </div>
          </div>

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="card h-100 border-0 shadow-sm text-center p-4 hover-lift">
              <div class="icon-box bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-laptop fs-2 text-primary"></i>
              </div>
              <h5 class="mb-3">Materi Up-to-Date</h5>
              <p class="text-muted small mb-0">Kami terus update materi untuk selalu sejalan dengan kebutuhan industri</p>
              <a href="#" class="btn btn-link text-primary text-decoration-none mt-2">Selengkapnya →</a>
            </div>
          </div>

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="card h-100 border-0 shadow-sm text-center p-4 hover-lift">
              <div class="icon-box bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                <i class="bi bi-award fs-2 text-primary"></i>
              </div>
              <h5 class="mb-3">Evaluasi & Sertifikat</h5>
              <p class="text-muted small mb-0">Dapatkan evaluasi pembelajaran dan sertifikat setelah berhasil menyelesaikan kursus</p>
              <a href="#" class="btn btn-link text-primary text-decoration-none mt-2">Read More →</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="kursus-populer" class="pricing section light-background">
      <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
          <h2 class="mb-3">Kursus yang Sering Dibeli</h2>
          <p class="text-muted">Kursus-kursus ini populer dan direkomendasi oleh banyak peserta</p>
        </div>

        <div class="row g-4">
          <?php if (count($popularCourses) > 0): ?>
            <?php foreach ($popularCourses as $course): ?>
              <?php $features = getCourseFeatures($conn, $course['id']); ?>
              <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm <?php echo $course['id'] == 1 ? 'border-primary border-2' : ''; ?>">
                  <?php if ($course['id'] == 1): ?>
                    <div class="badge bg-primary position-absolute top-0 start-50 translate-middle-x mt-3 px-3 py-2">Paling Popular</div>
                  <?php endif; ?>
                  
                  <div class="card-header bg-white border-0 text-center pt-4 pb-3">
                    <div class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 py-2">
                      <?php
                        $cat_query = $conn->prepare("SELECT name FROM categories WHERE id = ?");
                        $cat_query->execute([$course['category_id']]);
                        $cat = $cat_query->fetch();
                        echo $cat ? $cat['name'] : 'Kategori';
                      ?>
                    </div>
                    <h4 class="mb-3"><?php echo htmlspecialchars($course['title']); ?></h4>
                    <div class="price">
                      <h2 class="text-primary mb-0"><?php echo formatRupiah($course['price']); ?></h2>
                    </div>
                  </div>
                  
                  <div class="card-body">
                    <p class="text-muted small mb-4"><?php echo htmlspecialchars(substr($course['description'], 0, 100)); ?>...</p>
                    
                    <div class="mb-3">
                      <h6 class="fw-bold mb-3">Dilengkapi:</h6>
                      <ul class="list-unstyled">
                        <?php foreach ($features as $feature): ?>
                          <li class="mb-2">
                            <i class="bi <?php echo htmlspecialchars($feature['icon']); ?> text-primary me-2"></i>
                            <span><?php echo htmlspecialchars($feature['feature_text']); ?></span>
                          </li>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                    
                    <a href="course-detail.php?id=<?php echo $course['id']; ?>" class="btn btn-primary w-100 rounded-pill">
                      Detail Kursus →
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12 text-center">
              <p class="text-muted">Belum ada kursus populer tersedia</p>
            </div>
          <?php endif; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
          <a href="katalog.php" class="btn btn-outline-primary btn-lg rounded-pill px-5">Lihat Semua Kursus</a>
        </div>
      </div>
    </section>

    <section id="cta" class="section bg-primary text-white">
      <div class="container text-center" data-aos="fade-up">
        <h2 class="mb-3">Cari Kursus Lainnya?</h2>
        <p class="mb-4">Jelajahi berbagai pilihan kursus lainnya tersedia untuk semua tingkat keahlian. Baik Anda ingin menguasai hal baru atau<br>tingkatkan skill yang ada, kami hadir untuk mendukung perjalanan belajar Anda!</p>
        <a href="katalog.php" class="btn btn-outline-light btn-lg rounded-pill px-4">Lihat Semua Kursus</a>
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
            <?php foreach ($testimonials as $testimonial): ?>
              <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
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

        <div class="text-center mt-5" data-aos="fade-up">
          <a href="tentang-kami.php#testimonials" class="btn btn-outline-primary btn-lg rounded-pill px-4">Lihat Semua Testimoni</a>
        </div>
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

  <a href="https://wa.me/" class="whatsapp-button position-fixed bottom-0 end-0 m-4 btn btn-success rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; z-index: 1000;">
    <i class="bi bi-whatsapp fs-3"></i>
  </a>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <script src="assets/js/main.js"></script>

</body>

</html>