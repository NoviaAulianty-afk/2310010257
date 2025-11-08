<?php
$conn = new mysqli('localhost', 'root', '', 'db_2310010257');
if ($conn->connect_error) {
    echo 'Connection failed: ' . $conn->connect_error;
} else {
    echo 'Connected successfully' . PHP_EOL;
    $result = $conn->query('SELECT * FROM mahasiswa LIMIT 5');
    while ($row = $result->fetch_assoc()) {
        echo implode(' | ', $row) . PHP_EOL;
    }
    echo PHP_EOL;
    $result2 = $conn->query('SELECT * FROM prodi LIMIT 5');
    while ($row = $result2->fetch_assoc()) {
        echo implode(' | ', $row) . PHP_EOL;
    }
    $conn->close();
}
?>
