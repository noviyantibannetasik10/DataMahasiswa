<?php
require __DIR__ . '/src/config/Database.php';
require __DIR__ . '/src/repositories/MahasiswaRepository.php';

use src\repositories\MahasiswaRepository;

$cfg = require 'config.php';
$repo = new MahasiswaRepository($cfg);
$data = $repo->all();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Mahasiswa</title>
<style>
body { font-family: Arial; margin: 40px; background: #f4f6f8; }
table { border-collapse: collapse; width: 80%; margin: auto; background: white; }
th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
th { background: #007bff; color: white; }
a { text-decoration: none; padding: 5px 10px; border-radius: 4px; }
.btn-tambah { background: green; color: white; }
.btn-edit { background: orange; color: white; }
.btn-hapus { background: red; color: white; }
</style>
</head>
<body>
<h2 align="center">📘 Data Mahasiswa</h2>
<p align="center"><a class="btn-tambah" href="tambah.php">Tambah Mahasiswa</a></p>

<table>
<tr>
    <th>ID</th><th>Nama</th><th>NIM</th><th>Jurusan</th><th>Aksi</th>
</tr>
<?php foreach ($data as $m): ?>
<tr>
    <td><?= $m['id'] ?></td>
    <td><?= htmlspecialchars($m['nama']) ?></td>
    <td><?= htmlspecialchars($m['nim']) ?></td>
    <td><?= htmlspecialchars($m['jurusan']) ?></td>
    <td>
        <a class="btn-edit" href="edit.php?id=<?= $m['id'] ?>">Edit</a>
        <a class="btn-hapus" href="hapus.php?id=<?= $m['id'] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
