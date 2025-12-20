<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['search']) ? $_GET['search'] : null;

$courses = getAllCourses($conn, $category_id, $search);
$categories = getAllCategories($conn);
$popularCourses = getPopularCourses($conn, 3);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Katalog Kursus - Wahana Edukasi</title>
  <meta name="description" content="Temukan kursus impianmu dari berbagai kategori">
  <meta name="keywords" content="katalog kursus, kursus online, pembelajaran digital">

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
          <li><a href="katalog.php" class="active">Katalog</a></li>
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
        <h1 class="mb-3">Temukan Kursus Impianmu</h1>
        <p class="text-muted">Jelajahi berbagai pilihan kursus untuk meningkatkan keterampilan dan karier Anda</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="row">
          <div class="col-lg-3">
            <div class="card border-0 shadow-sm mb-4">
              <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0">Kelas Terbaru</h5>
                <p class="text-muted small mb-0">Kami menyediakan kelas dengan materi yang selalu sesuai kebutuhan industri</p>
              </div>
              <div class="card-body">
                <h6 class="mb-3">Filter Kategori</h6>
                <div class="list-group list-group-flush">
                  <a href="katalog.php" class="list-group-item list-group-item-action border-0 <?php echo !$category_id ? 'active' : ''; ?>">
                    All Category
                  </a>
                  <?php foreach ($categories as $cat): ?>
                    <a href="katalog.php?category=<?php echo $cat['id']; ?>" class="list-group-item list-group-item-action border-0 <?php echo $category_id == $cat['id'] ? 'active' : ''; ?>">
                      <?php echo htmlspecialchars($cat['name']); ?>
                    </a>
                  <?php endforeach; ?>
                </div>
                <div class="mt-4">
                  <a href="katalog.php" class="btn btn-outline-primary w-100 rounded-pill">Tampilkan Semua</a> <br>
                  <!-- <a href="https://edukasi.wahanamediadigital.com/courses" class="btn btn-outline-primary w-100 rounded-pill">Pergi ke Website Asli</a> -->
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-9">
            <div class="mb-4">
              <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Pelajari Lebih Dalam Tentang</h4>
                <form action="katalog.php" method="get" class="d-flex gap-2">
                  <input type="text" name="search" class="form-control" placeholder="Cari judul kursus..." value="<?php echo htmlspecialchars($search ?? ''); ?>" style="min-width: 250px;">
                  <button type="submit" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-search"></i>
                  </button>
                </form>
              </div>
            </div>

            <div class="row g-4">
              <?php if (count($courses) > 0): ?>
                <?php foreach ($courses as $course): ?>
                  <?php $features = getCourseFeatures($conn, $course['id']); ?>
                  <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="card h-100 border-0 shadow-sm hover-lift">
                      <div class="position-relative">
                        <img src="assets/img/hero-img.png" class="card-img-top" alt="<?php echo htmlspecialchars($course['title']); ?>" style="height: 200px; object-fit: cover;">
                        <div class="position-absolute top-0 start-0 m-3">
                          <span class="badge bg-primary"><?php echo htmlspecialchars($course['category_name']); ?></span>
                        </div>
                      </div>
                      <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h5>
                        <p class="text-muted small"><?php echo htmlspecialchars($course['instructor']); ?></p>
                        
                        <div class="mb-2">
                          <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-fill text-warning"></i>
                          <i class="bi bi-star-half text-warning"></i>
                          <span class="text-muted small ms-1">(<?php echo $course['duration']; ?>)</span>
                        </div>
                        
                        <div class="mt-auto">
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="text-primary mb-0"><?php echo formatRupiah($course['price']); ?></h5>
                          </div>
                          <a href="course-detail.php?id=<?php echo $course['id']; ?>" class="btn btn-primary w-100 rounded-pill">
                            Detail Kursus →
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div class="col-12 text-center py-5">
                  <i class="bi bi-inbox fs-1 text-muted"></i>
                  <p class="text-muted mt-3">Tidak ada kursus yang ditemukan</p>
                </div>
              <?php endif; ?>
            </div>

            <div class="mt-5">
              <nav>
                <ul class="pagination justify-content-center">
                  <li class="page-item disabled">
                    <a class="page-link rounded-pill me-2" href="#" tabindex="-1">← Previous</a>
                  </li>
                  <li class="page-item active"><a class="page-link rounded-circle mx-1" href="#">1</a></li>
                  <li class="page-item">
                    <a class="page-link rounded-pill ms-2" href="#">Next →</a>
                  </li>
                </ul>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section light-background">
      <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
          <h2 class="mb-3">Kursus yang Sering Dibeli</h2>
          <p class="text-muted">Kursus-kursus ini populer dan direkomendasi oleh banyak peserta</p>
        </div>

        <div class="row g-4">
          <?php foreach ($popularCourses as $course): ?>
            <?php $features = getCourseFeatures($conn, $course['id']); ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up">
              <div class="card h-100 border-0 shadow-sm">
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
