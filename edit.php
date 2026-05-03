<?php 
include 'koneksi.php';
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM produk WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $brand = $_POST['brand'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $desc = $_POST['desc'];
    $gambar = $_POST['gambar'];

    $sql = "UPDATE produk SET nama_produk='$nama', brand='$brand', harga='$harga', stok='$stok', deskripsi='$desc', gambar='$gambar' WHERE id=$id";
    if($conn->query($sql)) header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Produk - Maroon Skincare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fff5f7; }
        .card-form { border: none; border-radius: 20px; background: white; padding: 30px; margin-top: 50px; }
        .btn-pink { background-color: #ff85a2; color: white; border: none; font-weight: 600; }
        .btn-pink:hover { background-color: #ff5c8d; color: white; }
    </style>
</head>
<body class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 card-form shadow">
            <h3 class="text-center mb-4" style="color: #ff5c8d;">Edit Produk Skincare</h3>
            <form method="POST">
                <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama_produk']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Link Gambar</label>
                    <input type="text" name="gambar" class="form-control" value="<?= $data['gambar']; ?>" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3"><label>Harga</label><input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>"></div>
                    <div class="col-6 mb-3"><label>Stok</label><input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>"></div>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="desc" class="form-control" rows="3"><?= $data['deskripsi']; ?></textarea>
                </div>
                <button type="submit" name="update" class="btn btn-pink w-100 shadow mb-2">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-outline-secondary w-100">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>