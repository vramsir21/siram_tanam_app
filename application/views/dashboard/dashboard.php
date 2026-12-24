<?php $this->load->view('inc/header'); ?>

<h1 class="h3 fw-bold mb-4"><i class="bi bi-house-door me-2 text-success"></i>Dashboard Smart Siram</h1>

<?php if (!empty($is_guest) && isset($sisa_detik)): ?>
<div class="alert alert-warning d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <div>
        <strong><i class="bi bi-clock-history me-1"></i>Masa Trial Akun Lokal:</strong>
        <span id="countdown" class="fw-bold text-danger ms-1"></span>
    </div>
    <a href="<?= site_url('auth/daftar') ?>" class="btn btn-sm btn-success mt-2 mt-md-0">Daftar Akun Penuh</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let sisa = <?= (int) $sisa_detik ?>;
    function pad(n) {
        return n < 10 ? '0' + n : String(n);
    }
    function updateCountdown() {
        const el = document.getElementById('countdown');
        if (!el) {
            return;
        }
        if (sisa <= 0) {
            el.textContent = 'Trial habis!';
            setTimeout(function () {
                window.location.href = <?= json_encode(site_url('auth/guest_trial_expired')) ?>;
            }, 2000);
            return;
        }
        const d = Math.floor(sisa / 86400);
        const h = Math.floor((sisa % 86400) / 3600);
        const m = Math.floor((sisa % 3600) / 60);
        const s2 = sisa % 60;
        el.textContent = d + ' hari ' + pad(h) + ':' + pad(m) + ':' + pad(s2);
        if (sisa === 1800 && typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Waktu akun lokal tinggal 30 menit',
                text: 'Segera daftar akun untuk menyimpan data secara permanen.',
                timer: 8000,
                timerProgressBar: true,
                showConfirmButton: false
            });
        }
        sisa -= 1;
        setTimeout(updateCountdown, 1000);
    }
    updateCountdown();
});
</script>
<?php endif; ?>

<?php if (empty($is_guest)): ?>
<div class="modal fade" id="modalTambahAlat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <?= form_open('smartsiram/tambah_alat') ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Alat Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Alat</label>
                        <input type="text" name="nama_alat" class="form-control" placeholder="Contoh: Pompa Taman" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Alat</label>
                        <input type="text" name="kode_alat" class="form-control" placeholder="Contoh: ESP32-01" required>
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

<div class="modal fade" id="modalHapusAlat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <?= form_open('smartsiram/hapus_alat') ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Alat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Pilih alat yang ingin dihapus:</p>
                    <select name="id_alat" class="form-select" required>
                        <?php foreach ($alat as $a): ?>
                            <option value="<?= (int) $a->id_alat ?>"><?= format_title_text($a->nama_alat) ?> (<?= format_sentence_text($a->status) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kembali</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </div>
        <?= form_close() ?>
    </div>
</div>
<?php endif; ?>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <h4 class="h5 fw-bold mb-3"><i class="bi bi-plug me-2 text-success"></i>Status Alat</h4>

        <?php if (!empty($alat)): ?>
            <div class="mb-3">
                <strong>Status Alat Terpilih:</strong>
                <span id="statusBadge" class="badge p-2 ms-1"></span>
            </div>

            <?php if (empty($is_guest)): ?>
                <?= form_open('smartsiram/update_status') ?>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-6">
                            <label for="selectAlat" class="form-label">Pilih Alat</label>
                            <select name="id_alat" id="selectAlat" class="form-select" required>
                                <?php foreach ($alat as $a): ?>
                                    <option
                                        value="<?= (int) $a->id_alat ?>"
                                        data-status="<?= html_escape($a->status) ?>"
                                        <?= (isset($alat_aktif) && (int) $alat_aktif->id_alat === (int) $a->id_alat) ? 'selected' : '' ?>>
                                        <?= format_title_text($a->nama_alat) ?> (<?= html_escape($a->kode_alat) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex gap-2 mt-3 mt-md-0">
                            <button type="submit" name="status" value="aktif" class="btn btn-success w-50">Aktifkan</button>
                            <button type="submit" name="status" value="nonaktif" class="btn btn-danger w-50">Nonaktifkan</button>
                        </div>
                    </div>
                <?= form_close() ?>
            <?php else: ?>
                <div class="row g-2 align-items-end">
                    <div class="col-md-6">
                        <label for="selectAlat" class="form-label">Alat Demo</label>
                        <select id="selectAlat" class="form-select">
                            <?php foreach ($alat as $a): ?>
                                <option value="<?= (int) $a->id_alat ?>" data-status="<?= html_escape($a->status) ?>">
                                    <?= format_title_text($a->nama_alat) ?> (<?= html_escape($a->kode_alat) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <span class="text-muted small">Kontrol alat dinonaktifkan pada mode tamu.</span>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <p class="text-muted mb-0">Belum ada alat terdaftar.</p>
        <?php endif; ?>

        <?php if (empty($is_guest)): ?>
        <div class="mt-3">
            <?php if ((int) $total_alat < 3): ?>
                <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAlat">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Alat
                </button>
            <?php endif; ?>
            <?php if ((int) $total_alat > 0): ?>
                <button type="button" class="btn btn-outline-danger btn-sm ms-2" data-bs-toggle="modal" data-bs-target="#modalHapusAlat">
                    <i class="bi bi-trash me-1"></i>Hapus Alat
                </button>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('selectAlat');
    const badge = document.getElementById('statusBadge');
    if (!select || !badge) {
        return;
    }

    function updateStatus() {
        const selected = select.options[select.selectedIndex];
        const status = selected ? selected.getAttribute('data-status') : 'nonaktif';
        if (status === 'aktif') {
            badge.className = 'badge bg-success p-2 ms-1';
            badge.textContent = 'AKTIF';
        } else {
            badge.className = 'badge bg-danger p-2 ms-1';
            badge.textContent = 'NONAKTIF';
        }
    }

    select.addEventListener('change', updateStatus);
    updateStatus();
});
</script>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h4 class="h5 fw-bold mb-3"><i class="bi bi-flower1 me-2 text-success"></i>Tanaman Terjadwal Hari Ini</h4>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Tanaman</th>
                                <th>Waktu Penyiraman</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($tanaman_diseram)): ?>
                                <?php $no = 1; foreach ($tanaman_diseram as $row): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= format_title_text($row->nama_tanaman) ?></td>
                                        <td><?= html_escape(date('H:i', strtotime($row->jam_mulai))) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Tidak ada tanaman terjadwal hari ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h4 class="h5 fw-bold mb-3"><i class="bi bi-bar-chart me-2 text-success"></i>Ringkasan Jadwal Aktif</h4>
                <canvas id="grafikLine" height="170"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <h4 class="h5 fw-bold mb-3"><i class="bi bi-clock me-2 text-success"></i>Jadwal Penyiraman Aktif</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle js-datatable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Mode</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($jadwal)): $no = 1; ?>
                        <?php foreach ($jadwal as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= format_title_text($row->hari) ?></td>
                                <td><?= html_escape($row->jam_mulai) ?> - <?= html_escape($row->jam_selesai) ?></td>
                                <td><?= format_sentence_text($row->mode) ?></td>
                                <td>
                                    <span class="badge <?= ($row->status === 'aktif') ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= format_sentence_text($row->status) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('grafikLine');
    if (!canvas || typeof Chart === 'undefined') {
        return;
    }
    const ctx = canvas.getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Tanaman', 'Area'],
            datasets: [{
                label: 'Jumlah Jadwal Aktif',
                data: [
                    <?= isset($chart_counts['tanaman']) ? (int) $chart_counts['tanaman'] : 0 ?>,
                    <?= isset($chart_counts['area']) ? (int) $chart_counts['area'] : 0 ?>
                ],
                backgroundColor: ['#198754', '#20c997']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
});
</script>

<?php $this->load->view('inc/footer'); ?>
