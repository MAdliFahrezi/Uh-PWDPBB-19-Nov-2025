<?php
include_once 'config.php';
include_once 'Dosen.php';

$database = new Database();
$db = $database->getConnection();
$dosen = new Dosen($db);

$page_title = "Data Dosen";
include_once "header.php";

$search_keyword = isset($_GET['search']) ? $_GET['search'] : '';
if(!empty($search_keyword)) {
    $stmt = $dosen->search($search_keyword);
} else {
    $stmt = $dosen->read();
}

$num = $stmt->rowCount();
?>

<div class="container">
    <div class="header-section">
        <h1><i class="fas fa-user-graduate"></i> Data Dosen</h1>
        <a href="create_dosen.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Dosen Baru
        </a>
    </div>

    <!-- Form Pencarian -->
    <div class="search-section">
        <form method="GET" action="list_dosen.php" class="search-form">
            <div class="search-box">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search_keyword); ?>" 
                       placeholder="Cari berdasarkan NIDN, Nama, atau Bidang Kelimuan...">
                <button type="submit"><i class="fas fa-search"></i></button>
            </div>
            <?php if(!empty($search_keyword)): ?>
                <a href="list_dosen.php" class="btn-clear">Clear Pencarian</a>
            <?php endif; ?>
        </form>
    </div>

    <?php
    if($num > 0) {
        echo "<div class='info-bar'>";
        echo "<span class='total-data'>Total: {$num} data ditemukan</span>";
        if(!empty($search_keyword)) {
            echo "<span class='search-info'>Kata kunci: \"{$search_keyword}\"</span>";
        }
        echo "</div>";

        echo "<div class='table-responsive'>";
        echo "<table class='dosen-table'>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>Foto</th>";
        echo "<th>NIDN</th>";
        echo "<th>Nama Dosen</th>";
        echo "<th>Jenjang</th>";
        echo "<th>Bidang Kelimuan</th>";
        echo "<th>Mulai Tugas</th>";
        echo "<th>Aksi</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);

            echo "<tr>";
            echo "<td>";
            if(!empty($foto_dosen) && file_exists("uploads/{$foto_dosen}")) {
                echo "<img src='uploads/{$foto_dosen}' alt='{$nama_dosen}' class='foto-dosen'>";
            } else {
                echo "<div class='foto-placeholder'><i class='fas fa-user'></i></div>";
            }
            echo "</td>";
            echo "<td>{$nidn}</td>";
            echo "<td>{$nama_dosen}</td>";
            echo "<td><span class='badge badge-{$jenjang_pendidikan}'>{$jenjang_pendidikan}</span></td>";
            echo "<td>{$bidang_kelimuan}</td>";
            echo "<td>" . date('d/m/Y', strtotime($tgl_mulai_tugas)) . "</td>";
            echo "<td class='action-buttons'>";
            echo "<a href='detail_dosen.php?nidn={$nidn}' class='btn btn-info' title='Detail'><i class='fas fa-eye'></i></a>";
            echo "<a href='update_dosen.php?nidn={$nidn}' class='btn btn-warning' title='Edit'><i class='fas fa-edit'></i></a>";
            echo "<a href='#' onclick='deleteDosen(\"{$nidn}\", \"{$nama_dosen}\")' class='btn btn-danger' title='Hapus'><i class='fas fa-trash'></i></a>";
            echo "</td>";
            echo "</tr>";
        }

        echo "</tbody>";
        echo "</table>";
        echo "</div>";
    } else {
        echo "<div class='no-data'>";
        echo "<i class='fas fa-inbox'></i>";
        if(!empty($search_keyword)) {
            echo "<h3>Data tidak ditemukan</h3>";
            echo "<p>Tidak ada data yang sesuai dengan kata kunci: \"{$search_keyword}\"</p>";
        } else {
            echo "<h3>Belum ada data dosen</h3>";
            echo "<p>Silakan tambah data dosen baru dengan mengklik tombol di atas</p>";
        }
        echo "</div>";
    }
    ?>
</div>

<script>
function deleteDosen(nidn, nama) {
    if(confirm(`Apakah Anda yakin ingin menghapus data dosen:\n${nama} (${nidn})?`)) {
        window.location = 'delete_dosen.php?nidn=' + nidn;
    }
}
</script>

<?php include_once "footer.php"; ?>