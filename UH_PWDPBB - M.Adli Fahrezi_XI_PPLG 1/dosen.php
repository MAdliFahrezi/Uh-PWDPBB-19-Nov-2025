<?php
class Dosen {
    private $conn;
    private $table_name = "dosen";

    public $nidn;
    public $nama_dosen;
    public $tgl_mulai_tugas;
    public $jenjang_pendidikan;
    public $bidang_kelimuan;
    public $foto_dosen;

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE - Tambah data dosen
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                SET nidn=:nidn, nama_dosen=:nama_dosen, tgl_mulai_tugas=:tgl_mulai_tugas,
                    jenjang_pendidikan=:jenjang_pendidikan, bidang_kelimuan=:bidang_kelimuan,
                    foto_dosen=:foto_dosen";

        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->nidn = htmlspecialchars(strip_tags($this->nidn));
        $this->nama_dosen = htmlspecialchars(strip_tags($this->nama_dosen));
        $this->bidang_kelimuan = htmlspecialchars(strip_tags($this->bidang_kelimuan));
        $this->foto_dosen = htmlspecialchars(strip_tags($this->foto_dosen));

        // Bind parameters
        $stmt->bindParam(":nidn", $this->nidn);
        $stmt->bindParam(":nama_dosen", $this->nama_dosen);
        $stmt->bindParam(":tgl_mulai_tugas", $this->tgl_mulai_tugas);
        $stmt->bindParam(":jenjang_pendidikan", $this->jenjang_pendidikan);
        $stmt->bindParam(":bidang_kelimuan", $this->bidang_kelimuan);
        $stmt->bindParam(":foto_dosen", $this->foto_dosen);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // READ - Ambil semua data dosen
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // READ ONE - Ambil satu data dosen berdasarkan NIDN
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE nidn = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->nidn);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->nama_dosen = $row['nama_dosen'];
            $this->tgl_mulai_tugas = $row['tgl_mulai_tugas'];
            $this->jenjang_pendidikan = $row['jenjang_pendidikan'];
            $this->bidang_kelimuan = $row['bidang_kelimuan'];
            $this->foto_dosen = $row['foto_dosen'];
            return true;
        }
        return false;
    }

    // UPDATE - Update data dosen
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                SET nama_dosen=:nama_dosen, tgl_mulai_tugas=:tgl_mulai_tugas,
                    jenjang_pendidikan=:jenjang_pendidikan, bidang_kelimuan=:bidang_kelimuan,
                    foto_dosen=:foto_dosen
                WHERE nidn=:nidn";

        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->nama_dosen = htmlspecialchars(strip_tags($this->nama_dosen));
        $this->bidang_kelimuan = htmlspecialchars(strip_tags($this->bidang_kelimuan));
        $this->foto_dosen = htmlspecialchars(strip_tags($this->foto_dosen));

        // Bind parameters
        $stmt->bindParam(":nama_dosen", $this->nama_dosen);
        $stmt->bindParam(":tgl_mulai_tugas", $this->tgl_mulai_tugas);
        $stmt->bindParam(":jenjang_pendidikan", $this->jenjang_pendidikan);
        $stmt->bindParam(":bidang_kelimuan", $this->bidang_kelimuan);
        $stmt->bindParam(":foto_dosen", $this->foto_dosen);
        $stmt->bindParam(":nidn", $this->nidn);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // DELETE - Hapus data dosen
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE nidn = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->nidn);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // SEARCH - Pencarian data dosen
    public function search($keywords) {
        $query = "SELECT * FROM " . $this->table_name . "
                WHERE nidn LIKE ? OR nama_dosen LIKE ? OR bidang_kelimuan LIKE ?
                ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);

        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";

        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);

        $stmt->execute();
        return $stmt;
    }
}
?>