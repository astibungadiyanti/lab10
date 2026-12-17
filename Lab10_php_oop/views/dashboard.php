<?php

$query = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM barang"
);

$data = mysqli_fetch_assoc($query);

?>

<section class="card">

    <h2>Dashboard</h2>

    <p>
        Selamat datang di aplikasi
        Manajemen Data Barang.
    </p>

    <div class="info-box">

        <h3>Total Data Barang</h3>

        <h1>
            <?php echo $data['total']; ?>
        </h1>

    </div>

    <a href="index.php?page=barang/list"
       class="btn">
        Lihat Data Barang
    </a>

</section>