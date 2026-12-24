<?php $this->load->view('inc/header_auth'); ?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-sm border-0" style="width: 100%; max-width: 480px;">
        <div class="card-body text-center p-4">
            <h2 class="fw-bold mb-3 text-danger">
                <i class="bi bi-hourglass-bottom me-2"></i>Masa Trial Habis
            </h2>
            <p class="mb-4 text-muted">
                Masa percobaan akun lokal Anda sudah <strong>berakhir</strong>.
                Untuk melanjutkan, silakan daftar akun baru atau login jika sudah memiliki akun.
            </p>
            <div class="d-grid gap-2">
                <a href="<?= site_url('auth/daftar') ?>" class="btn btn-success">
                    <i class="bi bi-person-plus me-1"></i> Daftar Akun
                </a>
                <a href="<?= site_url('auth/login') ?>" class="btn btn-outline-success">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </a>
            </div>
            <hr class="my-3">
            <a href="<?= site_url('akun_lokal') ?>" class="btn btn-outline-secondary w-100">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Akun Lokal
            </a>
        </div>
    </div>
</div>

<?php $this->load->view('inc/footer_auth'); ?>
