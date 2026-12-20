<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3 class="fw-bold mb-3">Edit Pengguna</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= base_url('pengguna/update/' . $pengguna['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= esc($pengguna['nama']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="<?= esc($pengguna['username']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password <small class="text-muted">(kosongkan jika tidak ingin diubah)</small></label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="admin" <?= $pengguna['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="petugas" <?= $pengguna['role'] == 'petugas' ? 'selected' : '' ?>>Petugas</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= base_url('pengguna') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
