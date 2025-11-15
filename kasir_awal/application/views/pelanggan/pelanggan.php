<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <a href="<?= base_url('pelanggan/tambah'); ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Pelanggan
    </a>

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Nama Pelanggan</th>
                        <th>Alamat</th>
                        <th>Nomor Telepon</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($pelanggan as $p): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= isset($p['NamaPelanggan']) ? $p['NamaPelanggan'] : '-'; ?></td>
                            <td><?= isset($p['Alamat']) ? $p['Alamat'] : '-'; ?></td>
                            <td><?= isset($p['NomorTelepon']) ? $p['NomorTelepon'] : '-'; ?></td>
                            <td>
                                <a href="<?= base_url('pelanggan/edit/' . $p['PelangganID']); ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="<?= base_url('pelanggan/hapus/' . $p['PelangganID']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pelanggan ini?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>