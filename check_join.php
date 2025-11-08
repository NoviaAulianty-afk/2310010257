<?php
$conn = new mysqli('localhost', 'root', '', 'db_2310010257');
if ($conn->connect_error) {
    echo 'Connection failed: ' . $conn->connect_error;
} else {
    echo 'Connected successfully' . PHP_EOL;
    $result = $conn->query('SELECT mahasiswa.*, prodi.nama_prodi FROM mahasiswa LEFT JOIN prodi ON mahasiswa.id_prodi = prodi.id_prodi LIMIT 5');
    while ($row = $result->fetch_assoc()) {
        echo implode(' | ', $row) . PHP_EOL;
    }
    $conn->close();
}
?>
