<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3 class="fw-bold mb-3">Edit Suku Cadang</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= base_url('suku-cadang/update/' . $suku_cadang['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Kode Suku Cadang</label>
                <input type="text" name="kode" class="form-control" value="<?= esc($suku_cadang['kode']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Suku Cadang</label>
                <input type="text" name="nama" class="form-control" value="<?= esc($suku_cadang['nama']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="<?= esc($suku_cadang['harga']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" value="<?= esc($suku_cadang['stok']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= base_url('suku-cadang') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
