<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $question = trim($_POST['question']);
            $answer = trim($_POST['answer']);
            $order_position = (int)$_POST['order_position'];
            $status = $_POST['status'];
            
            $sql = "INSERT INTO faqs (question, answer, order_position, status) VALUES (:question, :answer, :order_position, :status)";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':question', $question);
            $stmt->bindValue(':answer', $answer);
            $stmt->bindValue(':order_position', $order_position, PDO::PARAM_INT);
            $stmt->bindValue(':status', $status);
            
            if ($stmt->execute()) {
                $success_message = 'FAQ berhasil ditambahkan!';
            } else {
                $error_message = 'Gagal menambahkan FAQ.';
            }
        } elseif ($_POST['action'] === 'edit') {
            $id = (int)$_POST['id'];
            $question = trim($_POST['question']);
            $answer = trim($_POST['answer']);
            $order_position = (int)$_POST['order_position'];
            $status = $_POST['status'];
            
            $sql = "UPDATE faqs SET question = :question, answer = :answer, order_position = :order_position, status = :status WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':question', $question);
            $stmt->bindValue(':answer', $answer);
            $stmt->bindValue(':order_position', $order_position, PDO::PARAM_INT);
            $stmt->bindValue(':status', $status);
            
            if ($stmt->execute()) {
                $success_message = 'FAQ berhasil diperbarui!';
            } else {
                $error_message = 'Gagal memperbarui FAQ.';
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = (int)$_POST['id'];
            $sql = "DELETE FROM faqs WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                $success_message = 'FAQ berhasil dihapus!';
            } else {
                $error_message = 'Gagal menghapus FAQ.';
            }
        }
    }
}

$faqs = $conn->query("SELECT * FROM faqs ORDER BY order_position, created_at")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Kelola FAQ - Wahana Edukasi</title>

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
    
    .badge {
      padding: 5px 10px;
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
      <a class="nav-link active" href="manage-faqs.php">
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
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Kelola FAQ</h2>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-circle"></i> Tambah FAQ
      </button>
    </div>

    <?php if ($success_message): ?>
      <div class="alert alert-success alert-dismissible fade show">
        <?php echo $success_message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <?php if ($error_message): ?>
      <div class="alert alert-danger alert-dismissible fade show">
        <?php echo $error_message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>ID</th>
                <th>Urutan</th>
                <th>Pertanyaan</th>
                <th>Jawaban</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($faqs as $faq): ?>
              <tr>
                <td><?php echo $faq['id']; ?></td>
                <td>
                  <span class="badge bg-info"><?php echo $faq['order_position']; ?></span>
                </td>
                <td><?php echo htmlspecialchars($faq['question']); ?></td>
                <td><?php echo substr(htmlspecialchars($faq['answer']), 0, 80) . '...'; ?></td>
                <td>
                  <?php if ($faq['status'] === 'active'): ?>
                    <span class="badge bg-success">Aktif</span>
                  <?php else: ?>
                    <span class="badge bg-danger">Nonaktif</span>
                  <?php endif; ?>
                </td>
                <td>
                  <button class="btn btn-sm btn-info btn-action text-white" onclick="viewFaq(<?php echo htmlspecialchars(json_encode($faq)); ?>)">
                    <i class="bi bi-eye"></i> Lihat
                  </button>
                  <button class="btn btn-sm btn-warning btn-action" onclick="editFaq(<?php echo htmlspecialchars(json_encode($faq)); ?>)">
                    <i class="bi bi-pencil"></i> Edit
                  </button>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus FAQ ini?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo $faq['id']; ?>">
                    <button type="submit" class="btn btn-sm btn-danger btn-action">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form method="POST">
          <div class="modal-header">
            <h5 class="modal-title">Tambah FAQ</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="action" value="add">
            
            <div class="mb-3">
              <label class="form-label">Pertanyaan</label>
              <textarea class="form-control" name="question" rows="2" required></textarea>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Jawaban</label>
              <textarea class="form-control" name="answer" rows="5" required></textarea>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Urutan Tampil</label>
                <input type="number" class="form-control" name="order_position" value="0" required>
                <small class="text-muted">Angka lebih kecil akan tampil lebih dulu</small>
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status" required>
                  <option value="active">Aktif</option>
                  <option value="inactive">Nonaktif</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form method="POST">
          <div class="modal-header">
            <h5 class="modal-title">Edit FAQ</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="mb-3">
              <label class="form-label">Pertanyaan</label>
              <textarea class="form-control" name="question" id="edit_question" rows="2" required></textarea>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Jawaban</label>
              <textarea class="form-control" name="answer" id="edit_answer" rows="5" required></textarea>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Urutan Tampil</label>
                <input type="number" class="form-control" name="order_position" id="edit_order_position" required>
                <small class="text-muted">Angka lebih kecil akan tampil lebih dulu</small>
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status" id="edit_status" required>
                  <option value="active">Aktif</option>
                  <option value="inactive">Nonaktif</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Detail FAQ</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6 class="fw-bold">Pertanyaan:</h6>
          <p id="view_question"></p>
          
          <h6 class="fw-bold mt-3">Jawaban:</h6>
          <p id="view_answer"></p>
          
          <div class="row mt-3">
            <div class="col-md-6">
              <h6 class="fw-bold">Urutan:</h6>
              <p id="view_order"></p>
            </div>
            <div class="col-md-6">
              <h6 class="fw-bold">Status:</h6>
              <p id="view_status"></p>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
    function editFaq(faq) {
      document.getElementById('edit_id').value = faq.id;
      document.getElementById('edit_question').value = faq.question;
      document.getElementById('edit_answer').value = faq.answer;
      document.getElementById('edit_order_position').value = faq.order_position;
      document.getElementById('edit_status').value = faq.status;
      
      var editModal = new bootstrap.Modal(document.getElementById('editModal'));
      editModal.show();
    }
    
    function viewFaq(faq) {
      document.getElementById('view_question').textContent = faq.question;
      document.getElementById('view_answer').textContent = faq.answer;
      document.getElementById('view_order').textContent = faq.order_position;
      document.getElementById('view_status').innerHTML = faq.status === 'active' 
        ? '<span class="badge bg-success">Aktif</span>' 
        : '<span class="badge bg-danger">Nonaktif</span>';
      
      var viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
      viewModal.show();
    }
  </script>

</body>
</html>
