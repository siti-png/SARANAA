<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800"><?= isset($title) ? $title : 'Laporan Penjualan'; ?></h1>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= $success; ?></div>
    <?php endif; ?>

    <!-- Filter Tanggal -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="get" id="filterForm" action="<?= base_url('laporan_penjualan'); ?>">
                <div class="row">   
                    <div class="col-md-4">
                        <label>Dari Tanggal</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" value="<?= set_value('tanggal_mulai', $tanggal_mulai); ?>">
                    </div>
                    <div class="col-md-4">
                        <label>Sampai Tanggal</label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" value="<?= set_value('tanggal_selesai', $tanggal_selesai); ?>">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">Tampilkan</button>

                        <!-- tombol export sebelah tombol Tampilkan -->
                        <button type="button" id="btnExport" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                        <tr>
                            <th width="60">No</th>
                            <th>Tanggal</th>
                            <th>Nama Pelanggan</th>
                            <th>Nama Produk</th>
                            <th class="text-right">Total Harga</th>
                            <th width="120">Struk</th>
                        </tr>
                    <tbody>
                        <?php if (!empty($laporan)) : ?>
                            <?php $no = 1;
                            foreach ($laporan as $l) : ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= !empty($l->TanggalPenjualan) ? date('d-m-Y', strtotime($l->TanggalPenjualan)) : '-'; ?></td>
                                    <td>
                                        <?= !empty($l->NamaPelanggan) ? html_escape($l->NamaPelanggan) : '-'; ?>
                                    </td>
                                    <td>
                                        <?= !empty($l->ProdukList) ? html_escape($l->ProdukList) : '-'; ?>
                                    </td>
                                    <td class="text-right">Rp <?= number_format((float)$l->TotalHarga, 0, ',', '.'); ?></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('laporan_penjualan/cetak/' . $l->PenjualanID); ?>" target="_blank" class="btn btn-sm btn-primary">
                                            <i class="fas fa-print"></i> Struk
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">Tidak ada data penjualan</td> <!-- sesuaikan colspan -->
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
    document.getElementById('btnExport').addEventListener('click', function() {
        var start = document.getElementById('tanggal_mulai').value || '';
        var end = document.getElementById('tanggal_selesai').value || '';
        var url = '<?= base_url('laporan_penjualan/export'); ?>' + '?tanggal_mulai=' + encodeURIComponent(start) + '&tanggal_selesai=' + encodeURIComponent(end);
        window.location.href = url;
    });
</script>