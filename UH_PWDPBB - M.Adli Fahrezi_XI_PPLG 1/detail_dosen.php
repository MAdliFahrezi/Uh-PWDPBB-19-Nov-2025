<?php
include_once 'config.php';
include_once 'Dosen.php';

$database = new Database();
$db = $database->getConnection();
$dosen = new Dosen($db);

$dosen->nidn = isset($_GET['nidn']) ? $_GET['nidn'] : die('ERROR: NIDN tidak ditemukan.');

if(!$dosen->readOne()) {
    die('ERROR: Data dosen tidak ditemukan.');
}

$page_title = "Detail Data Dosen";
include_once "header.php";
?>

<div class="container">
    <div class="header-section">
        <h1><i class="fas fa-user-circle"></i> Detail Data Dosen</h1>
        <div class="action-buttons">
            <a href="list_dosen.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="update_dosen.php?nidn=<?php echo $dosen->nidn; ?>" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
        </div>
    </div>

    <div class="detail-card">
        <div class="detail-header">
            <?php if(!empty($dosen->foto_dosen) && file_exists("uploads/{$dosen->foto_dosen}")): ?>
                <img src="uploads/<?php echo $dosen->foto_dosen; ?>" alt="<?php echo $dosen->nama_dosen; ?>" class="detail-photo">
            <?php else: ?>
                <div class="detail-photo-placeholder">
                    <i class="fas fa-user-graduate"></i>
                </div>
            <?php endif; ?>
            
            <div class="detail-title">
                <h2><?php echo htmlspecialchars($dosen->nama_dosen); ?></h2>
                <p class="nidn">NIDN: <?php echo $dosen->nidn; ?></p>
                <span class="badge badge-<?php echo $dosen->jenjang_pendidikan; ?>">
                    <?php echo $dosen->jenjang_pendidikan; ?>
                </span>
            </div>
        </div>

        <div class="detail-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-id-card"></i>
                        NIDN
                    </div>
                    <div class="detail-value"><?php echo $dosen->nidn; ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-user"></i>
                        Nama Lengkap
                    </div>
                    <div class="detail-value"><?php echo htmlspecialchars($dosen->nama_dosen); ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-graduation-cap"></i>
                        Jenjang Pendidikan
                    </div>
                    <div class="detail-value">
                        <span class="badge badge-<?php echo $dosen->jenjang_pendidikan; ?>">
                            <?php echo $dosen->jenjang_pendidikan; ?>
                        </span>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-book"></i>
                        Bidang Kelimuan
                    </div>
                    <div class="detail-value"><?php echo htmlspecialchars($dosen->bidang_kelimuan); ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-calendar-alt"></i>
                        Tanggal Mulai Tugas
                    </div>
                    <div class="detail-value">
                        <?php echo date('d F Y', strtotime($dosen->tgl_mulai_tugas)); ?>
                        <span class="detail-info">
                            (<?php 
                            $tgl_mulai = new DateTime($dosen->tgl_mulai_tugas);
                            $sekarang = new DateTime();
                            $selisih = $sekarang->diff($tgl_mulai);
                            echo $selisih->y . ' tahun ' . $selisih->m . ' bulan';
                            ?>)
                        </span>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-camera"></i>
                        Foto Dosen
                    </div>
                    <div class="detail-value">
                        <?php if(!empty($dosen->foto_dosen) && file_exists("uploads/{$dosen->foto_dosen}")): ?>
                            <img src="uploads/<?php echo $dosen->foto_dosen; ?>" alt="Foto" class="detail-photo-small">
                        <?php else: ?>
                            <span class="text-muted">Tidak ada foto</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>