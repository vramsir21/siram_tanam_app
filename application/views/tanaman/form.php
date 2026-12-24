<?php $this->load->view('inc/header'); ?>

<div class="container" style="max-width: 680px;">
    <h1 class="h3 fw-bold mb-4">
        <i class="bi bi-flower1 me-2 text-success"></i><?= isset($item) && $item !== NULL ? 'Edit Tanaman' : 'Tambah Tanaman' ?>
    </h1>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <?= form_open($form_action) ?>
                <div class="mb-3">
                    <label for="nama_tanaman" class="form-label fw-semibold">Nama Tanaman</label>
                    <input type="text" class="form-control" id="nama_tanaman" name="nama_tanaman" value="<?= isset($item) && $item !== NULL ? html_escape($item->nama_tanaman) : '' ?>" placeholder="Contoh: Cabai Rawit" required>
                </div>
                <div class="mb-3">
                    <label for="jenis" class="form-label fw-semibold">Jenis</label>
                    <input type="text" class="form-control" id="jenis" name="jenis" value="<?= isset($item) && $item !== NULL ? html_escape($item->jenis) : '' ?>" placeholder="Contoh: Sayuran" required>
                </div>
                <div class="mb-4">
                    <label for="lokasi" class="form-label fw-semibold">Lokasi</label>
                    <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?= isset($item) && $item !== NULL ? html_escape($item->lokasi) : '' ?>" placeholder="Contoh: Halaman Depan" required>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= site_url('tanaman') ?>" class="btn btn-outline-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<?php $this->load->view('inc/footer'); ?>
