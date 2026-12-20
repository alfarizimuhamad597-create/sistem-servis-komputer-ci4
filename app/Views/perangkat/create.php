<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3 class="fw-bold mb-3">Tambah Perangkat</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= base_url('perangkat/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Pelanggan</label>
                <select name="pelanggan_id" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php foreach ($pelanggan as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= esc($p['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis Perangkat</label>
                <input type="text" name="jenis" class="form-control" placeholder="Contoh: Laptop, PC Desktop, Printer" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Merek</label>
                <input type="text" name="merek" class="form-control" placeholder="Contoh: ASUS, Lenovo, HP" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tipe</label>
                <input type="text" name="tipe" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nomor Seri</label>
                <input type="text" name="nomor_seri" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('perangkat') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
