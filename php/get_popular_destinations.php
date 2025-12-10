<?php
require_once '../db_conf.php';

// Query 6 destinasi dengan rating tertinggi
$sql = "SELECT d.id_destinasi, d.nama_destinasi, d.gambar, d.deskripsi,
               k.nama_kota, kat.nama_kategori,

               COALESCE(AVG(u.rating), 0) as avg_rating,
               COUNT(u.id_ulasan) as total_ulasan
               
        FROM destinasi d
        LEFT JOIN kota k ON d.id_kota = k.id_kota
        LEFT JOIN kategori kat ON d.id_kat = kat.id_kat
        LEFT JOIN ulasan u ON d.id_destinasi = u.id_destinasi
        GROUP BY d.id_destinasi
        ORDER BY avg_rating DESC, total_ulasan DESC
        LIMIT 6";

$result = $conn->query($sql);

$destinasi = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $destinasi[] = [
            'id' => $row['id_destinasi'],
            'nama' => $row['nama_destinasi'],
            'gambar' => $row['gambar'],
            'deskripsi' => $row['deskripsi'],
            'kota' => $row['nama_kota'],
            'kategori' => $row['nama_kategori'],
            'avg_rating' => round($row['avg_rating'], 1),
            'total_ulasan' => $row['total_ulasan']
        ];
    }
}

header('Content-Type: application/json');
echo json_encode(['success' => true, 'data' => $destinasi]);

$conn->close();
