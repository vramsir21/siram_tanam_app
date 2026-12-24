<?php $this->load->view('inc/header'); ?>

<div class="container" style="max-width: 680px;">
    <h1 class="h3 fw-bold mb-4"><i class="bi bi-grid me-2 text-success"></i>Edit Area Tanaman</h1>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <?= form_open('areatanaman/edit/' . (int) $item->id_area) ?>
                <div class="mb-3">
                    <label for="nama_area" class="form-label fw-semibold">Nama Area</label>
                    <input type="text" id="nama_area" name="nama_area" class="form-control" value="<?= html_escape($item->nama_area) ?>" required>
                </div>
                <div class="mb-4">
                    <label for="id_tanaman" class="form-label fw-semibold">Tanaman</label>
                    <select id="id_tanaman" name="id_tanaman" class="form-select" required>
                        <?php foreach ($tanaman as $t): ?>
                            <option value="<?= (int) $t->id_tanaman ?>" <?= ((int) $t->id_tanaman === (int) $item->id_tanaman) ? 'selected' : '' ?>>
                                <?= format_title_text($t->nama_tanaman) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= site_url('area_tanaman') ?>" class="btn btn-outline-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<?php $this->load->view('inc/footer'); ?>
