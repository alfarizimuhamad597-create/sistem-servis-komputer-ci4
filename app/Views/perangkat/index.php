<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Pengelolaan Perangkat</h3>
    <a href="<?= base_url('perangkat/create') ?>" class="btn btn-primary">+ Tambah Perangkat</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th>Pelanggan</th>
                    <th>Jenis</th>
                    <th>Merek</th>
                    <th>Tipe</th>
                    <th>Nomor Seri</th>
                    <th width="18%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($perangkat as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($row['nama_pelanggan']) ?></td>
                    <td><?= esc($row['jenis']) ?></td>
                    <td><?= esc($row['merek']) ?></td>
                    <td><?= esc($row['tipe']) ?></td>
                    <td><?= esc($row['nomor_seri']) ?></td>
                    <td>
                        <a href="<?= base_url('perangkat/edit/' . $row['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?= base_url('perangkat/delete/' . $row['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus perangkat ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
