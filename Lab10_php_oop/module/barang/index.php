<?php
$db = new Database();
$barang = $db->getAllBarang();
?>

<section class="card">
    <h2>Data Barang</h2>
    <p>Daftar seluruh barang yang tersedia.</p>

    <a href="/lab10_php_oop/barang/tambah" class="btn">
        + Tambah Barang
    </a>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th>Harga Beli</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($barang) > 0): ?>
                    <?php $no = 1; ?>

                    <?php foreach ($barang as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama']); ?></td>
                            <td><?= htmlspecialchars($row['kategori']); ?></td>
                            <td>Rp <?= number_format($row['harga_jual']); ?></td>
                            <td>Rp <?= number_format($row['harga_beli']); ?></td>
                            <td><?= htmlspecialchars($row['stok']); ?></td>
                            <td>
                                <a href="/lab10_php_oop/barang/ubah?id=<?= (int)$row['id_barang']; ?>">
                                    Ubah
                                </a>
                                |
                                <a href="/lab10_php_oop/barang/hapus?id=<?= (int)$row['id_barang']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?');">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="7">Belum ada data barang.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php $db->close(); ?>