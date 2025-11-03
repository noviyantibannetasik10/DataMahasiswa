<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require __DIR__ . '/src/config/Database.php';
require __DIR__ . '/src/repositories/MahasiswaRepository.php';

use src\repositories\MahasiswaRepository;

$cfg = require 'config.php';
$repo = new MahasiswaRepository($cfg);

$method = $_SERVER['REQUEST_METHOD'];
parse_str($_SERVER['QUERY_STRING'] ?? '', $query);

switch ($method) {
    case 'GET':
        if (isset($query['id'])) {
            $data = $repo->find($query['id']);
            echo json_encode($data ?: ["error" => "Data tidak ditemukan"]);
        } else {
            echo json_encode($repo->all());
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        if ($input && $repo->create($input['nama'], $input['nim'], $input['jurusan'])) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["error" => "Gagal menambah data"]);
        }
        break;

    case 'PUT':
        if (!isset($query['id'])) {
            echo json_encode(["error" => "ID diperlukan"]);
            break;
        }
        $input = json_decode(file_get_contents("php://input"), true);
        if ($repo->update($query['id'], $input['nama'], $input['nim'], $input['jurusan'])) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["error" => "Gagal memperbarui data"]);
        }
        break;

    case 'DELETE':
        if (!isset($query['id'])) {
            echo json_encode(["error" => "ID diperlukan"]);
            break;
        }
        if ($repo->delete($query['id'])) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["error" => "Gagal menghapus data"]);
        }
        break;

    default:
        echo json_encode(["error" => "Metode tidak didukung"]);
}
