<?php $this->load->view('inc/header_auth'); ?>

<div class="container d-flex justify-content-center align-items-center py-4" style="min-height: 100vh;">
    <div class="card shadow-sm border-0" style="width: 100%; max-width: 500px;">
        <div class="card-body p-4">
            <h3 class="text-center fw-bold mb-4 text-success">
                <i class="bi bi-person-plus me-2"></i>Daftar Akun Baru
            </h3>

            <?php if ($this->session->flashdata('flash_error')): ?>
                <div class="alert alert-danger"><?= html_escape($this->session->flashdata('flash_error')) ?></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('flash_success')): ?>
                <div class="alert alert-success"><?= html_escape($this->session->flashdata('flash_success')) ?></div>
            <?php endif; ?>

            <?= form_open('auth/daftar') ?>
                <div class="mb-3">
                    <label for="nama_pengguna" class="form-label fw-semibold">Nama Pengguna</label>
                    <input type="text" class="form-control" id="nama_pengguna" name="nama_pengguna" placeholder="Contoh: Budi Santoso" required>
                </div>
                <div class="mb-3">
                    <label for="no_hp" class="form-label fw-semibold">Nomor HP</label>
                    <input type="tel" class="form-control" id="no_hp" name="no_hp" placeholder="Contoh: 08123456789" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Contoh: user@email.com" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password (minimal 8 karakter)</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" minlength="8" placeholder="Minimal 8 karakter" required>
                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password" aria-label="Tampilkan atau sembunyikan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="password_confirm" class="form-label fw-semibold">Konfirmasi Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password_confirm" name="password_confirm" minlength="8" placeholder="Ulangi password" required>
                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password_confirm" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-success w-100 mt-2">
                    <i class="bi bi-check-circle me-1"></i> Daftar Sekarang
                </button>
            <?= form_close() ?>

            <p class="mt-4 text-center text-muted mb-0">
                Sudah punya akun? <a href="<?= site_url('auth/login') ?>">Login di sini</a>
            </p>
            <hr class="my-4">
            <a href="<?= site_url('akun_lokal') ?>" class="btn btn-outline-secondary w-100">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Akun Lokal
            </a>
        </div>
    </div>
</div>

<?php $this->load->view('inc/footer_auth'); ?>
