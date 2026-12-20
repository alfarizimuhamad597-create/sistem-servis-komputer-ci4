<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Pengelolaan Pelanggan</h3>
    <a href="<?= base_url('pelanggan/create') ?>" class="btn btn-primary">+ Tambah Pelanggan</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Pelanggan</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($pelanggan as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($row['nama']) ?></td>
                    <td><?= esc($row['no_telepon']) ?></td>
                    <td><?= esc($row['alamat']) ?></td>
                    <td>
                        <a href="<?= base_url('pelanggan/edit/' . $row['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?= base_url('pelanggan/delete/' . $row['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
