<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'Sistem Informasi Servis Komputer' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="bg-dark text-white p-3 min-vh-100" style="width: 240px;">
            <h5 class="mb-4 fw-bold text-center">Servis Komputer</h5>
            <ul class="nav nav-pills flex-column gap-1">
                <li class="nav-item">
                    <a href="<?= base_url('pengguna') ?>" class="nav-link text-white <?= uri_string() == 'pengguna' || str_starts_with(uri_string(), 'pengguna/') ? 'active' : '' ?>">Pengelolaan Pengguna</a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('teknisi') ?>" class="nav-link text-white <?= uri_string() == 'teknisi' || str_starts_with(uri_string(), 'teknisi/') ? 'active' : '' ?>">Pengelolaan Teknisi</a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('suku-cadang') ?>" class="nav-link text-white <?= uri_string() == 'suku-cadang' || str_starts_with(uri_string(), 'suku-cadang/') ? 'active' : '' ?>">Pengelolaan Suku Cadang</a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('pelanggan') ?>" class="nav-link text-white <?= uri_string() == 'pelanggan' || str_starts_with(uri_string(), 'pelanggan/') ? 'active' : '' ?>">Pengelolaan Pelanggan</a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('perangkat') ?>" class="nav-link text-white <?= uri_string() == 'perangkat' || str_starts_with(uri_string(), 'perangkat/') ? 'active' : '' ?>">Pengelolaan Perangkat</a>
                </li>
            </ul>
        </div>

        <!-- Konten Utama -->
        <div class="flex-grow-1 p-4">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
