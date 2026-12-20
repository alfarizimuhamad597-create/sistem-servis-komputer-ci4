<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3 class="fw-bold mb-3">Edit Teknisi</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= base_url('teknisi/update/' . $teknisi['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nama Teknisi</label>
                <input type="text" name="nama" class="form-control" value="<?= esc($teknisi['nama']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control" value="<?= esc($teknisi['no_telepon']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Spesialisasi</label>
                <input type="text" name="spesialisasi" class="form-control" value="<?= esc($teknisi['spesialisasi']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="aktif" <?= $teknisi['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="tidak aktif" <?= $teknisi['status'] == 'tidak aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= base_url('teknisi') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
