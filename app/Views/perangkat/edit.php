<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3 class="fw-bold mb-3">Edit Perangkat</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= base_url('perangkat/update/' . $perangkat['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Pelanggan</label>
                <select name="pelanggan_id" class="form-select" required>
                    <?php foreach ($pelanggan as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $perangkat['pelanggan_id'] == $p['id'] ? 'selected' : '' ?>><?= esc($p['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis Perangkat</label>
                <input type="text" name="jenis" class="form-control" value="<?= esc($perangkat['jenis']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Merek</label>
                <input type="text" name="merek" class="form-control" value="<?= esc($perangkat['merek']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tipe</label>
                <input type="text" name="tipe" class="form-control" value="<?= esc($perangkat['tipe']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nomor Seri</label>
                <input type="text" name="nomor_seri" class="form-control" value="<?= esc($perangkat['nomor_seri']) ?>">
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= base_url('perangkat') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
