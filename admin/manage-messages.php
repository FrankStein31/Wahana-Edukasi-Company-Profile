<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "UPDATE contact_messages SET status = 'read' WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}

if (isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    $sql = "DELETE FROM contact_messages WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    header('Location: manage-messages.php');
    exit;
}

$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Kelola Pesan - Admin Wahana Edukasi</title>

  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: #f8f9fa;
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
  </style>
</head>

<body>

  <div class="sidebar">
    <div class="px-3 mb-4">
      <h4 class="mb-0">Wahana Edukasi</h4>
      <small>Admin Panel</small>
    </div>
    
    <nav class="nav flex-column">
      <a class="nav-link" href="dashboard.php">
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
      <a class="nav-link active" href="manage-messages.php">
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
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Kelola Pesan Kontak</h2>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <?php if (count($messages) > 0): ?>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Email</th>
                  <th>Subject</th>
                  <th>Pesan</th>
                  <th>Status</th>
                  <th>Tanggal</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($messages as $index => $message): ?>
                  <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo htmlspecialchars($message['name']); ?></td>
                    <td><?php echo htmlspecialchars($message['email']); ?></td>
                    <td><?php echo htmlspecialchars(substr($message['subject'], 0, 30)); ?></td>
                    <td><?php echo htmlspecialchars(substr($message['message'], 0, 50)); ?>...</td>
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
                      <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $message['id']; ?>">
                        <i class="bi bi-eye"></i>
                      </button>
                      <form method="post" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus pesan ini?');">
                        <input type="hidden" name="delete_id" value="<?php echo $message['id']; ?>">
                        <button type="submit" class="btn btn-sm btn-danger">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </td>
                  </tr>

                  <div class="modal fade" id="viewModal<?php echo $message['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">Detail Pesan</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                          <div class="mb-3">
                            <strong>Nama:</strong> <?php echo htmlspecialchars($message['name']); ?>
                          </div>
                          <div class="mb-3">
                            <strong>Email:</strong> <?php echo htmlspecialchars($message['email']); ?>
                          </div>
                          <div class="mb-3">
                            <strong>Subject:</strong> <?php echo htmlspecialchars($message['subject']); ?>
                          </div>
                          <div class="mb-3">
                            <strong>Pesan:</strong><br>
                            <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                          </div>
                          <div class="mb-3">
                            <strong>Tanggal:</strong> <?php echo date('d M Y H:i:s', strtotime($message['created_at'])); ?>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>" class="btn btn-primary">
                            <i class="bi bi-reply me-2"></i>Balas via Email
                          </a>
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </tbody>
            </table>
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

  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>
