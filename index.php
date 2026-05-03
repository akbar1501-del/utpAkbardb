<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowUp Store - Akbar Ali Sonjaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fff5f7; padding-bottom: 100px; }
        .navbar { background-color: #ff85a2 !important; }
        .card { border: none; border-radius: 20px; overflow: hidden; transition: 0.3s; background: white; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(255, 133, 162, 0.3); }
        .img-container { height: 220px; overflow: hidden; background-color: #ffe0e9; }
        .img-container img { width: 100%; height: 100%; object-fit: cover; }
        .fab { position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; background-color: #ff5c8d; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 30px; text-decoration: none; box-shadow: 0 8px 15px rgba(255, 92, 141, 0.4); z-index: 1000; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">💖 MAROON COSMETICS</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #ff5c8d;">Premium Skincare Collection</h2>
        </div>

        <div class="row">
            <?php
            $data = $conn->query("SELECT * FROM produk");
            while($row = $data->fetch_assoc()):
            ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="img-container">
                        <!-- FIX BUG: Memastikan src mengambil kolom 'gambar' dari database -->
                        <?php if(!empty($row['gambar'])): ?>
                            <img src="<?= $row['gambar']; ?>" alt="Produk">
                        <?php else: ?>
                            <!-- Gambar cadangan jika link di database kosong -->
                            <img src="https://images.unsplash.com/photo-1612817288484-6f916006741a?q=80&w=500" alt="Default">
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-dark"><?= $row['nama_produk']; ?></h5>
                        <p class="text-pink fw-bold" style="color: #ff5c8d;">Rp <?= number_format($row['harga']); ?></p>
                        <div class="d-flex gap-2">
                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-warning w-50">Edit</a>
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger w-50" onclick="return confirm('Hapus?')">Hapus</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <a href="tambah.php" class="fab" title="Tambah Produk">+</a>
</body>
</html>