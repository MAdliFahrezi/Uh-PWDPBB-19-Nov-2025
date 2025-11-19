<?php
include_once 'config.php';
include_once 'Dosen.php';

$database = new Database();
$db = $database->getConnection();
$dosen = new Dosen($db);

$dosen->nidn = isset($_GET['nidn']) ? $_GET['nidn'] : die('ERROR: NIDN tidak ditemukan.');

$dosen->readOne();

$page_title = "Edit Data Dosen";
include_once "header.php";

if($_POST){
    $dosen->nama_dosen = $_POST['nama_dosen'];
    $dosen->tgl_mulai_tugas = $_POST['tgl_mulai_tugas'];
    $dosen->jenjang_pendidikan = $_POST['jenjang_pendidikan'];
    $dosen->bidang_kelimuan = $_POST['bidang_kelimuan'];

    // Upload foto baru jika ada
    if(!empty($_FILES["foto_dosen"]["name"])) {
        // Hapus foto lama jika ada
        if(!empty($dosen->foto_dosen) && file_exists("uploads/{$dosen->foto_dosen}")) {
            unlink("uploads/{$dosen->foto_dosen}");
        }
        
        $target_dir = "uploads/";
        $file_extension = pathinfo($_FILES["foto_dosen"]["name"], PATHINFO_EXTENSION);
        $new_filename = "dosen_" . $dosen->nidn . "_" . time() . "." . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if(move_uploaded_file($_FILES["foto_dosen"]["tmp_name"], $target_file)) {
            $dosen->foto_dosen = $new_filename;
        }
    }

    if($dosen->update()){
        echo "<div class='alert alert-success'>Data dosen berhasil diupdate.</div>";
    } else {
        echo "<div class='alert alert-danger'>Tidak dapat mengupdate data dosen.</div>";
    }
}
?>

<div class="container">
    <div class="header-section">
        <h1><i class="fas fa-user-edit"></i> Edit Data Dosen</h1>
        <a href="list_dosen.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?nidn={$dosen->nidn}"); ?>" method="post" enctype="multipart/form-data" class="dosen-form">
        <div class="form-grid">
            <div class="form-group">
                <label>NIDN</label>
                <input type="text" value="<?php echo htmlspecialchars($dosen->nidn); ?>" readonly class="readonly-field">
                <div class="form-info">NIDN tidak dapat diubah</div>
            </div>

            <div class="form-group">
                <label for="nama_dosen" class="required">Nama Dosen</label>
                <input type="text" id="nama_dosen" name="nama_dosen" maxlength="50" required
                       value="<?php echo htmlspecialchars($dosen->nama_dosen); ?>">
                <div class="form-info">Maksimal 50 karakter</div>
            </div>

            <div class="form-group">
                <label for="tgl_mulai_tugas" class="required">Tanggal Mulai Tugas</label>
                <input type="date" id="tgl_mulai_tugas" name="tgl_mulai_tugas" required
                       value="<?php echo htmlspecialchars($dosen->tgl_mulai_tugas); ?>">
            </div>

            <div class="form-group">
                <label for="jenjang_pendidikan" class="required">Jenjang Pendidikan</label>
                <select id="jenjang_pendidikan" name="jenjang_pendidikan" required>
                    <option value="">-- Pilih Jenjang --</option>
                    <option value="S2" <?php echo $dosen->jenjang_pendidikan == 'S2' ? 'selected' : ''; ?>>S2</option>
                    <option value="S3" <?php echo $dosen->jenjang_pendidikan == 'S3' ? 'selected' : ''; ?>>S3</option>
                </select>
                <div class="form-info">Pilih S2 atau S3</div>
            </div>

            <div class="form-group full-width">
                <label for="bidang_kelimuan" class="required">Bidang Kelimuan</label>
                <input type="text" id="bidang_kelimuan" name="bidang_kelimuan" maxlength="50" required
                       value="<?php echo htmlspecialchars($dosen->bidang_kelimuan); ?>">
                <div class="form-info">Maksimal 50 karakter</div>
            </div>

            <div class="form-group full-width">
                <label for="foto_dosen">Foto Dosen</label>
                
                <?php if(!empty($dosen->foto_dosen) && file_exists("uploads/{$dosen->foto_dosen}")): ?>
                    <div class="current-photo">
                        <img src="uploads/<?php echo $dosen->foto_dosen; ?>" alt="Foto saat ini" class="current-photo-img">
                        <span class="current-photo-label">Foto saat ini</span>
                    </div>
                <?php endif; ?>
                
                <input type="file" id="foto_dosen" name="foto_dosen" accept="image/*" onchange="previewImage(this)">
                <div class="form-info">Kosongkan jika tidak ingin mengubah foto</div>
                <div id="imagePreview" class="image-preview"></div>
            </div>
        </div>

        <div class="form-actions">
            <a href="list_dosen.php" class="btn btn-cancel">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="submit" class="btn btn-submit">
                <i class="fas fa-save"></i> Update Data
            </button>
        </div>
    </form>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'image-preview-img';
            preview.appendChild(img);
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Validasi real-time
document.getElementById('nama_dosen').addEventListener('input', function() {
    if (this.value.length > 50) {
        this.value = this.value.substring(0, 50);
    }
});

document.getElementById('bidang_kelimuan').addEventListener('input', function() {
    if (this.value.length > 50) {
        this.value = this.value.substring(0, 50);
    }
});
</script>

<?php include_once "footer.php"; ?>