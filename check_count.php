<?php
$conn = new mysqli('localhost', 'root', '', 'db_2310010257');
if ($conn->connect_error) {
    echo 'Connection failed: ' . $conn->connect_error;
} else {
    echo 'Connected successfully' . PHP_EOL;
    $result = $conn->query('SELECT COUNT(*) as count FROM mahasiswa');
    $row = $result->fetch_assoc();
    echo 'Mahasiswa count: ' . $row['count'] . PHP_EOL;
    $result2 = $conn->query('SELECT COUNT(*) as count FROM prodi');
    $row2 = $result2->fetch_assoc();
    echo 'Prodi count: ' . $row2['count'] . PHP_EOL;
    $conn->close();
}
?>
