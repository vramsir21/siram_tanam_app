<?php $this->load->view('inc/header'); ?>

<div class="container" style="max-width: 600px;">
    <h1 class="h3 fw-bold mb-4"><i class="bi bi-person-badge me-2 text-success"></i>Akses Akun Lokal</h1>

    <?php if ($this->session->flashdata('flash_error')): ?>
        <div class="alert alert-danger"><?= html_escape($this->session->flashdata('flash_error')) ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('flash_success')): ?>
        <div class="alert alert-success"><?= html_escape($this->session->flashdata('flash_success')) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-2">Masuk sebagai Tamu</h4>
            <p class="text-muted mb-4">Gunakan mode lokal untuk mencoba tampilan dashboard selama 3 hari tanpa registrasi akun.</p>

            <?= form_open('auth/guest') ?>
                <div class="mb-3">
                    <label for="nama_pengguna" class="form-label fw-semibold">Nama Pengguna</label>
                    <input type="text" class="form-control" id="nama_pengguna" name="nama_pengguna" placeholder="Contoh: Tamu Kebun" required>
                </div>

                <div class="mb-3">
                    <label for="nomor_hp" class="form-label fw-semibold">Nomor HP</label>
                    <input type="tel" class="form-control" id="nomor_hp" name="nomor_hp" placeholder="Contoh: 08123456789" required>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-door-open me-1"></i> Masuk Sebagai Tamu
                </button>
            <?= form_close() ?>

            <hr class="my-4">

            <p class="text-center text-muted mb-2">Ingin menyimpan data tanaman dan jadwal secara penuh?</p>
            <div class="d-grid gap-2">
                <a href="<?= site_url('login') ?>" class="btn btn-outline-success">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login Akun Terdaftar
                </a>
                <a href="<?= site_url('daftar') ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-person-plus me-1"></i> Daftar Akun Baru
                </a>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('inc/footer'); ?>
