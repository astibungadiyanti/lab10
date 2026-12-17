<?php

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM barang ORDER BY id_barang DESC"
);

?>

<section class="card">

    <h2>Data Barang</h2>

    <p>Daftar seluruh barang yang tersedia.</p>

    <a href="index.php?page=barang/add"
       class="btn">
        + Tambah Barang
    </a>

    <div class="table-responsive">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $no = 1;

                if (mysqli_num_rows($query) > 0):

                    while ($row = mysqli_fetch_assoc($query)):
                ?>

                <tr>

                    <td><?php echo $no++; ?></td>

                    <td>
                        <?php echo e($row['nama_barang']); ?>
                    </td>

                    <td>
                        <?php echo formatRupiah($row['harga']); ?>
                    </td>

                    <td>
                        <?php echo e($row['stok']); ?>
                    </td>

                    <td>

                        <a href="index.php?page=barang/edit&id=<?php echo $row['id_barang']; ?>"
                           class="btn-edit">
                            Ubah
                        </a>

                        <form method="POST"
                              action="index.php?page=barang/delete"
                              class="form-inline"
                              onsubmit="return confirm('Yakin ingin menghapus barang?')">

                            <input type="hidden"
                                   name="id_barang"
                                   value="<?php echo $row['id_barang']; ?>">

                            <button type="submit"
                                    class="btn-delete">
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

                <?php
                    endwhile;

                else:
                ?>

                <tr>
                    <td colspan="5">
                        Belum ada data barang.
                    </td>
                </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>