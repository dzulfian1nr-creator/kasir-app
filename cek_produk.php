<?php
include 'config.php';
$result = $conn->query("DESCRIBE produk");
while($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>
