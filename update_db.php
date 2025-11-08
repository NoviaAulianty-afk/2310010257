<?php
$conn = new mysqli('localhost', 'root', '', 'db_2310010257');
if ($conn->connect_error) {
    echo 'Connection failed: ' . $conn->connect_error;
} else {
    echo 'Connected successfully' . PHP_EOL;
    // Already updated
    // Don't change id_mahasiswa to id if it's already primary key
    echo 'Table updated' . PHP_EOL;
    $result = $conn->query('DESCRIBE mahasiswa');
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . ' - ' . $row['Type'] . PHP_EOL;
    }
    $conn->close();
}
?>
