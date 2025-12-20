<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$course = getCourseById($conn, $course_id);

if (!$course) {
    header('Location: katalog.php');
    exit;
}

$features = getCourseFeatures($conn, $course_id);

$sql = "SELECT cm.*, c.title as course_title FROM course_modules cm 
        LEFT JOIN courses c ON cm.course_id = c.id 
        WHERE cm.course_id = :course_id 
        ORDER BY cm.order_position, cm.created_at";
$stmt = $conn->prepare($sql);
$stmt->bindValue(':course_id', $course_id, PDO::PARAM_INT);
$stmt->execute();
$modules = $stmt->fetchAll();

$sql = "SELECT r.*, u.name as user_name FROM reviews r 
        LEFT JOIN users u ON r.user_id = u.id 
        WHERE r.course_id = :course_id AND r.status = 'approved' 
        ORDER BY r.created_at DESC LIMIT 5";
$stmt = $conn->prepare($sql);
$stmt->bindValue(':course_id', $course_id, PDO::PARAM_INT);
$stmt->execute();
$reviews = $stmt->fetchAll();

$relatedCourses = getAllCourses($conn, $course['category_id']);
$relatedCourses = array_filter($relatedCourses, function($c) use ($course_id) {
    return $c['id'] != $course_id;
});
$relatedCourses = array_slice($relatedCourses, 0, 3);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?php echo htmlspecialchars($course['title']); ?> - Wahana Edukasi</title>
  <meta name="description" content="<?php echo htmlspecialchars($course['description']); ?>">
  <meta name="keywords" content="kursus online, <?php echo htmlspecialchars($course['title']); ?>">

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

    <section class="page-title bg-light py-3">
      <div class="container">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="katalog.php">Katalog</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($course['title']); ?></li>
          </ol>
        </nav>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="row">
          <div class="col-lg-8">
            <h1 class="mb-3"><?php echo htmlspecialchars($course['title']); ?></h1>
            <div class="mb-3">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-half text-warning"></i>
              <span class="text-muted ms-2">(2 ulasan)</span>
            </div>

            <div class="mb-4">
              <h5 class="mb-3">Tentang Kursus Ini</h5>
              <p class="text-muted"><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
            </div>

            <div class="mb-4">
              <h5 class="mb-3">Materi yang Akan Kamu Pelajari</h5>
              <div class="accordion" id="moduleAccordion">
                <?php if (count($modules) > 0): ?>
                  <?php foreach ($modules as $index => $module): ?>
                    <div class="accordion-item border-0 mb-2 shadow-sm">
                      <h2 class="accordion-header">
                        <button class="accordion-button <?php echo $index > 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $module['id']; ?>">
                          <i class="bi bi-folder2-open me-2"></i>
                          <?php echo htmlspecialchars($module['title']); ?>
                        </button>
                      </h2>
                      <div id="collapse<?php echo $module['id']; ?>" class="accordion-collapse collapse <?php echo $index == 0 ? 'show' : ''; ?>" data-bs-parent="#moduleAccordion">
                        <div class="accordion-body">
                          <?php
                          $sql_lessons = "SELECT * FROM lessons WHERE module_id = :module_id ORDER BY order_position";
                          $stmt_lessons = $conn->prepare($sql_lessons);
                          $stmt_lessons->bindValue(':module_id', $module['id'], PDO::PARAM_INT);
                          $stmt_lessons->execute();
                          $lessons = $stmt_lessons->fetchAll();
                          ?>
                          <?php if (count($lessons) > 0): ?>
                            <ul class="list-unstyled mb-0">
                              <?php foreach ($lessons as $lesson): ?>
                                <li class="mb-2">
                                  <i class="bi bi-play-circle text-primary me-2"></i>
                                  <?php echo htmlspecialchars($lesson['title']); ?>
                                </li>
                              <?php endforeach; ?>
                            </ul>
                          <?php else: ?>
                            <p class="text-muted mb-0">Belum ada materi pelajaran</p>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Modul pembelajaran akan segera tersedia
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <div class="mb-4">
              <h5 class="mb-3">Ulasan dari Siswa</h5>
              <?php if (count($reviews) > 0): ?>
                <?php foreach ($reviews as $review): ?>
                  <div class="card border-0 shadow-sm mb-3 p-3">
                    <div class="d-flex align-items-start">
                      <div class="me-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                          <?php echo strtoupper(substr($review['user_name'] ?? 'U', 0, 1)); ?>
                        </div>
                      </div>
                      <div class="flex-grow-1">
                        <h6 class="mb-1"><?php echo htmlspecialchars($review['user_name'] ?? 'User'); ?></h6>
                        <div class="mb-2">
                          <?php for ($i = 0; $i < 5; $i++): ?>
                            <i class="bi bi-star-fill <?php echo $i < $review['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                          <?php endfor; ?>
                          <span class="text-muted small ms-2"><?php echo date('d M Y', strtotime($review['created_at'])); ?></span>
                        </div>
                        <p class="text-muted mb-0"><?php echo htmlspecialchars($review['comment']); ?></p>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div class="alert alert-info">
                  <i class="bi bi-info-circle me-2"></i>
                  Jadilah yang pertama memberikan ulasan untuk kursus ini!
                </div>
              <?php endif; ?>
            </div>

            <div class="mb-4">
              <h5 class="mb-3">Kursus Lain di Kategori Ini</h5>
              <div class="row g-3">
                <?php foreach ($relatedCourses as $related): ?>
                  <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                      <img src="assets/img/hero-img.png" class="card-img-top" alt="<?php echo htmlspecialchars($related['title']); ?>" style="height: 150px; object-fit: cover;">
                      <div class="card-body">
                        <div class="badge bg-warning text-dark mb-2"><?php echo htmlspecialchars($related['category_name']); ?></div>
                        <h6 class="card-title"><?php echo htmlspecialchars($related['title']); ?></h6>
                        <p class="text-muted small"><?php echo htmlspecialchars($related['instructor']); ?></p>
                        <h6 class="text-primary"><?php echo formatRupiah($related['price']); ?></h6>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
              <div class="card-body p-4">
                <div class="text-center mb-4">
                  <h2 class="text-primary mb-0">Harga</h2>
                  <h2 class="mb-0"><?php echo formatRupiah($course['price']); ?></h2>
                </div>

                <a href="#" class="btn btn-primary w-100 rounded-pill mb-3">Login untuk Mendaftar</a>
                <p class="text-center text-muted small mb-0">atau daftar akun</p>

                <hr class="my-4">

                <h6 class="mb-3">Instruktur</h6>
                <div class="d-flex align-items-center mb-4">
                  <img src="assets/img/team/team-1.jpg" alt="Instructor" class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;">
                  <div>
                    <h6 class="mb-0"><?php echo htmlspecialchars($course['instructor']); ?></h6>
                  </div>
                </div>

                <h6 class="mb-3">Kategori</h6>
                <div class="mb-4">
                  <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                    <?php echo htmlspecialchars($course['category_name']); ?>
                  </span>
                </div>

                <h6 class="mb-3">Detail Kursus</h6>
                <ul class="list-unstyled">
                  <?php foreach ($features as $feature): ?>
                    <li class="mb-2">
                      <i class="bi <?php echo htmlspecialchars($feature['icon']); ?> text-primary me-2"></i>
                      <span><?php echo htmlspecialchars($feature['feature_text']); ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
          </div>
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
