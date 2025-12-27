<h3 align="center">LAPORAN TRANSAKSI</h3>
<hr>

<table width="100%" border="1" cellpadding="5" cellspacing="0">
    <tr bgcolor="#EEEEEE">
        <th width="35%">Barang</th>
        <th width="15%">Jenis</th>
        <th width="10%">Qty</th>
        <th width="25%">Tanggal</th>
    </tr>

    <?php foreach ($transaksi as $t): ?>
        <tr>
            <td><?= $t->nama_barang ?></td>
            <td align="center"><?= ucfirst($t->jenis) ?></td>
            <td align="center"><?= $t->quantity ?></td>
            <td align="center">
                <?= date('d-m-Y H:i', strtotime($t->created_at)) ?>
            </td>
        </tr>
    <?php endforeach ?>
</table>