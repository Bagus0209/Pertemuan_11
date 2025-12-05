<?php
include 'koneksi.php';

$nama_barang = "";
$stok = "";
$harga = "";
$deskripsi = "";
$sukses = "";
$error = "";
$id_edit = "";
$data_edit = null;

// 1. Ambil data yang akan diedit
if (isset($_GET['id'])) {
    $id_edit = mysqli_real_escape_string($koneksi, $_GET['id']);
    $sql_ambil = "SELECT * FROM barang WHERE id = '$id_edit'";
    $q_ambil = mysqli_query($koneksi, $sql_ambil);
    $data_edit = mysqli_fetch_array($q_ambil);

    if ($data_edit) {
        $nama_barang = $data_edit['nama_barang'];
        $stok = $data_edit['stok'];
        $harga = $data_edit['harga'];
        $deskripsi = $data_edit['deskripsi'];
    } else {
        $error = "Data tidak ditemukan.";
        $id_edit = ""; // Reset ID jika data tidak ada
    }
}

// 2. Proses UPDATE (dengan Gambar)
if (isset($_POST['simpan'])) {
    $id_edit = mysqli_real_escape_string($koneksi, $_POST['id_barang']); // Ambil ID tersembunyi
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $gambar_lama = mysqli_real_escape_string($koneksi, $_POST['gambar_lama']); // Ambil nama gambar lama

    $nama_file = $gambar_lama; // Default: pakai gambar lama

    // Penanganan File Gambar Baru
    if (isset($_FILES['gambar_baru']) && $_FILES['gambar_baru']['error'] == 0) {
        $file_name = $_FILES['gambar_baru']['name'];
        $file_tmp = $_FILES['gambar_baru']['tmp_name'];
        $ekstensi_valid = ['jpg', 'jpeg', 'png'];
        $ekstensi = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $nama_file_baru = uniqid() . '.' . $ekstensi;
        $tujuan_upload = 'gambar/' . $nama_file_baru;

        if (in_array($ekstensi, $ekstensi_valid)) {
            if (move_uploaded_file($file_tmp, $tujuan_upload)) {
                $nama_file = $nama_file_baru; // Gunakan nama file baru
                
                // Hapus file gambar lama jika ada dan berhasil upload file baru
                if ($gambar_lama && file_exists('gambar/' . $gambar_lama)) {
                    unlink('gambar/' . $gambar_lama);
                }
            } else {
                $error = "Gagal mengupload gambar baru.";
            }
        } else {
            $error = "Ekstensi gambar tidak valid (hanya JPG, JPEG, PNG).";
        }
    }

    if ($nama_barang && $stok && $harga && empty($error)) {
        // Query UPDATE termasuk kolom 'gambar'
        $sql = "UPDATE barang SET nama_barang='$nama_barang', stok='$stok', harga='$harga', deskripsi='$deskripsi', gambar='$nama_file' WHERE id='$id_edit'";
        $q = mysqli_query($koneksi, $sql);
        
        if ($q) {
            $sukses = "Data berhasil diupdate";
            // Ambil ulang data terbaru untuk ditampilkan
            $sql_ambil_new = "SELECT * FROM barang WHERE id = '$id_edit'";
            $q_ambil_new = mysqli_query($koneksi, $sql_ambil_new);
            $data_edit = mysqli_fetch_array($q_ambil_new);
            $nama_barang = $data_edit['nama_barang'];
            $stok = $data_edit['stok'];
            $harga = $data_edit['harga'];
            $deskripsi = $data_edit['deskripsi'];
        } else {
            $error = "Gagal mengupdate data: " . mysqli_error($koneksi);
        }
    } else if (empty($error)) {
        $error = "Silakan masukkan semua data wajib (Nama, Stok, Harga)";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Barang</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style> body { background-color: #f8f9fa; } .card { margin-top: 20px; } </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center my-4">✏️ Edit Data Barang</h1>

        <?php 
        if (isset($sukses)) { echo '<div class="alert alert-success">' . $sukses . '</div>'; }
        if (isset($error)) { echo '<div class="alert alert-danger">' . $error . '</div>'; }
        ?>

        <div class="card">
            <div class="card-header bg-warning text-white">Edit Data Barang ID: <?php echo $id_edit ? $id_edit : 'N/A'; ?></div>
            <div class="card-body">
                <?php if ($id_edit): ?>
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_barang" value="<?php echo $id_edit ?>">
                    
                    <div class="form-group">
                        <label for="nama_barang">Nama Barang</label>
                        <input type="text" class="form-control" name="nama_barang" value="<?php echo $nama_barang ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" class="form-control" name="stok" value="<?php echo $stok ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga (Rp)</label>
                        <input type="text" class="form-control" name="harga" value="<?php echo $harga ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="gambar_baru">Gambar Barang Saat Ini</label>
                        <?php if ($data_edit['gambar']): ?>
                            <div>
                                <img src="gambar/<?php echo $data_edit['gambar']; ?>" style="max-width: 150px; margin-bottom: 10px;">
                            </div>
                            <input type="hidden" name="gambar_lama" value="<?php echo $data_edit['gambar']; ?>">
                            <small class="form-text text-muted">Abaikan kolom di bawah ini jika tidak ingin mengganti gambar.</small>
                        <?php else: ?>
                            <input type="hidden" name="gambar_lama" value="">
                        <?php endif; ?>
                        
                        <input type="file" class="form-control-file" name="gambar_baru">
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi"><?php echo $deskripsi ?></textarea>
                    </div>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
                <?php else: ?>
                    <p>Data tidak ditemukan atau ID tidak valid.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>