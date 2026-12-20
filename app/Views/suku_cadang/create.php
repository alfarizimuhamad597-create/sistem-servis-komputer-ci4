<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3 class="fw-bold mb-3">Tambah Suku Cadang</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= base_url('suku-cadang/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Kode Suku Cadang</label>
                <input type="text" name="kode" class="form-control" placeholder="Contoh: SC-001" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Suku Cadang</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: RAM DDR4 8GB" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('suku-cadang') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
