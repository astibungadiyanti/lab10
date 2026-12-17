
<?php

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    echo "<p class='error'>ID barang tidak valid.</p>";
    return;
}

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM barang WHERE id_barang = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$barang = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$barang) {
    echo "<p class='error'>Barang tidak ditemukan.</p>";
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $harga = (int)($_POST['harga'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);

    if ($nama_barang === '' || $harga < 0 || $stok < 0) {
        echo "<p class='error'>Data tidak valid.</p>";
    } else {

        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE barang
             SET nama_barang = ?, harga = ?, stok = ?
             WHERE id_barang = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "siii",
            $nama_barang,
            $harga,
            $stok,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php?page=barang/list");
            exit;
        } else {
            echo "<p class='error'>Gagal mengubah data barang.</p>";
        }

        mysqli_stmt_close($stmt);
    }
}

?>

<section class="content">
    <h2>Ubah Barang</h2>

    <form method="POST">

        <label>Nama Barang</label>
        <input
            type="text"
            name="nama_barang"
            value="<?= e($barang['nama_barang']); ?>"
            required
        >

        <label>Harga</label>
        <input
            type="number"
            name="harga"
            min="0"
            value="<?= e($barang['harga']); ?>"
            required
        >

        <label>Stok</label>
        <input
            type="number"
            name="stok"
            min="0"
            value="<?= e($barang['stok']); ?>"
            required
        >

        <button type="submit" class="btn">
            Update Barang
        </button>

        <a href="index.php?page=barang/list" class="btn-cancel">
            Kembali
        </a>

    </form>
</section>
