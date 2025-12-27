<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan Transaksi</h1>

        <!-- Button Export -->
        <div>
            <a href="<?= base_url('laporan/transaksi_pdf?' . http_build_query(['tanggal_awal' => $tanggal_awal, 'tanggal_akhir' => $tanggal_akhir])) ?>"
                class="btn btn-danger btn-sm" target="_blank">
                <i class="fas fa-file-pdf fa-sm"></i> Export PDF
            </a>
            <a href="<?= base_url('laporan/transaksi_excel?' . http_build_query(['tanggal_awal' => $tanggal_awal, 'tanggal_akhir' => $tanggal_akhir])) ?>"
                class="btn btn-success btn-sm">
                <i class="fas fa-file-excel fa-sm"></i> Export Excel
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-3">
        <div class="card-body">
            <form method="GET" action="<?= base_url('laporan/transaksi') ?>" class="form-inline">
                <div class="form-group mr-2">
                    <label class="mr-2">Dari:</label>
                    <input type="date" name="tanggal_awal"
                        value="<?= $tanggal_awal ?>"
                        class="form-control form-control-sm">
                </div>
                <div class="form-group mr-2">
                    <label class="mr-2">Sampai:</label>
                    <input type="date" name="tanggal_akhir"
                        value="<?= $tanggal_akhir ?>"
                        class="form-control form-control-sm">
                </div>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter fa-sm"></i> Filter
                </button>
                <a href="<?= base_url('laporan/transaksi') ?>" class="btn btn-secondary btn-sm ml-2">
                    <i class="fas fa-redo fa-sm"></i> Reset
                </a>
            </form>
        </div>
    </div>

    <!-- Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Tabel Transaksi</h6>
            <span class="text-muted">
                <i class="fas fa-exchange-alt fa-sm"></i> Total Transaksi: <?= count($transaksi) ?>
            </span>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th width="50">No</th>
                            <th width="750">Nama Barang</th>
                            <th width="100">Jenis</th>
                            <th width="80">Qty</th>
                            <th width="150">Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($transaksi)): ?>
                            <?php $no = 1;
                            foreach ($transaksi as $t): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="font-weight-bold"><?= $t->nama_barang ?></td>
                                    <td class="text-center">
                                        <?php if ($t->jenis == 'masuk'): ?>
                                            <span class="badge badge-success">Masuk</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Keluar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?= $t->quantity ?></td>
                                    <td class="text-center"><?= date('d-m-Y H:i', strtotime($t->created_at)) ?></td>
                                </tr>
                            <?php endforeach ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Belum ada data transaksi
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
<!-- End of Main COntent -->