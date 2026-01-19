<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'db_tegal');
$makanan = mysqli_query($conn, "SELECT * FROM makanan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuliner Khas Tegal</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="images/icons/logo.png" alt="Logo" width="40" height="40" class="me-2">
            <strong>Makanan Tegal</strong>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#home">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#makanan">Makanan</a>
                </li>
                <?php if(isset($_SESSION['login'])): ?>
                    <li class="nav-item">
                        <span class="nav-link text-warning"><?= $_SESSION['username'] ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-danger text-white" href="login.php?logout=1">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link btn btn-warning text-dark" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">
                            Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<section id="home" class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <h1 class="display-3 fw-bold text-white">Kuliner Khas</h1>
        <h2 class="display-5 text-warning">Tegal</h2> 
        <a href="#makanan" class="btn btn-warning btn-lg">Lihat Menu</a>
    </div>
</section>

<?php if(isset($_SESSION['login'])): ?>
<div class="container mt-5 pt-5">
    <div class="alert alert-success d-flex justify-content-between align-items-center">
        <span><strong>Selamat datang</strong></span>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
            + Tambah Makanan
        </button>
    </div>
</div>
<?php endif; ?>

<section id="makanan" class="container my-5 <?php if(!isset($_SESSION['login'])): ?>mt-5 pt-5<?php endif; ?>">
    <div class="text-center mb-5">
        <h2 class="display-4 fw-bold">Kuliner Khas Tegal</h2>
        <div class="divider"></div>
    </div>
    
    <div class="row g-4">
        <?php while($row = mysqli_fetch_assoc($makanan)): ?>
        <div class="col-md-4">
            <div class="card food-card">
                <img src="uploads/<?= $row['gambar'] ?>" class="card-img-top" alt="<?= $row['nama'] ?>">
                <div class="card-body">
                    <h5 class="card-title"><?= $row['nama'] ?></h5>
                    
                    <?php if(isset($_SESSION['login'])): ?>
                    <div class="mt-3">
                        <button class="btn btn-sm btn-warning" onclick="edit(<?= $row['id'] ?>, '<?= $row['nama'] ?>')">
                            Edit
                        </button>
                        <a href="login.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" 
                        onclick="return confirm('Yakin hapus <?= $row['nama'] ?>?')">
                            Hapus
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<footer class="bg-dark text-white text-center py-4 mt-5">
    <div class="container">
        <p class="mb-0">&copy; 2025 kuliner khas tegal</p>
    </div>
</footer>

<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Login Admin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="login.php" method="POST">
                <div class="modal-body">
                    <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        Username atau Password salah!
                    </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="login" class="btn btn-primary">Login</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Makanan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="login.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Makanan</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Teh Poci" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar Makanan</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*" required>
                        <small class="text-muted">Format: JPG, PNG, GIF (Max 2MB)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Makanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="login.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit-id">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Makanan</label>
                        <input type="text" name="nama" id="edit-nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar Baru (Opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
function edit(id, nama) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-nama').value = nama;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
</body>
</html>