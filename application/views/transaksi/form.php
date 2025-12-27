<div class="container-fluid px-4">

    <!-- Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Transaksi</h1>
        <a href="<?= base_url('transaksi') ?>" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- Flash Error -->
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <?= $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Card Form -->
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11">
            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Form Transaksi Barang
                    </h6>
                </div>

                <div class="card-body">
                    <form action="<?= base_url('transaksi/simpan') ?>" method="POST">

                        <!-- Barang -->
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">
                                Barang <span class="text-danger">*</span>
                            </label>
                            <div class="col-sm-9">
                                <select name="id_barang" class="form-select" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach ($barang as $b): ?>
                                        <option value="<?= $b->id ?>">
                                            <?= $b->nama_barang ?> (Stok: <?= $b->stok ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">
                                    Pilih barang yang akan ditransaksikan
                                </small>
                            </div>
                        </div>

                        <!-- Jenis & Quantity -->
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">
                                Jenis Transaksi <span class="text-danger">*</span>
                            </label>
                            <div class="col-sm-3">
                                <select name="jenis" class="form-select" required>
                                    <option value="masuk">Barang Masuk</option>
                                    <option value="keluar">Barang Keluar</option>
                                </select>
                            </div>

                            <label class="col-sm-2 col-form-label text-sm-end">
                                Quantity <span class="text-danger">*</span>
                            </label>
                            <div class="col-sm-4">
                                <input type="number"
                                    name="quantity"
                                    class="form-control"
                                    min="1"
                                    placeholder="0"
                                    required>
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">
                                Keterangan
                            </label>
                            <div class="col-sm-9">
                                <textarea name="keterangan"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Catatan tambahan (opsional)"></textarea>
                            </div>
                        </div>

                        <!-- Divider -->
                        <hr class="my-4">

                        <!-- Buttons -->
                        <div class="row">
                            <div class="col-sm-9 offset-sm-3">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-2"></i>
                                    Simpan Transaksi
                                </button>
                                <a href="<?= base_url('transaksi') ?>" class="btn btn-secondary px-4">
                                    <i class="fas fa-times me-2"></i>
                                    Batal
                                </a>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

</div>