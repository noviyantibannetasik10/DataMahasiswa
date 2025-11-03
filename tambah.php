<?php
require __DIR__ . '/src/config/Database.php';
require __DIR__ . '/src/repositories/MahasiswaRepository.php';

use src\repositories\MahasiswaRepository;

$cfg = require 'config.php';
$repo = new MahasiswaRepository($cfg);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $repo->create($_POST['nama'], $_POST['nim'], $_POST['jurusan']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Mahasiswa</title>
<style>
body { font-family: Arial; margin: 40px; }
form { width: 300px; margin: auto; display: flex; flex-direction: column; gap: 10px; }
input, button { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
button { background: green; color: white; cursor: pointer; }
</style>
</head>
<body>
<h2 align="center">Tambah Mahasiswa</h2>
<form method="post">
    <input type="text" name="nama" placeholder="Nama" required>
    <input type="text" name="nim" placeholder="NIM" required>
    <input type="text" name="jurusan" placeholder="Jurusan" required>
    <button type="submit">Simpan</button>
</form>
</body>
</html>
