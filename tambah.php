<?php 
include 'koneksi.php';
if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $brand = $_POST['brand'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $desc = $_POST['desc'];
    $gambar = $_POST['gambar']; // Ambil link gambar

    $sql = "INSERT INTO produk (nama_produk, brand, harga, stok, deskripsi, gambar) 
            VALUES ('$nama', '$brand', '$harga', '$stok', '$desc', '$gambar')";
    if($conn->query($sql)) header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Maroon Skincare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fff5f7; }
        .card-form { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(255, 133, 162, 0.1); background: white; padding: 30px; }
        .form-control:focus { border-color: #ff85a2; box-shadow: 0 0 0 0.25rem rgba(255, 133, 162, 0.25); }
        .btn-pink { background-color: #ff85a2; color: white; border: none; padding: 12px 30px; border-radius: 10px; font-weight: 600; }
        .btn-pink:hover { background-color: #ff5c8d; color: white; }
        .btn-outline-secondary { border-radius: 10px; padding: 12px 30px; }
        label { font-weight: 500; color: #ff5c8d; }
    </style>
</head>
<body class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card-form">
                <h3 class="text-center fw-bold mb-4" style="color: #ff5c8d;">Tambah Produk Baru</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label>Nama Produk</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Sunscreen SPF 50" required>
                    </div>
                    <div class="mb-3">
                        <label>Brand</label>
                        <input type="text" name="brand" class="form-control" placeholder="Contoh: Maroon" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" placeholder="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Stok</label>
                            <input type="number" name="stok" class="form-control" placeholder="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Link Gambar Produk</label>
                        <input type="text" name="gambar" class="form-control" placeholder="Paste link gambar dari internet di sini" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="desc" class="form-control" rows="3" placeholder="Jelaskan keunggulan produk..."></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="simpan" class="btn btn-pink shadow">Simpan Produk</button>
                        <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>