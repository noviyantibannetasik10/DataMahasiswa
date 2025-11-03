<?php
require __DIR__ . '/src/config/Database.php';
require __DIR__ . '/src/repositories/MahasiswaRepository.php';

use src\repositories\MahasiswaRepository;

$cfg = require 'config.php';
$repo = new MahasiswaRepository($cfg);

if (isset($_GET['id'])) {
    $repo->delete($_GET['id']);
}
header("Location: index.php");
exit;
