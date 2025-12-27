<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Bar Chart
            </h6>
        </div>

        <div class="card-body">
            <div class="chart-bar">
                <canvas id="transaksiChart"></canvas>
            </div>
            <hr>
            <div class="text-center small text-muted">
                Data transaksi per bulan
            </div>
        </div>
    </div>

</div>
<!-- End MainContent -->
</div>
<script>
    window.chartTransaksi = {
        bulan: <?= $tanggal ?>,
        total: <?= $total ?>
    };
</script>