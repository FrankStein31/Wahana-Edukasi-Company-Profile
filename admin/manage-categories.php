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
            $name = trim($_POST['name']);
            $description = trim($_POST['description']);
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
            
            $sql = "INSERT INTO categories (name, slug, description) VALUES (:name, :slug, :description)";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':name', $name);
            $stmt->bindValue(':slug', $slug);
            $stmt->bindValue(':description', $description);
            
            if ($stmt->execute()) {
                $success_message = 'Kategori berhasil ditambahkan!';
            } else {
                $error_message = 'Gagal menambahkan kategori.';
            }
        } elseif ($_POST['action'] === 'edit') {
            $id = (int)$_POST['id'];
            $name = trim($_POST['name']);
            $description = trim($_POST['description']);
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
            
            $sql = "UPDATE categories SET name = :name, slug = :slug, description = :description WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':name', $name);
            $stmt->bindValue(':slug', $slug);
            $stmt->bindValue(':description', $description);
            
            if ($stmt->execute()) {
                $success_message = 'Kategori berhasil diperbarui!';
            } else {
                $error_message = 'Gagal memperbarui kategori.';
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = (int)$_POST['id'];
            
            $check = $conn->prepare("SELECT COUNT(*) FROM courses WHERE category_id = :id");
            $check->bindValue(':id', $id, PDO::PARAM_INT);
            $check->execute();
            $course_count = $check->fetchColumn();
            
            if ($course_count > 0) {
                $error_message = "Tidak dapat menghapus kategori karena masih ada {$course_count} kursus yang terkait.";
            } else {
                $sql = "DELETE FROM categories WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                
                if ($stmt->execute()) {
                    $success_message = 'Kategori berhasil dihapus!';
                } else {
                    $error_message = 'Gagal menghapus kategori.';
                }
            }
        }
    }
}

$categories = $conn->query("SELECT c.*, COUNT(co.id) as course_count FROM categories c LEFT JOIN courses co ON c.id = co.category_id GROUP BY c.id ORDER BY c.name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Kelola Kategori - Wahana Edukasi</title>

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
      <a class="nav-link active" href="manage-categories.php">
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
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Kelola Kategori</h2>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-circle"></i> Tambah Kategori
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
                <th>Nama Kategori</th>
                <th>Slug</th>
                <th>Deskripsi</th>
                <th>Jumlah Kursus</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($categories as $category): ?>
              <tr>
                <td><?php echo $category['id']; ?></td>
                <td><?php echo htmlspecialchars($category['name']); ?></td>
                <td><code><?php echo htmlspecialchars($category['slug']); ?></code></td>
                <td><?php echo htmlspecialchars($category['description']); ?></td>
                <td>
                  <span class="badge bg-info"><?php echo $category['course_count']; ?> kursus</span>
                </td>
                <td>
                  <button class="btn btn-sm btn-warning btn-action" onclick="editCategory(<?php echo htmlspecialchars(json_encode($category)); ?>)">
                    <i class="bi bi-pencil"></i> Edit
                  </button>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                    <button type="submit" class="btn btn-sm btn-danger btn-action" <?php echo $category['course_count'] > 0 ? 'disabled' : ''; ?>>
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
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST">
          <div class="modal-header">
            <h5 class="modal-title">Tambah Kategori</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="action" value="add">
            
            <div class="mb-3">
              <label class="form-label">Nama Kategori</label>
              <input type="text" class="form-control" name="name" required>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Deskripsi</label>
              <textarea class="form-control" name="description" rows="3" required></textarea>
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
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST">
          <div class="modal-header">
            <h5 class="modal-title">Edit Kategori</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="mb-3">
              <label class="form-label">Nama Kategori</label>
              <input type="text" class="form-control" name="name" id="edit_name" required>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Deskripsi</label>
              <textarea class="form-control" name="description" id="edit_description" rows="3" required></textarea>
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

  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
    function editCategory(category) {
      document.getElementById('edit_id').value = category.id;
      document.getElementById('edit_name').value = category.name;
      document.getElementById('edit_description').value = category.description;
      
      var editModal = new bootstrap.Modal(document.getElementById('editModal'));
      editModal.show();
    }
  </script>

</body>
</html>
