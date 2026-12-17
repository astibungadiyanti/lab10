<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    $barang = $db->getAllBarang();

    echo "<h2>Data Barang</h2>";

    if (count($barang) > 0) {
        foreach ($barang as $row) {
            echo htmlspecialchars($row['nama']) . "<br>";
        }
    } else {
        echo "Belum ada data barang.";
    }

    $db->close();

} catch (Throwable $e) {
    echo "Error: " . htmlspecialchars($e->getMessage());
}
?>