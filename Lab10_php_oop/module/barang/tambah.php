<?php
$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kategori = trim($_POST['kategori'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $gambar = trim($_POST['gambar'] ?? '');
    $harga_beli = $_POST['harga_beli'] ?? '';
    $harga_jual = $_POST['harga_jual'] ?? '';
    $stok = $_POST['stok'] ?? '';

    if (
        $kategori === '' ||
        $nama === '' ||
        !is_numeric($harga_beli) ||
        !is_numeric($harga_jual) ||
        !is_numeric($stok) ||
        $harga_beli < 0 ||
        $harga_jual < 0 ||
        $stok < 0
    ) {
        $pesan = "Data tidak valid!";
    } else {
        try {
            $db = new Database();

            $berhasil = $db->insertBarang(
                $kategori,
                $nama,
                $gambar,
                $harga_beli,
                $harga_jual,
                $stok
            );

            $db->close();

            if ($berhasil) {
                echo "<script>
                    alert('Barang berhasil ditambahkan!');
                    window.location.href='/lab10_php_oop/barang/index';
                </script>";
                exit;
            } else {
                $pesan = "Gagal menambahkan barang.";
            }
        } catch (Throwable $e) {
            $pesan = "Terjadi kesalahan saat menyimpan barang.";
        }
    }
}
?>

<section class="card">
    <h2>Tambah Barang</h2>

    <?php if ($pesan !== ""): ?>
        <p class="alert">
            <?= htmlspecialchars($pesan); ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <label>Kategori</label>
        <input type="text" name="kategori" required>

        <label>Nama Barang</label>
        <input type="text" name="nama" required>

        <label>Nama File Gambar (opsional)</label>
        <input type="text" name="gambar">

        <label>Harga Beli</label>
        <input type="number" name="harga_beli" min="0" required>

        <label>Harga Jual</label>
        <input type="number" name="harga_jual" min="0" required>

        <label>Stok</label>
        <input type="number" name="stok" min="0" required>

        <button type="submit" class="btn">
            Simpan Barang
        </button>

        <a href="/lab10_php_oop/barang/index" class="btn-cancel">
            Kembali
        </a>
    </form>
</section>