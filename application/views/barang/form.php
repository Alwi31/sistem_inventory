<div class="container-fluid px-4">

    <!-- Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-4">
        <h1 class="h3 mb-0 text-gray-800">
            <?= isset($barang) ? 'Edit Barang' : 'Tambah Barang' ?>
        </h1>
        <a href="<?= base_url('barang') ?>" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- Flash Message -->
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
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Form Data Barang
                    </h6>
                </div>
                <div class="card-body">
                    <form action="<?= isset($barang) ? base_url('barang/update/' . $barang->id) : base_url('barang/simpan') ?>"
                        method="POST">

                        <!-- Kode Barang (Width Pendek) -->
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">
                                Kode Barang <span class="text-danger">*</span>
                            </label>
                            <div class="col-sm-4">
                                <input type="text"
                                    name="kode_barang"
                                    class="form-control"
                                    value="<?= isset($barang) ? $barang->kode_barang : set_value('kode_barang') ?>"
                                    placeholder="Contoh: BRG001"
                                    required>
                                <small class="form-text text-muted">Kode unik barang</small>
                            </div>
                        </div>

                        <!-- Nama Barang -->
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">
                                Nama Barang <span class="text-danger">*</span>
                            </label>
                            <div class="col-sm-9">
                                <input type="text"
                                    name="nama_barang"
                                    class="form-control"
                                    value="<?= isset($barang) ? $barang->nama_barang : set_value('nama_barang') ?>"
                                    placeholder="Contoh: Laptop Asus ROG"
                                    required>
                            </div>
                        </div>

                        <!-- Satuan & Stok (Side by Side) -->
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">
                                Satuan <span class="text-danger">*</span>
                            </label>
                            <div class="col-sm-3">
                                <select name="satuan" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Unit" <?= (isset($barang) && $barang->satuan == 'Unit') ? 'selected' : '' ?>>Unit</option>
                                    <option value="Pcs" <?= (isset($barang) && $barang->satuan == 'Pcs') ? 'selected' : '' ?>>Pcs</option>
                                    <option value="Box" <?= (isset($barang) && $barang->satuan == 'Box') ? 'selected' : '' ?>>Box</option>
                                    <option value="Pack" <?= (isset($barang) && $barang->satuan == 'Pack') ? 'selected' : '' ?>>Pack</option>
                                </select>
                            </div>

                            <label class="col-sm-2 col-form-label text-sm-end">
                                Stok <span class="text-danger">*</span>
                            </label>
                            <div class="col-sm-4">
                                <input type="number"
                                    name="stok"
                                    class="form-control"
                                    value="<?= isset($barang) ? $barang->stok : set_value('stok') ?>"
                                    placeholder="0"
                                    min="0"
                                    required>
                            </div>
                        </div>

                        <!-- Harga Beli & Harga Jual (Side by Side) -->
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">
                                Harga Beli <span class="text-danger">*</span>
                            </label>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number"
                                        name="harga_beli"
                                        class="form-control"
                                        value="<?= isset($barang) ? $barang->harga_beli : set_value('harga_beli') ?>"
                                        placeholder="0"
                                        min="0"
                                        required>
                                </div>
                            </div>

                            <label class="col-sm-1 col-form-label text-sm-end">
                                Harga Jual <span class="text-danger">*</span>
                            </label>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number"
                                        name="harga_jual"
                                        class="form-control"
                                        value="<?= isset($barang) ? $barang->harga_jual : set_value('harga_jual') ?>"
                                        placeholder="0"
                                        min="0"
                                        required>
                                </div>
                            </div>
                        </div>

                        <!-- Divider -->
                        <hr class="my-4">

                        <!-- Buttons -->
                        <div class="row">
                            <div class="col-sm-9 offset-sm-3">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-2"></i>
                                    Simpan
                                </button>
                                <a href="<?= base_url('barang') ?>" class="btn btn-secondary px-4">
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