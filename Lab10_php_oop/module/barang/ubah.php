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
        $berhasil = $db->updateBarang(
            $id,
            $kategori,
            $nama,
            $gambar,
            $harga_beli,
            $harga_jual,
            $stok
        );

        if ($berhasil) {
            $db->close();

            echo "<script>
                alert('Barang berhasil diubah!');
                window.location.href='/lab10_php_oop/barang/index';
            </script>";
            exit;
        } else {
            $pesan = "Gagal mengubah barang.";
        }
    }

    // Menampilkan kembali input jika validasi gagal
    $barang['kategori'] = $kategori;
    $barang['nama'] = $nama;
    $barang['gambar'] = $gambar;
    $barang['harga_beli'] = $harga_beli;
    $barang['harga_jual'] = $harga_jual;
    $barang['stok'] = $stok;
}

$form = new Form(
    "/lab10_php_oop/barang/ubah?id=" . $id,
    "Simpan Perubahan"
);

$form->addField("kategori", "Kategori", "text", [], $barang['kategori']);
$form->addField("nama", "Nama Barang", "text", [], $barang['nama']);
$form->addField("gambar", "Nama File Gambar", "text", [], $barang['gambar']);
$form->addField("harga_beli", "Harga Beli", "number", [], $barang['harga_beli']);
$form->addField("harga_jual", "Harga Jual", "number", [], $barang['harga_jual']);
$form->addField("stok", "Stok", "number", [], $barang['stok']);
?>

<section class="card">
    <h2>Ubah Barang</h2>

    <?php if ($pesan !== ""): ?>
        <p class="alert">
            <?= htmlspecialchars($pesan); ?>
        </p>
    <?php endif; ?>

    <?php $form->displayForm(); ?>

    <a href="/lab10_php_oop/barang/index" class="btn-cancel">
        Kembali
    </a>
</section>

<?php $db->close(); ?>