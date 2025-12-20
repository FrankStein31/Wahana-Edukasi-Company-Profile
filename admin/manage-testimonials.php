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
            $role = trim($_POST['role']);
            $company = trim($_POST['company']);
            $testimonial = trim($_POST['testimonial']);
            $rating = (int)$_POST['rating'];
            $status = $_POST['status'];
            
            $image = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $upload_dir = '../uploads/testimonials/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (in_array($file_ext, $allowed)) {
                    $new_filename = 'testimonial_' . time() . '_' . uniqid() . '.' . $file_ext;
                    $upload_path = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        $image = 'uploads/testimonials/' . $new_filename;
                    }
                }
            }
            
            $sql = "INSERT INTO testimonials (name, role, company, testimonial, rating, image, status) 
                    VALUES (:name, :role, :company, :testimonial, :rating, :image, :status)";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':name', $name);
            $stmt->bindValue(':role', $role);
            $stmt->bindValue(':company', $company);
            $stmt->bindValue(':testimonial', $testimonial);
            $stmt->bindValue(':rating', $rating, PDO::PARAM_INT);
            $stmt->bindValue(':image', $image);
            $stmt->bindValue(':status', $status);
            
            if ($stmt->execute()) {
                $success_message = 'Testimoni berhasil ditambahkan!';
            } else {
                $error_message = 'Gagal menambahkan testimoni.';
            }
        } elseif ($_POST['action'] === 'edit') {
            $id = (int)$_POST['id'];
            $name = trim($_POST['name']);
            $role = trim($_POST['role']);
            $company = trim($_POST['company']);
            $testimonial = trim($_POST['testimonial']);
            $rating = (int)$_POST['rating'];
            $status = $_POST['status'];
            
            $get_current = $conn->prepare("SELECT image FROM testimonials WHERE id = :id");
            $get_current->bindValue(':id', $id, PDO::PARAM_INT);
            $get_current->execute();
            $current = $get_current->fetch();
            $image = $current['image'];
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $upload_dir = '../uploads/testimonials/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (in_array($file_ext, $allowed)) {
                    $new_filename = 'testimonial_' . time() . '_' . uniqid() . '.' . $file_ext;
                    $upload_path = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        if ($image && file_exists('../' . $image)) {
                            unlink('../' . $image);
                        }
                        $image = 'uploads/testimonials/' . $new_filename;
                    }
                }
            }
            
            $sql = "UPDATE testimonials SET name = :name, role = :role, company = :company, testimonial = :testimonial, 
                    rating = :rating, image = :image, status = :status WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':name', $name);
            $stmt->bindValue(':role', $role);
            $stmt->bindValue(':company', $company);
            $stmt->bindValue(':testimonial', $testimonial);
            $stmt->bindValue(':rating', $rating, PDO::PARAM_INT);
            $stmt->bindValue(':image', $image);
            $stmt->bindValue(':status', $status);
            
            if ($stmt->execute()) {
                $success_message = 'Testimoni berhasil diperbarui!';
            } else {
                $error_message = 'Gagal memperbarui testimoni.';
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = (int)$_POST['id'];
            
            $get_image = $conn->prepare("SELECT image FROM testimonials WHERE id = :id");
            $get_image->bindValue(':id', $id, PDO::PARAM_INT);
            $get_image->execute();
            $data = $get_image->fetch();
            
            $sql = "DELETE FROM testimonials WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                if ($data['image'] && file_exists('../' . $data['image'])) {
                    unlink('../' . $data['image']);
                }
                $success_message = 'Testimoni berhasil dihapus!';
            } else {
                $error_message = 'Gagal menghapus testimoni.';
            }
        }
    }
}

$testimonials = $conn->query("SELECT * FROM testimonials ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Kelola Testimoni - Wahana Edukasi</title>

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
    
    .testimonial-img {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 50%;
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
      <a class="nav-link active" href="manage-testimonials.php">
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
      <h2>Kelola Testimoni</h2>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-circle"></i> Tambah Testimoni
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
                <th>Foto</th>
                <th>Nama</th>
                <th>Posisi</th>
                <th>Perusahaan</th>
                <th>Testimoni</th>
                <th>Rating</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($testimonials as $item): ?>
              <tr>
                <td><?php echo $item['id']; ?></td>
                <td>
                  <?php if ($item['image']): ?>
                    <img src="../<?php echo htmlspecialchars($item['image']); ?>" class="testimonial-img" alt="Photo">
                  <?php else: ?>
                    <div class="testimonial-img bg-secondary d-flex align-items-center justify-content-center text-white">
                      <i class="bi bi-person"></i>
                    </div>
                  <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td><?php echo htmlspecialchars($item['role']); ?></td>
                <td><?php echo htmlspecialchars($item['company']); ?></td>
                <td><?php echo substr(htmlspecialchars($item['testimonial']), 0, 50) . '...'; ?></td>
                <td>
                  <?php for ($i = 0; $i < 5; $i++): ?>
                    <i class="bi bi-star<?php echo $i < $item['rating'] ? '-fill text-warning' : ''; ?>"></i>
                  <?php endfor; ?>
                </td>
                <td>
                  <?php if ($item['status'] === 'active'): ?>
                    <span class="badge bg-success">Aktif</span>
                  <?php else: ?>
                    <span class="badge bg-danger">Nonaktif</span>
                  <?php endif; ?>
                </td>
                <td>
                  <button class="btn btn-sm btn-warning btn-action" onclick="editTestimonial(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                    <i class="bi bi-pencil"></i> Edit
                  </button>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus testimoni ini?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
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
        <form method="POST" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title">Tambah Testimoni</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="action" value="add">
            
            <div class="mb-3">
              <label class="form-label">Nama</label>
              <input type="text" class="form-control" name="name" required>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Posisi/Jabatan</label>
                <input type="text" class="form-control" name="role" required>
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label">Perusahaan</label>
                <input type="text" class="form-control" name="company">
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Testimoni</label>
              <textarea class="form-control" name="testimonial" rows="4" required></textarea>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Rating</label>
                <select class="form-select" name="rating" required>
                  <option value="5">5 Bintang</option>
                  <option value="4">4 Bintang</option>
                  <option value="3">3 Bintang</option>
                  <option value="2">2 Bintang</option>
                  <option value="1">1 Bintang</option>
                </select>
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status" required>
                  <option value="active">Aktif</option>
                  <option value="inactive">Nonaktif</option>
                </select>
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Foto</label>
              <input type="file" class="form-control" name="image" accept="image/*">
              <small class="text-muted">Format: JPG, JPEG, PNG, GIF (Opsional)</small>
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
        <form method="POST" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title">Edit Testimoni</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="mb-3">
              <label class="form-label">Nama</label>
              <input type="text" class="form-control" name="name" id="edit_name" required>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Posisi/Jabatan</label>
                <input type="text" class="form-control" name="role" id="edit_role" required>
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label">Perusahaan</label>
                <input type="text" class="form-control" name="company" id="edit_company">
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Testimoni</label>
              <textarea class="form-control" name="testimonial" id="edit_testimonial" rows="4" required></textarea>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Rating</label>
                <select class="form-select" name="rating" id="edit_rating" required>
                  <option value="5">5 Bintang</option>
                  <option value="4">4 Bintang</option>
                  <option value="3">3 Bintang</option>
                  <option value="2">2 Bintang</option>
                  <option value="1">1 Bintang</option>
                </select>
              </div>
              
              <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status" id="edit_status" required>
                  <option value="active">Aktif</option>
                  <option value="inactive">Nonaktif</option>
                </select>
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Foto</label>
              <input type="file" class="form-control" name="image" accept="image/*">
              <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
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
    function editTestimonial(item) {
      document.getElementById('edit_id').value = item.id;
      document.getElementById('edit_name').value = item.name;
      document.getElementById('edit_role').value = item.role;
      document.getElementById('edit_company').value = item.company;
      document.getElementById('edit_testimonial').value = item.testimonial;
      document.getElementById('edit_rating').value = item.rating;
      document.getElementById('edit_status').value = item.status;
      
      var editModal = new bootstrap.Modal(document.getElementById('editModal'));
      editModal.show();
    }
  </script>

</body>
</html>
