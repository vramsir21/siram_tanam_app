<?php $this->load->view('inc/header'); ?>

<div class="container" style="max-width: 680px;">
    <h1 class="h3 fw-bold mb-4"><i class="bi bi-clock me-2 text-success"></i>Edit Jadwal Penyiraman</h1>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <?= form_open('sistemwaktu/edit/' . (int) $item->id_jadwal) ?>
                <div class="mb-3">
                    <label for="hari" class="form-label fw-semibold">Hari</label>
                    <input type="text" id="hari" name="hari" class="form-control" value="<?= html_escape($item->hari) ?>" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="jam_mulai" class="form-label fw-semibold">Jam Mulai</label>
                        <input type="time" id="jam_mulai" name="jam_mulai" class="form-control" value="<?= html_escape(substr($item->jam_mulai, 0, 5)) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="jam_selesai" class="form-label fw-semibold">Jam Selesai</label>
                        <input type="time" id="jam_selesai" name="jam_selesai" class="form-control" value="<?= html_escape(substr($item->jam_selesai, 0, 5)) ?>" required>
                    </div>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="mode" class="form-label fw-semibold">Mode</label>
                        <select id="mode" name="mode" class="form-select" required>
                            <option value="otomatis" <?= ($item->mode === 'otomatis') ? 'selected' : '' ?>>Otomatis</option>
                            <option value="manual" <?= ($item->mode === 'manual') ? 'selected' : '' ?>>Manual</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold">Status</label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="aktif" <?= ($item->status === 'aktif') ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= ($item->status === 'nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= site_url('sistem-waktu') ?>" class="btn btn-outline-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<?php $this->load->view('inc/footer'); ?>
