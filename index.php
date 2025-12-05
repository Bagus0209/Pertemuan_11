<?php
include 'koneksi.php'; 

$sukses = "";
$error = "";

// Proses DELETE... (Kode ini tetap sama)
if (isset($_GET['op']) && $_GET['op'] == 'delete') {
    $id_delete = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // 1. Ambil nama file gambar...
    $sql_gambar = "SELECT gambar FROM barang WHERE id = '$id_delete'";
    $q_gambar = mysqli_query($koneksi, $sql_gambar);
    $data_gambar = mysqli_fetch_array($q_gambar);
    $nama_file_gambar = $data_gambar['gambar'];

    // 2. Hapus data dari database...
    $sql_delete = "DELETE FROM barang WHERE id = '$id_delete'";
    $q_delete = mysqli_query($koneksi, $sql_delete);

    if ($q_delete) {
        $sukses = "Data berhasil dihapus";
        
        // 3. Hapus file gambar fisik...
        if ($nama_file_gambar && file_exists('gambar/' . $nama_file_gambar)) {
            unlink('gambar/' . $nama_file_gambar);
        }

    } else {
        $error = "Gagal menghapus data";
    }
}
?>
<?php
include 'koneksi.php'; 
// ... (Kode PHP DELETE) ...
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang CRUD Sederhana - Background Gambar</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style> 
        /* ================================================= */
        /* AREA BACKGROUND GAMBAR */
        /* ================================================= */
        body { 
            /* Ganti 'background.jpg' dengan nama file gambar Anda */
            background-image: url('begron.jpg'); 
            background-size: cover; /* Memastikan gambar menutupi seluruh layar */
            background-attachment: fixed; /* Menjaga gambar tetap di tempat saat di-scroll */
            background-color: #f8f9fa; /* Warna fallback jika gambar gagal dimuat */
        } 
        
        .card { 
            margin-top: 20px; 
            /* PENTING: Tambahkan sedikit transparansi pada card agar background terlihat */
            background-color: rgba(255, 255, 255, 0.9); /* Card menjadi putih semi-transparan (90% opacity) */
        } 
        
        /* CSS Tema Ungu */
        .bg-ungu {
            background-color: #6a1b9a !important; 
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center my-4">📦 Data Inventaris Barang</h1>
        
        <?php 
        // Notifikasi dari proses DELETE di index.php
        if (isset($sukses) && $sukses != '') { 
            echo '<div class="alert alert-success">' . $sukses . '</div>'; 
        }
        if (isset($error) && $error != '') { 
            echo '<div class="alert alert-danger">' . $error . '</div>'; 
        }

        // Notifikasi dari proses CREATE (modal) via URL parameter
        if (isset($_GET['sukses']) && $_GET['sukses'] != '') { 
            echo '<div class="alert alert-success">' . htmlspecialchars($_GET['sukses']) . '</div>'; 
        }
        ?>

        <div class="card">
            <div class="card-header bg-ungu text-white">Daftar Barang</div>
            
            <div class="card-body">
                
                <button type="button" class="btn btn-success mb-3" data-toggle="modal" data-target="#modalTambah">
                    ➕ Tambah Data Baru
                </button>
                
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM barang ORDER BY id DESC";
                        $q = mysqli_query($koneksi, $sql);
                        $urut = 1;
                        while ($data = mysqli_fetch_array($q)) {
                            $id = $data['id'];
                            $nama_barang = $data['nama_barang'];
                            $stok = $data['stok'];
                            $harga = $data['harga'];
                            $gambar = $data['gambar'];
                        ?>
                            <tr>
                                <td><?php echo $urut++ ?></td>
                                <td><?php echo $nama_barang ?></td>
                                <td><?php echo $stok ?></td>
                                <td>Rp <?php echo number_format($harga, 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($gambar): ?>
                                        <img src="gambar/<?php echo $gambar ?>" style="max-width: 80px; height: auto;">
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?php echo $id ?>" class="btn btn-info btn-sm">✏️ Edit</a>
                                    <a href="index.php?op=delete&id=<?php echo $id ?>" onclick="return confirm('Yakin mau menghapus data ini?')" class="btn btn-danger btn-sm">🗑️ Delete</a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div> 
        </div> 
    </div>

    <?php include 'modal_tambah.php'; ?> 

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>