<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$sql_courses = "SELECT COUNT(*) as total FROM courses WHERE status = 'active'";
$stmt = $conn->query($sql_courses);
$total_courses = $stmt->fetch()['total'];

$sql_categories = "SELECT COUNT(*) as total FROM categories";
$stmt = $conn->query($sql_categories);
$total_categories = $stmt->fetch()['total'];

$sql_messages = "SELECT COUNT(*) as total FROM contact_messages WHERE status = 'unread'";
$stmt = $conn->query($sql_messages);
$total_messages = $stmt->fetch()['total'];

$sql_testimonials = "SELECT COUNT(*) as total FROM testimonials WHERE status = 'active'";
$stmt = $conn->query($sql_testimonials);
$total_testimonials = $stmt->fetch()['total'];

$recent_messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Dashboard Admin - Wahana Edukasi</title>

  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .sidebar {
      min-height: 100vh;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      position: fixed;
      top: 0;
      left: 0;
      width: 250px;
      padding: 20px 0;
    }
    
    .sidebar .nav-link {
      color: rgba(255,255,255,0.8);
      padding: 12px 20px;
      transition: all 0.3s;
    }
    
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      color: white;
      background: rgba(255,255,255,0.1);
    }
    
    .main-content {
      margin-left: 250px;
      padding: 20px;
    }
    
    .stat-card {
      border-radius: 10px;
      border: none;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .navbar-custom {
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
  </style>
</head>

<body>

    <div class="sidebar">
        <div class="px-3 mb-4">
        <h4 class="mb-0">Wahana Edukasi</h4>
        <small>Admin Panel</small>
        </div>
        
        <nav class="nav flex-column">
        <a class="nav-link active" href="dashboard.php">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
        <a class="nav-link" href="manage-courses.php">
            <i class="bi bi-book me-2"></i>Kelola Kursus
        </a>
        <a class="nav-link" href="manage-categories.php">
            <i class="bi bi-folder me-2"></i>Kelola Kategori
        </a>
        <a class="nav-link" href="manage-testimonials.php">
            <i class="bi bi-chat-quote me-2"></i>Kelola Testimoni
        </a>
        <a class="nav-link" href="manage-faqs.php">
            <i class="bi bi-question-circle me-2"></i>Kelola FAQ
        </a>
        <a class="nav-link" href="manage-messages.php">
            <i class="bi bi-envelope me-2"></i>Pesan Kontak
        </a>
        <hr class="text-white">
        <a class="nav-link" href="../index.php" target="_blank">
            <i class="bi bi-globe me-2"></i>Lihat Website
        </a>
        <a class="nav-link" href="logout.php">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
        </a>
        </nav>
    </div>

  <div class="main-content">
    <nav class="navbar navbar-expand navbar-custom mb-4 rounded">
      <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">Dashboard</span>
        <div class="navbar-nav ms-auto">
          <span class="nav-item nav-link">
            <i class="bi bi-person-circle me-2"></i>
            <?php echo htmlspecialchars($_SESSION['admin_name'] ?? $_SESSION['admin_username']); ?>
          </span>
        </div>
      </div>
    </nav>

    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <div class="card stat-card text-white bg-primary">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-1">Total Kursus</h6>
                <h2 class="mb-0"><?php echo $total_courses; ?></h2>
              </div>
              <i class="bi bi-book fs-1"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card stat-card text-white bg-success">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-1">Total Kategori</h6>
                <h2 class="mb-0"><?php echo $total_categories; ?></h2>
              </div>
              <i class="bi bi-folder fs-1"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card stat-card text-white bg-warning">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-1">Pesan Baru</h6>
                <h2 class="mb-0"><?php echo $total_messages; ?></h2>
              </div>
              <i class="bi bi-envelope fs-1"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card stat-card text-white bg-info">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-1">Testimoni Pending</h6>
                <h2 class="mb-0"><?php echo $total_testimonials; ?></h2>
              </div>
              <i class="bi bi-chat-quote fs-1"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-12">
        <div class="card stat-card">
          <div class="card-header bg-white">
            <h5 class="mb-0">Pesan Kontak Terbaru</h5>
          </div>
          <div class="card-body">
            <?php if (count($recent_messages) > 0): ?>
              <div class="table-responsive">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th>Nama</th>
                      <th>Email</th>
                      <th>Subject</th>
                      <th>Status</th>
                      <th>Tanggal</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($recent_messages as $message): ?>
                      <tr>
                        <td><?php echo htmlspecialchars($message['name']); ?></td>
                        <td><?php echo htmlspecialchars($message['email']); ?></td>
                        <td><?php echo htmlspecialchars(substr($message['subject'], 0, 50)); ?></td>
                        <td>
                          <?php if ($message['status'] == 'unread'): ?>
                            <span class="badge bg-warning">Belum Dibaca</span>
                          <?php elseif ($message['status'] == 'read'): ?>
                            <span class="badge bg-info">Sudah Dibaca</span>
                          <?php else: ?>
                            <span class="badge bg-success">Sudah Dibalas</span>
                          <?php endif; ?>
                        </td>
                        <td><?php echo date('d M Y H:i', strtotime($message['created_at'])); ?></td>
                        <td>
                          <a href="manage-messages.php?id=<?php echo $message['id']; ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i>
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <div class="text-center mt-3">
                <a href="manage-messages.php" class="btn btn-outline-primary">Lihat Semua Pesan</a>
              </div>
            <?php else: ?>
              <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2">Belum ada pesan kontak</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>
