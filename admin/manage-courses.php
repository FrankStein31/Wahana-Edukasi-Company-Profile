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
            $title = trim($_POST['title']);
            $category_id = (int)$_POST['category_id'];
            $description = trim($_POST['description']);
            $price = (float)$_POST['price'];
            $duration = trim($_POST['duration']);
            $level = trim($_POST['level']);
            $instructor = trim($_POST['instructor']);
            $is_popular = isset($_POST['is_popular']) ? 1 : 0;
            $status = $_POST['status'];
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
            
            $sql = "INSERT INTO courses (category_id, title, slug, description, price, duration, level, instructor, is_popular, status) 
                    VALUES (:category_id, :title, :slug, :description, :price, :duration, :level, :instructor, :is_popular, :status)";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':category_id', $category_id, PDO::PARAM_INT);
            $stmt->bindValue(':title', $title);
            $stmt->bindValue(':slug', $slug);
            $stmt->bindValue(':description', $description);
            $stmt->bindValue(':price', $price);
            $stmt->bindValue(':duration', $duration);
            $stmt->bindValue(':level', $level);
            $stmt->bindValue(':instructor', $instructor);
            $stmt->bindValue(':is_popular', $is_popular, PDO::PARAM_INT);
            $stmt->bindValue(':status', $status);
            
            if ($stmt->execute()) {
                $success_message = 'Kursus berhasil ditambahkan!';
            } else {
                $error_message = 'Gagal menambahkan kursus.';
            }
        } elseif ($_POST['action'] === 'edit') {
            $id = (int)$_POST['id'];
            $title = trim($_POST['title']);
            $category_id = (int)$_POST['category_id'];
            $description = trim($_POST['description']);
            $price = (float)$_POST['price'];
            $duration = trim($_POST['duration']);
            $level = trim($_POST['level']);
            $instructor = trim($_POST['instructor']);
            $is_popular = isset($_POST['is_popular']) ? 1 : 0;
            $status = $_POST['status'];
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
            
            $sql = "UPDATE courses SET category_id = :category_id, title = :title, slug = :slug, description = :description, 
                    price = :price, duration = :duration, level = :level, instructor = :instructor, is_popular = :is_popular, status = :status 
                    WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':category_id', $category_id, PDO::PARAM_INT);
            $stmt->bindValue(':title', $title);
            $stmt->bindValue(':slug', $slug);
            $stmt->bindValue(':description', $description);
            $stmt->bindValue(':price', $price);
            $stmt->bindValue(':duration', $duration);
            $stmt->bindValue(':level', $level);
            $stmt->bindValue(':instructor', $instructor);
            $stmt->bindValue(':is_popular', $is_popular, PDO::PARAM_INT);
            $stmt->bindValue(':status', $status);
            
            if ($stmt->execute()) {
                $success_message = 'Kursus berhasil diperbarui!';
            } else {
                $error_message = 'Gagal memperbarui kursus.';
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = (int)$_POST['id'];
            $sql = "DELETE FROM courses WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                $success_message = 'Kursus berhasil dihapus!';
            } else {
                $error_message = 'Gagal menghapus kursus.';
            }
        }
    }
}

$courses = $conn->query("SELECT c.*, cat.name as category_name FROM courses c LEFT JOIN categories cat ON c.category_id = cat.id ORDER BY c.created_at DESC")->fetchAll();
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Kelola Kursus - Wahana Edukasi</title>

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
      <a class="nav-link active" href="manage-courses.php">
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
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Kelola Kursus</h2>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-circle"></i> Tambah Kursus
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
                <th>Judul</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Level</th>
                <th>Instruktur</th>
                <th>Populer</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($courses as $course): ?>
              <tr>
                <td><?php echo $course['id']; ?></td>
                <td><?php echo htmlspecialchars($course['title']); ?></td>
                <td><?php echo htmlspecialchars($course['category_name']); ?></td>
                <td>Rp <?php echo number_format($course['price'], 0, ',', '.'); ?></td>
                <td><?php echo htmlspecialchars($course['level']); ?></td>
                <td><?php echo htmlspecialchars($course['instructor']); ?></td>
                <td>
                  <?php if ($course['is_popular']): ?>
                    <span class="badge bg-warning">Populer</span>
                  <?php else: ?>
                    <span class="badge bg-secondary">Tidak</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($course['status'] === 'active'): ?>
                    <span class="badge bg-success">Aktif</span>
                  <?php else: ?>
                    <span class="badge bg-danger">Nonaktif</span>
                  <?php endif; ?>
                </td>
                <td>
                  <button class="btn btn-sm btn-warning btn-action" onclick="editCourse(<?php echo htmlspecialchars(json_encode($course)); ?>)">
                    <i class="bi bi-pencil"></i> Edit
                  </button>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus kursus ini?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo $course['id']; ?>">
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
            <h5 class="modal-title">Tambah Kursus</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="action" value="add">
            
            <div class="mb-3">
              <label class="form-label">Judul Kursus</label>
              <input type="text" class="form-control" name="title" required>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Kategori</label>
              <select class="form-select" name="category_id" required>
                <option value="">Pilih Kategori</option>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Deskripsi</label>
              <textarea class="form-control" name="description" rows="4" required></textarea>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Harga</label>
                <input type="number" class="form-control" name="price" step="1000" required>
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label">Durasi</label>
                <input type="text" class="form-control" name="duration" placeholder="contoh: 8 Materi" required>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Level</label>
                <select class="form-select" name="level" required>
                  <option value="Beginner">Beginner</option>
                  <option value="Intermediate">Intermediate</option>
                  <option value="Advanced">Advanced</option>
                </select>
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label">Instruktur</label>
                <input type="text" class="form-control" name="instructor" required>
              </div>
            </div>
            
            <div class="mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_popular" id="is_popular">
                <label class="form-check-label" for="is_popular">
                  Tandai sebagai kursus populer
                </label>
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Status</label>
              <select class="form-select" name="status" required>
                <option value="active">Aktif</option>
                <option value="inactive">Nonaktif</option>
              </select>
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
            <h5 class="modal-title">Edit Kursus</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="mb-3">
              <label class="form-label">Judul Kursus</label>
              <input type="text" class="form-control" name="title" id="edit_title" required>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Kategori</label>
              <select class="form-select" name="category_id" id="edit_category_id" required>
                <option value="">Pilih Kategori</option>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Deskripsi</label>
              <textarea class="form-control" name="description" id="edit_description" rows="4" required></textarea>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Harga</label>
                <input type="number" class="form-control" name="price" id="edit_price" step="1000" required>
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label">Durasi</label>
                <input type="text" class="form-control" name="duration" id="edit_duration" required>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Level</label>
                <select class="form-select" name="level" id="edit_level" required>
                  <option value="Beginner">Beginner</option>
                  <option value="Intermediate">Intermediate</option>
                  <option value="Advanced">Advanced</option>
                </select>
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label">Instruktur</label>
                <input type="text" class="form-control" name="instructor" id="edit_instructor" required>
              </div>
            </div>
            
            <div class="mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_popular" id="edit_is_popular">
                <label class="form-check-label" for="edit_is_popular">
                  Tandai sebagai kursus populer
                </label>
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Status</label>
              <select class="form-select" name="status" id="edit_status" required>
                <option value="active">Aktif</option>
                <option value="inactive">Nonaktif</option>
              </select>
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
    function editCourse(course) {
      document.getElementById('edit_id').value = course.id;
      document.getElementById('edit_title').value = course.title;
      document.getElementById('edit_category_id').value = course.category_id;
      document.getElementById('edit_description').value = course.description;
      document.getElementById('edit_price').value = course.price;
      document.getElementById('edit_duration').value = course.duration;
      document.getElementById('edit_level').value = course.level;
      document.getElementById('edit_instructor').value = course.instructor;
      document.getElementById('edit_is_popular').checked = course.is_popular == 1;
      document.getElementById('edit_status').value = course.status;
      
      var editModal = new bootstrap.Modal(document.getElementById('editModal'));
      editModal.show();
    }
  </script>

</body>
</html>
