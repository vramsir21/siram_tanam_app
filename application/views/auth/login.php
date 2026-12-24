<?php $this->load->view('inc/header_auth'); ?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-sm border-0" style="width: 100%; max-width: 440px;">
        <div class="card-body p-4">
            <h3 class="text-center fw-bold mb-4 text-success">
                <i class="bi bi-droplet-half me-2"></i>Login Smart Siram
            </h3>

            <?php if ($this->session->flashdata('flash_error')): ?>
                <div class="alert alert-danger"><?= html_escape($this->session->flashdata('flash_error')) ?></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('flash_success')): ?>
                <div class="alert alert-success"><?= html_escape($this->session->flashdata('flash_success')) ?></div>
            <?php endif; ?>

            <?= form_open('auth/login') ?>
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Contoh: demo@smartsiram.local" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password" aria-label="Tampilkan atau sembunyikan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-success w-100 mt-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            <?= form_close() ?>

            <p class="mt-4 text-center text-muted mb-0">
                Belum punya akun? <a href="<?= site_url('auth/daftar') ?>">Daftar di sini</a>
            </p>

            <hr class="my-4">
            <a href="<?= site_url('akun_lokal') ?>" class="btn btn-outline-secondary w-100">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Akun Lokal
            </a>
        </div>
    </div>
</div>

<?php $this->load->view('inc/footer_auth'); ?>
