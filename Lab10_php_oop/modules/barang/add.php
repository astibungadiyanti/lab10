<?php

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama_barang'] ?? '');
    $harga = $_POST['harga'] ?? '';
    $stok = $_POST['stok'] ?? '';

    if (
        $nama === '' ||
        !is_numeric($harga) ||
        !is_numeric($stok) ||
        $harga < 0 ||
        $stok < 0
    ) {

        $pesan = "Data tidak valid!";

    } else {

        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO barang
            (nama_barang, harga, stok)
            VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sdi",
            $nama,
            $harga,
            $stok
        );

        if (mysqli_stmt_execute($stmt)) {

            header("Location: index.php?page=barang/list");
            exit;

        } else {

            $pesan = "Gagal menambahkan barang.";

        }

        mysqli_stmt_close($stmt);
    }
}

?>

<section class="card">

    <h2>Tambah Barang</h2>

    <?php if ($pesan !== ""): ?>
        <div class="alert">
            <?php echo e($pesan); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Barang</label>

        <input type="text"
               name="nama_barang"
               placeholder="Masukkan nama barang"
               required>

        <label>Harga Barang</label>

        <input type="number"
               name="harga"
               min="0"
               step="0.01"
               placeholder="Masukkan harga barang"
               required>

        <label>Stok Barang</label>

        <input type="number"
               name="stok"
               min="0"
               placeholder="Masukkan stok barang"
               required>

        <button type="submit" class="btn">
            Simpan Barang
        </button>

        <a href="index.php?page=barang/list"
           class="btn-cancel">
            Kembali
        </a>

    </form>

</section>