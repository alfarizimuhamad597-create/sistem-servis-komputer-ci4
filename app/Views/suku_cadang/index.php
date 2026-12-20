<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Pengelolaan Suku Cadang</h3>
    <a href="<?= base_url('suku-cadang/create') ?>" class="btn btn-primary">+ Tambah Suku Cadang</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th>Kode</th>
                    <th>Nama Suku Cadang</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($suku_cadang as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($row['kode']) ?></td>
                    <td><?= esc($row['nama']) ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td><?= esc($row['stok']) ?></td>
                    <td>
                        <a href="<?= base_url('suku-cadang/edit/' . $row['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?= base_url('suku-cadang/delete/' . $row['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus suku cadang ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
