<?php
include_once 'config.php';
include_once 'Dosen.php';

$database = new Database();
$db = $database->getConnection();
$dosen = new Dosen($db);

$page_title = "Tambah Data Dosen";
include_once "header.php";

if($_POST){
    $dosen->nidn = $_POST['nidn'];
    $dosen->nama_dosen = $_POST['nama_dosen'];
    $dosen->tgl_mulai_tugas = $_POST['tgl_mulai_tugas'];
    $dosen->jenjang_pendidikan = $_POST['jenjang_pendidikan'];
    $dosen->bidang_kelimuan = $_POST['bidang_kelimuan'];

    // Upload foto
    if(!empty($_FILES["foto_dosen"]["name"])) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES["foto_dosen"]["name"], PATHINFO_EXTENSION);
        $new_filename = "dosen_" . $dosen->nidn . "_" . time() . "." . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if(move_uploaded_file($_FILES["foto_dosen"]["tmp_name"], $target_file)) {
            $dosen->foto_dosen = $new_filename;
        }
    }

    if($dosen->create()){
        echo "<div class='alert alert-success'>Data dosen berhasil ditambahkan.</div>";
    } else {
        echo "<div class='alert alert-danger'>Tidak dapat menambahkan data dosen.</div>";
    }
}
?>

<div class="container">
    <div class="header-section">
        <h1><i class="fas fa-user-plus"></i> Tambah Data Dosen</h1>
        <a href="list_dosen.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data" class="dosen-form">
        <div class="form-grid">
            <div class="form-group">
                <label for="nidn" class="required">NIDN</label>
                <input type="text" id="nidn" name="nidn" maxlength="10" required 
                       pattern="[0-9]{10}" title="NIDN harus 10 digit angka">
                <div class="form-info">Primary Key, 10 digit angka</div>
            </div>

            <div class="form-group">
                <label for="nama_dosen" class="required">Nama Dosen</label>
                <input type="text" id="nama_dosen" name="nama_dosen" maxlength="50" required>
                <div class="form-info">Maksimal 50 karakter</div>
            </div>

            <div class="form-group">
                <label for="tgl_mulai_tugas" class="required">Tanggal Mulai Tugas</label>
                <input type="date" id="tgl_mulai_tugas" name="tgl_mulai_tugas" required>
            </div>

            <div class="form-group">
                <label for="jenjang_pendidikan" class="required">Jenjang Pendidikan</label>
                <select id="jenjang_pendidikan" name="jenjang_pendidikan" required>
                    <option value="">-- Pilih Jenjang --</option>
                    <option value="S2">S2</option>
                    <option value="S3">S3</option>
                </select>
                <div class="form-info">Pilih S2 atau S3</div>
            </div>

            <div class="form-group full-width">
                <label for="bidang_kelimuan" class="required">Bidang Kelimuan</label>
                <input type="text" id="bidang_kelimuan" name="bidang_kelimuan" maxlength="50" required>
                <div class="form-info">Maksimal 50 karakter</div>
            </div>

            <div class="form-group full-width">
                <label for="foto_dosen">Foto Dosen</label>
                <input type="file" id="foto_dosen" name="foto_dosen" accept="image/*" 
                       onchange="previewImage(this)">
                <div class="form-info">Format: JPG, PNG, GIF. Maksimal 2MB</div>
                <div id="imagePreview" class="image-preview"></div>
            </div>
        </div>

        <div class="form-actions">
            <button type="reset" class="btn btn-reset">
                <i class="fas fa-redo"></i> Reset
            </button>
            <button type="submit" class="btn btn-submit">
                <i class="fas fa-save"></i> Simpan Data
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
document.getElementById('nidn').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '');
    if (this.value.length > 10) {
        this.value = this.value.substring(0, 10);
    }
});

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