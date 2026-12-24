<?php $this->load->view('inc/header'); ?>

<h1 class="h3 fw-bold mb-4"><i class="bi bi-clock me-2 text-success"></i>Sistem Waktu Penyiraman</h1>

<?php if (empty($is_guest)): ?>
<div class="card mb-4 shadow-sm border-0">
    <div class="card-body">
        <h4 class="h5 fw-bold mb-3">Tambah Jadwal Penyiraman</h4>
        <?= form_open('sistemwaktu/tambah') ?>
            <div class="row g-3 mb-3">
                <div class="col-md-2">
                    <label for="golonganSelect" class="form-label fw-semibold">Golongan</label>
                    <select name="golongan" id="golonganSelect" class="form-select" required>
                        <option value="" disabled selected>Pilih Golongan</option>
                        <option value="tanaman">Tanaman</option>
                        <option value="area">Area</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="targetSelect" class="form-label fw-semibold">Target</label>
                    <select name="target_id" id="targetSelect" class="form-select" required>
                        <option value="" disabled selected>Pilih Target</option>
                        <?php foreach ($tanaman as $t): ?>
                            <option class="opt-tanaman" value="<?= (int) $t->id_tanaman ?>"><?= format_title_text($t->nama_tanaman) ?></option>
                        <?php endforeach; ?>
                        <?php foreach ($area as $a): ?>
                            <option class="opt-area" value="<?= (int) $a->id_area ?>"><?= format_title_text($a->nama_area) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="jam_mulai" class="form-label fw-semibold">Jam Mulai</label>
                    <input type="time" id="jam_mulai" name="jam_mulai" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label for="jam_selesai" class="form-label fw-semibold">Jam Selesai</label>
                    <input type="time" id="jam_selesai" name="jam_selesai" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label for="hari" class="form-label fw-semibold">Hari</label>
                    <input type="text" id="hari" name="hari" class="form-control" placeholder="Senin / Setiap Hari" required>
                </div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label for="mode" class="form-label fw-semibold">Mode</label>
                    <select id="mode" name="mode" class="form-select" required>
                        <option value="otomatis">Otomatis</option>
                        <option value="manual">Manual</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label fw-semibold">Status</label>
                    <select id="status" name="status" class="form-select" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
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
    Mode tamu hanya dapat melihat data contoh. Silakan <a href="<?= site_url('auth/daftar') ?>" class="fw-bold">daftar akun</a> untuk mengelola jadwal penyiraman.
</div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <h4 class="h5 fw-bold mb-3">Daftar Jadwal Penyiraman</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle js-datatable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Target</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mode</th>
                        <th>Status</th>
                        <?php if (empty($is_guest)): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($jadwal)): $no = 1; ?>
                        <?php foreach ($jadwal as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <?php if ($row->golongan === 'tanaman'): ?>
                                        Tanaman - <?= !empty($row->nama_tanaman) ? format_title_text($row->nama_tanaman) : '-' ?>
                                    <?php else: ?>
                                        Area - <?= !empty($row->nama_area) ? format_title_text($row->nama_area) : '-' ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= format_title_text($row->hari) ?></td>
                                <td><?= html_escape($row->jam_mulai) ?> - <?= html_escape($row->jam_selesai) ?></td>
                                <td><?= format_sentence_text($row->mode) ?></td>
                                <td>
                                    <span class="badge <?= ($row->status === 'aktif') ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= format_sentence_text($row->status) ?>
                                    </span>
                                </td>
                                <?php if (empty($is_guest)): ?>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditJadwal<?= (int) $row->id_jadwal ?>">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapusJadwal<?= (int) $row->id_jadwal ?>">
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

<?php if (empty($is_guest) && !empty($jadwal)): ?>
    <?php foreach ($jadwal as $row): ?>
        <div class="modal fade" id="modalEditJadwal<?= (int) $row->id_jadwal ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <?= form_open('sistemwaktu/edit/' . (int) $row->id_jadwal) ?>
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Mode & Status</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mode</label>
                                <select name="mode" class="form-select">
                                    <option value="otomatis" <?= ($row->mode === 'otomatis') ? 'selected' : '' ?>>Otomatis</option>
                                    <option value="manual" <?= ($row->mode === 'manual') ? 'selected' : '' ?>>Manual</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <select name="status" class="form-select">
                                    <option value="aktif" <?= ($row->status === 'aktif') ? 'selected' : '' ?>>Aktif</option>
                                    <option value="nonaktif" <?= ($row->status === 'nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kembali</button>
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </div>
                <?= form_close() ?>
            </div>
        </div>

        <div class="modal fade" id="modalHapusJadwal<?= (int) $row->id_jadwal ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        Yakin ingin menghapus jadwal hari <strong><?= format_title_text($row->hari) ?></strong>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kembali</button>
                        <?= form_open('sistemwaktu/hapus/' . (int) $row->id_jadwal) ?>
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const golonganSelect = document.getElementById('golonganSelect');
    const targetSelect = document.getElementById('targetSelect');
    if (!golonganSelect || !targetSelect) {
        return;
    }

    function filterTargets() {
        const selectedType = golonganSelect.value;
        targetSelect.value = '';
        Array.from(targetSelect.options).forEach(function (opt) {
            if (opt.value === '') {
                opt.hidden = false;
                return;
            }
            if (selectedType === 'tanaman') {
                opt.hidden = !opt.classList.contains('opt-tanaman');
            } else if (selectedType === 'area') {
                opt.hidden = !opt.classList.contains('opt-area');
            } else {
                opt.hidden = true;
            }
        });
    }

    golonganSelect.addEventListener('change', filterTargets);
    filterTargets();
});
</script>

<?php $this->load->view('inc/footer'); ?>
