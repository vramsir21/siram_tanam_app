<?php $this->load->view('inc/header'); ?>

<h1 class="h3 fw-bold mb-4"><i class="bi bi-grid me-2 text-success"></i>Daftar Area Tanaman</h1>

<?php if (empty($is_guest)): ?>
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <h4 class="h5 fw-bold mb-3">Tambah Area Tanaman</h4>
        <?= form_open('areatanaman/tambah') ?>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="nama_area" class="form-label fw-semibold">Nama Area</label>
                    <input type="text" id="nama_area" name="nama_area" class="form-control" placeholder="Contoh: Area Belakang" required>
                </div>
                <div class="col-md-6">
                    <label for="id_tanaman" class="form-label fw-semibold">Tanaman</label>
                    <select id="id_tanaman" name="id_tanaman" class="form-select" required>
                        <option value="" disabled selected>Pilih Tanaman</option>
                        <?php foreach ($tanaman as $t): ?>
                            <option value="<?= (int) $t->id_tanaman ?>"><?= format_title_text($t->nama_tanaman) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary">Kembali</a>
                <button type="submit" class="btn btn-success">Submit</button>
            </div>
        <?= form_close() ?>
    </div>
</div>
<?php else: ?>
<div class="alert alert-warning mb-4">
    Mode tamu hanya dapat melihat data contoh. Silakan <a href="<?= site_url('auth/daftar') ?>" class="fw-bold">daftar akun</a> untuk mengelola area tanaman.
</div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <h4 class="h5 fw-bold mb-3">Data Area Tanaman</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle js-datatable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Area</th>
                        <th>Tanaman</th>
                        <?php if (empty($is_guest)): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($area)): $no = 1; ?>
                        <?php foreach ($area as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= format_title_text($row->nama_area) ?></td>
                                <td><?= !empty($row->nama_tanaman) ? format_title_text($row->nama_tanaman) : '-' ?></td>
                                <?php if (empty($is_guest)): ?>
                                    <td>
                                        <a href="<?= site_url('areatanaman/edit/' . (int) $row->id_area) ?>" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapusArea<?= (int) $row->id_area ?>">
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

<?php if (empty($is_guest) && !empty($area)): ?>
    <?php foreach ($area as $row): ?>
        <div class="modal fade" id="modalHapusArea<?= (int) $row->id_area ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        Yakin ingin menghapus area <strong><?= format_title_text($row->nama_area) ?></strong>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kembali</button>
                        <?= form_open('areatanaman/hapus/' . (int) $row->id_area) ?>
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php $this->load->view('inc/footer'); ?>
