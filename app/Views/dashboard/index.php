<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
  <div>
    <h1 class="h4 mb-1">Dashboard Al Service</h1>
    <p class="text-secondary mb-0 small">Ringkasan data master sistem informasi servis komputer.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('perangkat/create') ?>" class="btn btn-primary btn-sm">
      <i class="bi bi-plus-lg me-1"></i>Tambah Perangkat
    </a>
    <a href="<?= base_url('pelanggan/create') ?>" class="btn btn-outline-primary btn-sm">
      <i class="bi bi-person-plus me-1"></i>Tambah Pelanggan
    </a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg">
    <div class="card stat-card h-100">
      <div class="card-body">
        <div class="text-secondary small mb-1">Pelanggan</div>
        <div class="h3 mb-2"><?= esc($totalPelanggan) ?></div>
        <a href="<?= base_url('pelanggan') ?>" class="small text-decoration-none">Lihat data <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg">
    <div class="card stat-card h-100">
      <div class="card-body">
        <div class="text-secondary small mb-1">Perangkat</div>
        <div class="h3 mb-2"><?= esc($totalPerangkat) ?></div>
        <a href="<?= base_url('perangkat') ?>" class="small text-decoration-none">Lihat data <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg">
    <div class="card stat-card h-100">
      <div class="card-body">
        <div class="text-secondary small mb-1">Teknisi</div>
        <div class="h3 mb-2"><?= esc($totalTeknisi) ?></div>
        <a href="<?= base_url('teknisi') ?>" class="small text-decoration-none">Lihat data <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg">
    <div class="card stat-card h-100">
      <div class="card-body">
        <div class="text-secondary small mb-1">Suku Cadang</div>
        <div class="h3 mb-2"><?= esc($totalSukuCadang) ?></div>
        <a href="<?= base_url('suku-cadang') ?>" class="small text-decoration-none">Lihat data <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg">
    <div class="card stat-card h-100">
      <div class="card-body">
        <div class="text-secondary small mb-1">Pengguna</div>
        <div class="h3 mb-2"><?= esc($totalPengguna) ?></div>
        <a href="<?= base_url('pengguna') ?>" class="small text-decoration-none">Lihat data <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h2 class="panel-title">Perangkat Terbaru</h2>
        <a href="<?= base_url('perangkat') ?>" class="btn btn-light btn-sm">Semua</a>
      </div>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Perangkat</th>
              <th>Pelanggan</th>
              <th>No. Seri</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($perangkatTerbaru)): ?>
              <tr><td colspan="3"><div class="empty-state"><i class="bi bi-pc-display"></i>Belum ada data perangkat.</div></td></tr>
            <?php else: ?>
              <?php foreach ($perangkatTerbaru as $row): ?>
                <tr>
                  <td>
                    <div class="fw-semibold"><?= esc($row['merek'] ?? '-') ?> <?= esc($row['tipe'] ?? '') ?></div>
                    <div class="small text-secondary"><?= esc($row['jenis'] ?? '-') ?></div>
                  </td>
                  <td><?= esc($row['nama_pelanggan'] ?? '-') ?></td>
                  <td><code><?= esc($row['nomor_seri'] ?? '-') ?></code></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card h-100">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h2 class="panel-title">Stok Suku Cadang Menipis</h2>
        <a href="<?= base_url('suku-cadang') ?>" class="btn btn-light btn-sm">Kelola</a>
      </div>
      <div class="card-body p-0">
        <?php if (empty($stokMenipis)): ?>
          <div class="empty-state"><i class="bi bi-check2-circle"></i>Semua stok suku cadang aman.</div>
        <?php else: ?>
          <ul class="list-group list-group-flush">
            <?php foreach ($stokMenipis as $item): ?>
              <li class="list-group-item d-flex align-items-center justify-content-between px-4 py-3">
                <div>
                  <div class="fw-semibold"><?= esc($item['nama'] ?? '-') ?></div>
                  <div class="small text-secondary"><?= esc($item['kode'] ?? '-') ?></div>
                </div>
                <span class="badge bg-warning-subtle text-warning-emphasis">Sisa <?= esc($item['stok'] ?? 0) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
