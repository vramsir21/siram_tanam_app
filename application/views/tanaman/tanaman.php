<?php $this->load->view('inc/header'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0"><i class="bi bi-flower1 me-2 text-success"></i>Data Tanaman</h1>
    <?php if (empty($is_guest)): ?>
        <a href="<?= site_url('tanaman/tambah') ?>" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i>Tambah Tanaman
        </a>
    <?php endif; ?>
</div>

<?php if (!empty($is_guest)): ?>
    <div class="alert alert-warning mb-4">
        Mode tamu hanya dapat melihat data contoh. Silakan <a href="<?= site_url('auth/daftar') ?>" class="fw-bold">daftar akun</a> untuk mengelola tanaman Anda.
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle js-datatable">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Tanaman</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <?php if (empty($is_guest)): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tanaman)): $no = 1; ?>
                        <?php foreach ($tanaman as $t): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= format_title_text($t->nama_tanaman) ?></td>
                                <td><?= format_sentence_text($t->jenis) ?></td>
                                <td><?= format_title_text($t->lokasi) ?></td>
                                <?php if (empty($is_guest)): ?>
                                    <td>
                                        <a href="<?= site_url('tanaman/edit/' . (int) $t->id_tanaman) ?>" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalHapusTanaman<?= (int) $t->id_tanaman ?>">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (empty($is_guest) && !empty($tanaman)): ?>
    <?php foreach ($tanaman as $t): ?>
        <div class="modal fade" id="modalHapusTanaman<?= (int) $t->id_tanaman ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        Yakin ingin menghapus tanaman <strong><?= format_title_text($t->nama_tanaman) ?></strong>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kembali</button>
                        <?= form_open('tanaman/hapus/' . (int) $t->id_tanaman) ?>
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php $this->load->view('inc/footer'); ?>
