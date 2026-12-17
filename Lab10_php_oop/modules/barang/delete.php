<?php

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_input(
        INPUT_POST,
        'id_barang',
        FILTER_VALIDATE_INT
    );

    if (!$id || $id < 1) {

        $pesan = "ID barang tidak valid.";

    } else {

        $stmt = mysqli_prepare(
            $koneksi,
            "DELETE FROM barang WHERE id_barang = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {

            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $pesan = "Barang berhasil dihapus!";
            } else {
                $pesan = "Data barang tidak ditemukan.";
            }

        } else {

            $pesan = "Gagal menghapus barang.";

        }

        mysqli_stmt_close($stmt);
    }

} else {

    $pesan = "Permintaan penghapusan tidak valid.";

}

?>

<section class="card">

    <h2>Hapus Barang</h2>

    <div class="alert">
        <?php echo e($pesan); ?>
    </div>

    <a href="index.php?page=barang/list"
       class="btn">
        Kembali ke Data Barang
    </a>

</section>