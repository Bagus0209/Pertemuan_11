<?php
// Catatan: koneksi.php sudah di-include di index.php
// Variabel PHP untuk penanganan data
$nama_barang = "";
$stok = "";
$harga = "";
$deskripsi = "";
$nama_file = "";
$error_modal = "";
$sukses_modal = "";
$is_submitted = false; 

// Cek apakah form modal disubmit
if (isset($_POST['simpan_modal'])) {
    $is_submitted = true;
    
    // Ambil nilai dari form
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    
    // Penanganan File Gambar
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $file_name = $_FILES['gambar']['name'];
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $ekstensi_valid = ['jpg', 'jpeg', 'png'];
        $ekstensi = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $nama_file_baru = uniqid() . '.' . $ekstensi;
        $tujuan_upload = 'gambar/' . $nama_file_baru;

        if (in_array($ekstensi, $ekstensi_valid)) {
            if (move_uploaded_file($file_tmp, $tujuan_upload)) {
                $nama_file = $nama_file_baru; 
            } else {
                $error_modal = "Gagal mengupload gambar.";
            }
        } else {
            $error_modal = "Ekstensi gambar tidak valid (hanya JPG, JPEG, PNG).";
        }
    }


    if ($nama_barang && $stok && $harga && empty($error_modal)) {
        // Query INSERT termasuk kolom 'gambar'
        $sql = "INSERT INTO barang (nama_barang, stok, harga, deskripsi, gambar) VALUES ('$nama_barang', '$stok', '$harga', '$deskripsi', '$nama_file')";
        $q = mysqli_query($koneksi, $sql);
        
        if ($q) {
            $sukses_modal = "Data dan Gambar berhasil ditambahkan";
            // Redirect ke index.php setelah sukses
            header("Location: index.php?sukses=" . urlencode($sukses_modal));
            exit();
        } else {
            $error_modal = "Gagal memasukkan data: " . mysqli_error($koneksi);
        }
    } else if (empty($error_modal)) {
        $error_modal = "Silakan masukkan semua data wajib (Nama, Stok, Harga)";
    }
}
?>

<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      
      <div class="modal-header bg-ungu text-white">
        <h4 class="modal-title" id="modalTambahLabel">➕ Tambah Data Barang Baru</h4>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <form action="" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
            
            <?php 
            if (isset($error_modal) && $error_modal != "") {
                echo '<div class="alert alert-danger">' . $error_modal . '</div>'; 
            }
            ?>
            
            <div class="form-group">
                <label for="nama_barang">Nama Barang</label>
                <input type="text" class="form-control" name="nama_barang" value="<?php echo $nama_barang ?? '' ?>" required>
            </div>
            
            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="number" class="form-control" name="stok" value="<?php echo $stok ?? '' ?>" required>
            </div>
            
            <div class="form-group">
                <label for="harga">Harga (Rp)</label>
                <input type="text" class="form-control" name="harga" value="<?php echo $harga ?? '' ?>" required>
            </div>
            
            <div class="form-group">
                <label for="gambar">Gambar Barang</label>
                <input type="file" class="form-control-file" name="gambar">
            </div>
            
            <div class="form-group">
                <label for="deskripsi">Keterangan Barang</label>
                <textarea class="form-control" name="deskripsi"><?php echo $deskripsi ?? '' ?></textarea>
            </div>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          <button type="submit" name="simpan_modal" class="btn btn-primary">Simpan Data</button>
        </div>
      </form>
      
    </div>
  </div>
</div>

<?php if (!empty($error_modal)): ?>
<script>
    $(document).ready(function(){
        $('#modalTambah').modal('show');
    });
</script>
<?php endif; ?>