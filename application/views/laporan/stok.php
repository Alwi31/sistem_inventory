<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan Stok Barang</h1>

        <!-- Button Export -->
        <div>
            <a href="<?= base_url('laporan/stok_pdf') ?>" class="btn btn-danger btn-sm" target="_blank">
                <i class="fas fa-file-pdf fa-sm"></i> Export PDF
            </a>
            <a href="<?= base_url('laporan/stok_excel') ?>" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel fa-sm"></i> Export Excel
            </a>
        </div>
    </div>

    <!-- Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Tabel Stok Barang</h6>
            <span class="text-muted">
                <i class="fas fa-boxes fa-sm"></i>
                Total Item: <?= count($barang) ?>
            </span>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%">
                    <thead class="thead-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Barang</th>
                            <th width="100">Stok</th>
                            <th width="120">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($barang)): ?>
                            <?php $no = 1;
                            foreach ($barang as $b): ?>

                                <?php
                                if ($b->stok <= 5) {
                                    $statusText = 'Menipis';
                                    $statusClass = 'badge-danger';
                                } elseif ($b->stok <= 20) {
                                    $statusText = 'Aman';
                                    $statusClass = 'badge-warning';
                                } else {
                                    $statusText = 'Banyak';
                                    $statusClass = 'badge-success';
                                }
                                ?>

                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="font-weight-bold"><?= $b->nama_barang ?></td>
                                    <td class="text-center"><?= $b->stok ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= $statusClass ?>">
                                            <?= $statusText ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    Belum ada data barang
                                </td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->