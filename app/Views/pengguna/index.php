<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Pengelolaan Pengguna</h3>
    <a href="<?= base_url('pengguna/create') ?>" class="btn btn-primary">+ Tambah Pengguna</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($pengguna as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($row['nama']) ?></td>
                    <td><?= esc($row['username']) ?></td>
                    <td><span class="badge bg-<?= $row['role'] == 'admin' ? 'danger' : 'info' ?>"><?= ucfirst($row['role']) ?></span></td>
                    <td>
                        <a href="<?= base_url('pengguna/edit/' . $row['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?= base_url('pengguna/delete/' . $row['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pengguna ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
