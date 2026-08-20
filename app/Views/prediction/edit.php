<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<style>
.form-hero { background:linear-gradient(135deg,#4a148c 0%,#7b1fa2 55%,#9c27b0 100%); border-radius:18px 18px 0 0; padding:32px 30px 44px; position:relative; overflow:hidden; text-align:center; }
.form-hero::before { content:''; position:absolute; top:-50px; right:-50px; width:180px; height:180px; border-radius:50%; background:rgba(255,255,255,.07); }
.form-hero::after  { content:''; position:absolute; bottom:-35px; left:-35px; width:130px; height:130px; border-radius:50%; background:rgba(255,255,255,.05); }
.form-hero-icon { width:72px; height:72px; border-radius:50%; background:rgba(255,255,255,.15); border:3px solid rgba(255,255,255,.5); display:inline-flex; align-items:center; justify-content:center; font-size:30px; color:#fff; margin-bottom:12px; position:relative; z-index:1; }
.form-hero h4 { color:#fff; font-weight:800; font-size:1.3rem; margin:0 0 4px; position:relative; z-index:1; }
.form-hero p  { color:rgba(255,255,255,.75); font-size:.88rem; margin:0; position:relative; z-index:1; }
.form-body { background:#fff; border-radius:0 0 18px 18px; padding:28px 30px 30px; }
.form-label { font-size:.79rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#666; margin-bottom:5px; }
.form-control, .form-select { border-radius:10px!important; border:2px solid #e0e0e0; font-size:.93rem; padding:9px 14px; transition:border-color .2s, box-shadow .2s; }
.form-control:focus, .form-select:focus { border-color:#7b1fa2; box-shadow:0 0 0 3px rgba(123,31,162,.12); }
.sec-title { font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:#999; margin-bottom:14px; padding-bottom:7px; border-bottom:2px solid #f3f3f3; }
.btn-save { background:linear-gradient(135deg,#7b1fa2,#8e24aa); border:none; border-radius:11px; padding:11px 28px; font-weight:700; font-size:.95rem; color:#fff; transition:opacity .2s,transform .15s; }
.btn-save:hover { opacity:.88; transform:translateY(-1px); color:#fff; }
.btn-cancel2 { border-radius:11px; padding:11px 22px; font-weight:600; border:2px solid #e0e0e0; color:#666; }
</style>

<?php
// Parse stored "Januari 2027" text back to "YYYY-MM" for the HTML5 Month Picker
$rawPeriod = $prediction['target_period'] ?? '';
$monthValue = '';
if ($rawPeriod) {
    $monthNamesMap = [
        'Januari' => '01', 'Februari' => '02', 'Maret' => '03', 'April' => '04',
        'Mei' => '05', 'Juni' => '06', 'Juli' => '07', 'Agustus' => '08',
        'September' => '09', 'Oktober' => '10', 'November' => '11', 'Desember' => '12',
        'January' => '01', 'February' => '02', 'March' => '03', 'April' => '04',
        'May' => '05', 'June' => '06', 'July' => '07', 'August' => '08',
        'September' => '09', 'October' => '10', 'November' => '11', 'December' => '12'
    ];
    $parts = explode(' ', $rawPeriod);
    if (count($parts) === 2) {
        $mName = $parts[0];
        $year = $parts[1];
        $mNum = $monthNamesMap[$mName] ?? '01';
        $monthValue = $year . '-' . $mNum;
    }
}
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            <div class="shadow-lg rounded-3 overflow-hidden">
                <div class="form-hero">
                    <div class="form-hero-icon"><i class="bi bi-pencil-square"></i></div>
                    <h4>Edit Prediction</h4>
                    <p>Modify prediction parameters and target periods</p>
                </div>

                <div class="form-body">
                    <form action="/prediction/update/<?= $prediction['id_prediction'] ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="sec-title">Prediction Parameters</div>
                        <div class="row g-3 mb-4">
                            <!-- 1. Warehouse -->
                            <div class="col-md-6">
                                <label for="warehouse" class="form-label">Warehouse</label>
                                <select name="warehouse" id="warehouse" class="form-select" required>
                                    <option value="">Select Warehouse</option>
                                    <?php foreach (($branches ?? []) as $b): ?>
                                        <option value="<?= esc($b['warehouse_name']) ?>" <?= $b['warehouse_name'] === $prediction['warehouse'] ? 'selected' : '' ?>>
                                            <?= esc($b['warehouse_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- 2. Maintenance Type -->
                            <div class="col-md-6">
                                <label for="maintenance_type" class="form-label">Maintenance Type</label>
                                <select name="maintenance_type" id="maintenance_type" class="form-select" required>
                                    <option value="Maintenance Routine" <?= ($prediction['maintenance_type'] ?? 'Maintenance Routine') === 'Maintenance Routine' ? 'selected' : '' ?>>
                                        Maintenance Routine (Rutin)
                                    </option>
                                    <option value="Maintenance Incidental" <?= ($prediction['maintenance_type'] ?? '') === 'Maintenance Incidental' ? 'selected' : '' ?>>
                                        Maintenance Incidental (Insidental)
                                    </option>
                                </select>
                            </div>

                            <!-- 3. Material Type -->
                            <div class="col-md-6">
                                <label for="material_type" class="form-label">Material Type</label>
                                <select name="material_type" id="material_type" class="form-select" required>
                                    <option value="">Select Material Type</option>
                                    <?php foreach (($materials ?? []) as $material): ?>
                                        <option value="<?= esc($material['material_type']) ?>" <?= $material['material_type'] === $prediction['material_type'] ? 'selected' : '' ?>>
                                            <?= esc($material['material_type']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- 4. Variasi Periode (N) -->
                            <div class="col-md-6">
                                <label for="periode_n" class="form-label">Variasi Periode (N)</label>
                                <select name="periode_n" id="periode_n" class="form-select" required>
                                    <option value="3" <?= (int)($prediction['periode_n'] ?? 3) === 3 ? 'selected' : '' ?>>n = 3 (Kuartalan / 3 Bulan)</option>
                                    <option value="6" <?= (int)($prediction['periode_n'] ?? 3) === 6 ? 'selected' : '' ?>>n = 6 (Semesteran / 6 Bulan)</option>
                                    <option value="9" <?= (int)($prediction['periode_n'] ?? 3) === 9 ? 'selected' : '' ?>>n = 9 (9 Bulan)</option>
                                    <option value="12" <?= (int)($prediction['periode_n'] ?? 3) === 12 ? 'selected' : '' ?>>n = 12 (Tahunan / 12 Bulan)</option>
                                </select>
                            </div>

                            <!-- 5. Target Period -->
                            <div class="col-12">
                                <label for="target_period" class="form-label">Target Period</label>
                                <input type="month" name="target_period" id="target_period" class="form-control" value="<?= esc($monthValue) ?>" required>
                                <small class="text-muted" style="font-size: 0.75rem;">Select Month & Year to predict (e.g. January 2027)</small>
                            </div>

                            <!-- 6. Note -->
                            <div class="col-12">
                                <label for="note" class="form-label">Note</label>
                                <textarea name="note" id="note" class="form-control" rows="3" placeholder="Add any specific notes for this prediction"><?= esc($prediction['note']) ?></textarea>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-check-circle me-2"></i>Update Prediction
                            </button>
                            <a href="/prediction" class="btn btn-cancel2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>
