<?php
require __DIR__ . '/src/config/Database.php';
require __DIR__ . '/src/repositories/MahasiswaRepository.php';

use src\repositories\MahasiswaRepository;

$cfg = require 'config.php';
$repo = new MahasiswaRepository($cfg);

$id = $_GET['id'] ?? null;
$m = $repo->find($id);
if (!$m) die("Data tidak ditemukan!");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $repo->update($id, $_POST['nama'], $_POST['nim'], $_POST['jurusan']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Mahasiswa</title>
<style>
body { font-family: Arial; margin: 40px; }
form { width: 300px; margin: auto; display: flex; flex-direction: column; gap: 10px; }
input, button { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
button { background: orange; color: white; cursor: pointer; }
</style>
</head>
<body>
<h2 align="center">Edit Mahasiswa</h2>
<form method="post">
    <input type="text" name="nama" value="<?= htmlspecialchars($m['nama']) ?>" required>
    <input type="text" name="nim" value="<?= htmlspecialchars($m['nim']) ?>" required>
    <input type="text" name="jurusan" value="<?= htmlspecialchars($m['jurusan']) ?>" required>
    <button type="submit">Update</button>
</form>
</body>
</html>
