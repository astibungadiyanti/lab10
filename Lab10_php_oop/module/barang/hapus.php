<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    echo "<p>ID barang tidak valid.</p>";
    return;
}

$db = new Database();
$barang = $db->getBarangById($id);

if (!$barang) {
    $db->close();
    echo "<p>Data barang tidak ditemukan.</p>";
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $berhasil = $db->deleteBarang($id);

    $db->close();

    if ($berhasil) {
        echo "<script>
            alert('Barang berhasil dihapus!');
            window.location.href='/lab10_php_oop/barang/index';
        </script>";
    } else {
        echo "<p>Gagal menghapus barang.</p>";
    }

    exit;
}
?>

<section class="card">
    <h2>Hapus Barang</h2>

    <p>
        Apakah kamu yakin ingin menghapus barang
        <strong><?= htmlspecialchars($barang['nama']); ?></strong>?
    </p>

    <form method="POST">
        <button type="submit">Ya, Hapus</button>
    </form>

    <a href="/lab10_php_oop/barang/index">Batal</a>
</section>

<?php $db->close(); ?>