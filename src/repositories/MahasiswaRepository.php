<?php
namespace src\repositories;

use PDO;
use src\config\Database;

class MahasiswaRepository {
    private PDO $db;

    public function __construct(array $cfg) {
        $this->db = Database::conn($cfg);
    }

    public function all(): array {
        $stmt = $this->db->query("SELECT * FROM mahasiswa ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function find($id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM mahasiswa WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create($nama, $nim, $jurusan): bool {
        $stmt = $this->db->prepare("INSERT INTO mahasiswa (nama, nim, jurusan) VALUES (?, ?, ?)");
        return $stmt->execute([$nama, $nim, $jurusan]);
    }

    public function update($id, $nama, $nim, $jurusan): bool {
        $stmt = $this->db->prepare("UPDATE mahasiswa SET nama=?, nim=?, jurusan=? WHERE id=?");
        return $stmt->execute([$nama, $nim, $jurusan, $id]);
    }

    public function delete($id): bool {
        $stmt = $this->db->prepare("DELETE FROM mahasiswa WHERE id=?");
        return $stmt->execute([$id]);
    }
}
