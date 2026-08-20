<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
/* Dashboard Premium Styling */
.dash-header { background:linear-gradient(135deg, #1565c0 0%, #0d47a1 100%); border-radius:16px; padding:28px 30px; margin-bottom:24px; color:#fff; display:flex; justify-content:space-between; align-items:center; box-shadow:0 8px 20px rgba(13,71,161,.15); position:relative; overflow:hidden; }
.dash-header::before { content:''; position:absolute; top:-60px; right:-60px; width:200px; height:200px; border-radius:50%; background:rgba(255,255,255,.05); }
.dash-header h1 { font-size:1.7rem; font-weight:800; margin:0; position:relative; z-index:1; }
.dash-header p { color:rgba(255,255,255,.8); margin:4px 0 0; font-size:.95rem; position:relative; z-index:1; }
.user-info-badge { background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.2); padding:8px 16px; border-radius:12px; font-size:.85rem; display:inline-flex; align-items:center; gap:8px; backdrop-filter:blur(4px); }

/* Tabs Styling */
.dash-tabs { border-bottom:none; gap:8px; margin-bottom:24px; }
.dash-tabs .nav-link { border:none; background:#f4f6f9; color:#555; border-radius:12px; font-weight:700; padding:12px 24px; font-size:.95rem; transition:all .2s; }
.dash-tabs .nav-link:hover { background:#e8eaf6; color:#1a237e; }
.dash-tabs .nav-link.active { background:linear-gradient(135deg, #1a237e, #3949ab); color:#fff; box-shadow:0 4px 12px rgba(26,35,126,.2); }

/* Card Styling */
.dash-card { background:#fff; border-radius:16px; border:1px solid #f0f0f0; box-shadow:0 4px 12px rgba(0,0,0,.03); margin-bottom:24px; overflow:hidden; }
.dash-card-header { padding:20px 24px; border-bottom:1px solid #f0f0f0; background:#fff; display:flex; align-items:center; gap:10px; }
.dash-card-header h5 { margin:0; font-weight:800; font-size:1.1rem; color:#2c3e50; }
.dash-card-icon { width:32px; height:32px; border-radius:8px; background:#e8eaf6; color:#1a237e; display:flex; align-items:center; justify-content:center; font-size:1rem; }
.dash-card-body { padding:24px; }

/* Table Styling */
.dash-table { width:100%; border-collapse:separate; border-spacing:0; }
.dash-table th { background:#f8faff; font-weight:700; font-size:.8rem; text-transform:uppercase; letter-spacing:.05em; color:#666; padding:14px 16px; border-bottom:2px solid #eef2f7; border-top:1px solid #eef2f7; text-align:left; }
.dash-table th:first-child { border-left:1px solid #eef2f7; border-top-left-radius:8px; }
.dash-table th:last-child { border-right:1px solid #eef2f7; border-top-right-radius:8px; }
.dash-table td { padding:14px 16px; font-size:.9rem; color:#444; border-bottom:1px solid #f0f0f0; vertical-align:middle; }
.dash-table tr:hover td { background:#fafbfc; }

/* Pivot Table Specifics */
.pivot-table th { text-align:center; padding:10px 8px; border:1px solid #eef2f7; font-size:.75rem; }
.pivot-table td { text-align:center; padding:10px 8px; border:1px solid #f0f0f0; font-size:.85rem; font-weight:600; }
.pivot-table td.branch-name { text-align:left; color:#1a237e; background:#fafbfc; border-right:2px solid #eef2f7; }

.stat-val { font-family:monospace; font-size:1rem; font-weight:800; background:#f0f4f8; padding:4px 12px; border-radius:6px; color:#1a237e; display:inline-block; min-width:60px; text-align:center; }
.stat-inuse { color:#e65100; background:#fff3e0; }
</style>

<div class="container mt-4 mb-5">
    <div class="dash-header">
        <div>
            <h1><i class="bi bi-grid-1x2-fill me-2"></i>Dashboard</h1>
            <p>Real-time insights and comprehensive warehouse analytics</p>
        </div>
        <div class="d-flex flex-column gap-2 text-end">
            <div class="user-info-badge">
                <?php
                $roleVal = session()->get('role');
                $roleDisplay = '-';
                if ($roleVal === 'admin') $roleDisplay = 'Area Staff';
                elseif ($roleVal === 'staff') $roleDisplay = 'Branch Staff';
                elseif ($roleVal === 'manager') $roleDisplay = 'Manager';
                elseif ($roleVal === 'teknisi') $roleDisplay = 'Technician';
                else $roleDisplay = esc($roleVal ?? '-');
                ?>
                <i class="bi bi-person-badge"></i> Role: <strong><?= $roleDisplay ?></strong>
            </div>
            <div class="user-info-badge">
                <i class="bi bi-building"></i> WH: <strong><?= esc(session()->get('warehouse') ?? '-') ?></strong>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav dash-tabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="charts-tab" data-bs-toggle="tab" href="#charts" role="tab"><i class="bi bi-pie-chart-fill me-2"></i>Charts Overview</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="status-tab" data-bs-toggle="tab" href="#status" role="tab"><i class="bi bi-check-circle-fill me-2"></i>Materials Status</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="materials-tab" data-bs-toggle="tab" href="#materials" role="tab"><i class="bi bi-table me-2"></i>Materials Pivot</a>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Charts Tab -->
        <div class="tab-pane fade show active" id="charts" role="tabpanel">

            <!-- Warehouse Storage Capacity Status Card -->
            <div class="dash-card mb-4">
                <div class="dash-card-header">
                    <div class="dash-card-icon"><i class="bi bi-pie-chart-fill"></i></div>
                    <h5 class="mb-0 fw-bold">Warehouse Storage Capacity Status</h5>
                </div>
                <div class="dash-card-body">
                    <div class="row g-3">
                        <?php foreach ($warehousesCapacity as $whCap): ?>
                            <?php 
                            $percent = $whCap['percentage'];
                            $current = $whCap['current_qty'];
                            $max = $whCap['max_capacity'];
                            $barClass = 'bg-success';
                            $alertClass = '';
                            if ($percent >= 90) {
                                $barClass = 'bg-danger';
                                $alertClass = 'border-danger bg-danger bg-opacity-10';
                            } elseif ($percent >= 75) {
                                $barClass = 'bg-warning text-dark';
                            }
                            ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="p-3 border rounded-3 <?= $alertClass ?>">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold text-dark" style="font-size: 0.9rem;"><?= esc($whCap['warehouse_name']) ?></span>
                                        <span class="badge <?= $percent >= 90 ? 'bg-danger text-white' : ($percent >= 75 ? 'bg-warning text-dark' : 'bg-success text-white') ?>" style="font-size: 0.72rem;"><?= $percent ?>%</span>
                                    </div>
                                    <div class="progress mb-2" style="height: 8px; border-radius: 4px;">
                                        <div class="progress-bar <?= $barClass ?>" role="progressbar" style="width: <?= min($percent, 100) ?>%" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="d-flex justify-content-between small text-muted" style="font-size: 0.75rem;">
                                        <span>Items: <?= number_format($current) ?> / <?= number_format($max) ?></span>
                                        <?php if ($percent >= 90): ?>
                                            <span class="text-danger fw-bold"><i class="bi bi-exclamation-triangle-fill"></i> Overcapacity!</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <!-- Charts Section -->
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="dash-card h-100 mb-0">
                        <div class="dash-card-header">
                            <div class="dash-card-icon"><i class="bi bi-bar-chart-fill"></i></div>
                            <h5>Material Types Distribution</h5>
                        </div>
                        <div class="dash-card-body">
                            <canvas id="materialTypeChart" style="height: 300px; width:100%;"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="dash-card h-100 mb-0">
                        <div class="dash-card-header">
                            <div class="dash-card-icon"><i class="bi bi-diagram-3-fill"></i></div>
                            <h5>Material Categories Distribution</h5>
                        </div>
                        <div class="dash-card-body">
                            <canvas id="categoryChart" style="height: 300px; width:100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="dash-card mb-4">
                        <div class="dash-card-header">
                            <div class="dash-card-icon"><i class="bi bi-truck"></i></div>
                            <h5>Material Distributions by Warehouse</h5>
                        </div>
                        <div class="dash-card-body">
                            <canvas id="distributionChart" style="height: 350px; width:100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Materials Status Tab -->
        <div class="tab-pane fade" id="status" role="tabpanel">

            <!-- STATUS DC SUMMARY & COUNT TABLES -->
            <div class="row mt-3">
                <!-- STATUS DC SUMMARY -->
                <div class="col-lg-6 mb-4">
                    <div class="dash-card h-100" id="status-dc-summary-card">
                        <div class="dash-card-header d-flex justify-content-between align-items-center bg-white border-bottom py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="dash-card-icon bg-primary bg-opacity-10 text-primary" style="width:36px; height:36px; display:flex; align-items:center; justify-content:center; border-radius:8px;">
                                    <i class="bi bi-bar-chart-fill"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold text-dark" style="font-size: 0.95rem; letter-spacing: 0.02em;">STATUS DC SUMMARY</h5>
                                    <small class="text-muted" style="font-size: 0.72rem;"><?= date('d/m/Y') ?></small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-light border-0 btn-export-img text-muted" style="border-radius: 6px; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;" title="Export PNG" data-target="#status-dc-summary-card">
                                    <i class="bi bi-file-earmark-image fs-6"></i>
                                </button>
                                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold border border-primary border-opacity-10 px-2.5 py-1" style="font-size:0.7rem;">METER</span>
                            </div>
                        </div>
                        <div class="dash-card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 text-center border-0" style="font-size: 0.82rem; border-collapse: collapse;">
                                    <thead>
                                        <tr class="fw-bold border-bottom" style="background: #fafbfc; border-color: #f1f5f9;">
                                            <th class="text-start ps-3" style="background:#ffeb3b; color:#333; font-weight:700; border: 1px solid #e2e8f0; width: 100px;">STO</th>
                                            <th style="background:#4caf50; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">INWH</th>
                                            <th style="background:#ff9800; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">INSTOK</th>
                                            <th style="background:#2196f3; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">INUSE</th>
                                            <th style="background:#f44336; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">SCRAP</th>
                                            <th style="background:#eceff1; color:#333; font-weight:700; border: 1px solid #e2e8f0; width: 90px;">TOTAL</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $sumInwh = 0; $sumInstok = 0; $sumInuse = 0; $sumScrap = 0; $sumTotal = 0;
                                        foreach ($pivotSummary as $wh => $states): 
                                            $rowTotal = $states['INWH']['measure'] + $states['INSTOK']['measure'] + $states['INUSE']['measure'] + $states['SCRAP']['measure'];
                                            $sumInwh += $states['INWH']['measure'];
                                            $sumInstok += $states['INSTOK']['measure'];
                                            $sumInuse += $states['INUSE']['measure'];
                                            $sumScrap += $states['SCRAP']['measure'];
                                            $sumTotal += $rowTotal;
                                        ?>
                                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                                <td class="text-start ps-3 fw-bold border" style="background: #fafafa; color:#1e293b;"><?= esc($wh) ?></td>
                                                <td class="border fw-semibold"><?= $states['INWH']['measure'] > 0 ? number_format($states['INWH']['measure']) : '0' ?></td>
                                                <td class="border fw-semibold"><?= $states['INSTOK']['measure'] > 0 ? number_format($states['INSTOK']['measure']) : '0' ?></td>
                                                <td class="border fw-semibold"><?= $states['INUSE']['measure'] > 0 ? number_format($states['INUSE']['measure']) : '0' ?></td>
                                                <td class="border fw-semibold"><?= $states['SCRAP']['measure'] > 0 ? number_format($states['SCRAP']['measure']) : '0' ?></td>
                                                <td class="border fw-bold" style="background:#f8fafc; color:#0f172a;"><?= $rowTotal > 0 ? number_format($rowTotal) : '0' ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="fw-bold text-dark" style="background: #e2e8f0;">
                                            <td class="text-start ps-3 border" style="font-weight: 800; border: 1px solid #cbd5e1;">TOTAL</td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #cbd5e1;"><?= number_format($sumInwh) ?></td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #cbd5e1;"><?= number_format($sumInstok) ?></td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #cbd5e1;"><?= number_format($sumInuse) ?></td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #cbd5e1;"><?= number_format($sumScrap) ?></td>
                                            <td class="border" style="background: #94a3b8; color: #fff; font-weight: 900; border: 1px solid #94a3b8;"><?= number_format($sumTotal) ?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STATUS DC COUNT -->
                <div class="col-lg-6 mb-4">
                    <div class="dash-card h-100" id="status-dc-count-card">
                        <div class="dash-card-header d-flex justify-content-between align-items-center bg-white border-bottom py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="dash-card-icon bg-success bg-opacity-10 text-success" style="width:36px; height:36px; display:flex; align-items:center; justify-content:center; border-radius:8px;">
                                    <i class="bi bi-grid-3x3-gap-fill"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold text-dark" style="font-size: 0.95rem; letter-spacing: 0.02em;">STATUS DC COUNT</h5>
                                    <small class="text-muted" style="font-size: 0.72rem;"><?= date('d/m/Y') ?></small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-light border-0 btn-export-img text-muted" style="border-radius: 6px; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;" title="Export PNG" data-target="#status-dc-count-card">
                                    <i class="bi bi-file-earmark-image fs-6"></i>
                                </button>
                                <span class="badge bg-success bg-opacity-10 text-success fw-bold border border-success border-opacity-10 px-2.5 py-1" style="font-size:0.7rem;">QTY</span>
                            </div>
                        </div>
                        <div class="dash-card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 text-center border-0" style="font-size: 0.82rem; border-collapse: collapse;">
                                    <thead>
                                        <tr class="fw-bold border-bottom" style="background: #fafbfc; border-color: #f1f5f9;">
                                            <th class="text-start ps-3" style="background:#ffeb3b; color:#333; font-weight:700; border: 1px solid #e2e8f0; width: 100px;">STO</th>
                                            <th style="background:#4caf50; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">INWH</th>
                                            <th style="background:#ff9800; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">INSTOK</th>
                                            <th style="background:#2196f3; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">INUSE</th>
                                            <th style="background:#f44336; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">SCRAP</th>
                                            <th style="background:#eceff1; color:#333; font-weight:700; border: 1px solid #e2e8f0; width: 90px;">TOTAL</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $cntInwh = 0; $cntInstok = 0; $cntInuse = 0; $cntScrap = 0; $cntTotal = 0;
                                        foreach ($pivotSummary as $wh => $states): 
                                            $rowTotal = $states['INWH']['qty'] + $states['INSTOK']['qty'] + $states['INUSE']['qty'] + $states['SCRAP']['qty'];
                                            $cntInwh += $states['INWH']['qty'];
                                            $cntInstok += $states['INSTOK']['qty'];
                                            $cntInuse += $states['INUSE']['qty'];
                                            $cntScrap += $states['SCRAP']['qty'];
                                            $cntTotal += $rowTotal;
                                        ?>
                                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                                <td class="text-start ps-3 fw-bold border" style="background: #fafafa; color:#1e293b;"><?= esc($wh) ?></td>
                                                <td class="border fw-semibold"><?= $states['INWH']['qty'] > 0 ? number_format($states['INWH']['qty']) : '0' ?></td>
                                                <td class="border fw-semibold"><?= $states['INSTOK']['qty'] > 0 ? number_format($states['INSTOK']['qty']) : '0' ?></td>
                                                <td class="border fw-semibold"><?= $states['INUSE']['qty'] > 0 ? number_format($states['INUSE']['qty']) : '0' ?></td>
                                                <td class="border fw-semibold"><?= $states['SCRAP']['qty'] > 0 ? number_format($states['SCRAP']['qty']) : '0' ?></td>
                                                <td class="border fw-bold" style="background:#f8fafc; color:#0f172a;"><?= $rowTotal > 0 ? number_format($rowTotal) : '0' ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="fw-bold text-dark" style="background: #e2e8f0;">
                                            <td class="text-start ps-3 border" style="font-weight: 800; border: 1px solid #cbd5e1;">TOTAL</td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #cbd5e1;"><?= number_format($cntInwh) ?></td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #cbd5e1;"><?= number_format($cntInstok) ?></td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #cbd5e1;"><?= number_format($cntInuse) ?></td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #cbd5e1;"><?= number_format($cntScrap) ?></td>
                                            <td class="border" style="background: #94a3b8; color: #fff; font-weight: 900; border: 1px solid #94a3b8;"><?= number_format($cntTotal) ?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATUS KU/KD SUMMARY & COUNT TABLES -->
            <div class="row mt-4">
                <!-- STATUS KU/KD SUMMARY -->
                <div class="col-lg-6 mb-4">
                    <div class="dash-card h-100" id="status-kukd-summary-card">
                        <div class="dash-card-header d-flex justify-content-between align-items-center bg-white border-bottom py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="dash-card-icon bg-primary bg-opacity-10 text-primary" style="width:36px; height:36px; display:flex; align-items:center; justify-content:center; border-radius:8px;">
                                    <i class="bi bi-bar-chart-fill"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold text-dark" style="font-size: 0.95rem; letter-spacing: 0.02em;">STATUS KU/KD SUMMARY</h5>
                                    <small class="text-muted" style="font-size: 0.72rem;"><?= date('d/m/Y') ?></small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-light border-0 btn-export-img text-muted" style="border-radius: 6px; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;" title="Export PNG" data-target="#status-kukd-summary-card">
                                    <i class="bi bi-file-earmark-image fs-6"></i>
                                </button>
                                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold border border-primary border-opacity-10 px-2.5 py-1" style="font-size:0.7rem;">METER</span>
                            </div>
                        </div>
                        <div class="dash-card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 text-center border-0" style="font-size: 0.82rem; border-collapse: collapse;">
                                    <thead>
                                        <tr class="fw-bold border-bottom" style="background: #fafbfc; border-color: #f1f5f9;">
                                            <th class="text-start ps-3" style="background:#ffeb3b; color:#333; font-weight:700; border: 1px solid #e2e8f0; width: 150px;">MATERIAL</th>
                                            <th style="background:#4caf50; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">INWH</th>
                                            <th style="background:#ff9800; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">INSTOK</th>
                                            <th style="background:#2196f3; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">INUSE</th>
                                            <th style="background:#f44336; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">SCRAP</th>
                                            <th style="background:#eceff1; color:#333; font-weight:700; border: 1px solid #e2e8f0; width: 100px;">TOTAL</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $totInwh = 0; $totInstok = 0; $totInuse = 0; $totScrap = 0; $totGlobal = 0;
                                        foreach (($kuKdData ?? []) as $label => $states):
                                            $rowTotal = $states['INWH'] + $states['INSTOK'] + $states['INUSE'] + $states['SCRAP'];
                                            $totInwh += $states['INWH'];
                                            $totInstok += $states['INSTOK'];
                                            $totInuse += $states['INUSE'];
                                            $totScrap += $states['SCRAP'];
                                            $totGlobal += $rowTotal;
                                        ?>
                                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                                <td class="text-start ps-3 fw-bold border" style="background: #fafafa; color:#1e293b;"><?= esc($label) ?></td>
                                                <td class="border fw-semibold"><?= $states['INWH'] > 0 ? number_format($states['INWH']) : '0' ?></td>
                                                <td class="border fw-semibold"><?= $states['INSTOK'] > 0 ? number_format($states['INSTOK']) : '0' ?></td>
                                                <td class="border fw-semibold"><?= $states['INUSE'] > 0 ? number_format($states['INUSE']) : '0' ?></td>
                                                <td class="border fw-semibold"><?= $states['SCRAP'] > 0 ? number_format($states['SCRAP']) : '0' ?></td>
                                                <td class="border fw-bold" style="background:#f8fafc; color:#0f172a;"><?= $rowTotal > 0 ? number_format($rowTotal) : '0' ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="fw-bold text-dark" style="background: #cbd5e1;">
                                            <td class="text-start ps-3 border" style="font-weight: 800; border: 1px solid #94a3b8;">TOTAL</td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #94a3b8;"><?= number_format($totInwh) ?></td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #94a3b8;"><?= number_format($totInstok) ?></td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #94a3b8;"><?= number_format($totInuse) ?></td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #94a3b8;"><?= number_format($totScrap) ?></td>
                                            <td class="border" style="background: #475569; color: #fff; font-weight: 900; border: 1px solid #475569;"><?= number_format($totGlobal) ?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STATUS KU/KD COUNT -->
                <div class="col-lg-6 mb-4">
                    <div class="dash-card h-100" id="status-kukd-count-card">
                        <div class="dash-card-header d-flex justify-content-between align-items-center bg-white border-bottom py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="dash-card-icon bg-success bg-opacity-10 text-success" style="width:36px; height:36px; display:flex; align-items:center; justify-content:center; border-radius:8px;">
                                    <i class="bi bi-grid-3x3-gap-fill"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold text-dark" style="font-size: 0.95rem; letter-spacing: 0.02em;">STATUS KU/KD COUNT</h5>
                                    <small class="text-muted" style="font-size: 0.72rem;"><?= date('d/m/Y') ?></small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-light border-0 btn-export-img text-muted" style="border-radius: 6px; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;" title="Export PNG" data-target="#status-kukd-count-card">
                                    <i class="bi bi-file-earmark-image fs-6"></i>
                                </button>
                                <span class="badge bg-success bg-opacity-10 text-success fw-bold border border-success border-opacity-10 px-2.5 py-1" style="font-size:0.7rem;">QTY</span>
                            </div>
                        </div>
                        <div class="dash-card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 text-center border-0" style="font-size: 0.82rem; border-collapse: collapse;">
                                    <thead>
                                        <tr class="fw-bold border-bottom" style="background: #fafbfc; border-color: #f1f5f9;">
                                            <th class="text-start ps-3" style="background:#ffeb3b; color:#333; font-weight:700; border: 1px solid #e2e8f0; width: 150px;">MATERIAL</th>
                                            <th style="background:#4caf50; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">INWH</th>
                                            <th style="background:#ff9800; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">INSTOK</th>
                                            <th style="background:#2196f3; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">INUSE</th>
                                            <th style="background:#f44336; color:#fff; font-weight:700; border: 1px solid #e2e8f0;">SCRAP</th>
                                            <th style="background:#eceff1; color:#333; font-weight:700; border: 1px solid #e2e8f0; width: 100px;">TOTAL</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $totCntInwh = 0; $totCntInstok = 0; $totCntInuse = 0; $totCntScrap = 0; $totCntGlobal = 0;
                                        foreach (($kuKdCount ?? []) as $label => $states):
                                            $rowTotal = $states['INWH'] + $states['INSTOK'] + $states['INUSE'] + $states['SCRAP'];
                                            $totCntInwh += $states['INWH'];
                                            $totCntInstok += $states['INSTOK'];
                                            $totCntInuse += $states['INUSE'];
                                            $totCntScrap += $states['SCRAP'];
                                            $totCntGlobal += $rowTotal;
                                        ?>
                                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                                <td class="text-start ps-3 fw-bold border" style="background: #fafafa; color:#1e293b;"><?= esc($label) ?></td>
                                                <td class="border fw-semibold"><?= $states['INWH'] > 0 ? number_format($states['INWH']) : '0' ?></td>
                                                <td class="border fw-semibold"><?= $states['INSTOK'] > 0 ? number_format($states['INSTOK']) : '0' ?></td>
                                                <td class="border fw-semibold"><?= $states['INUSE'] > 0 ? number_format($states['INUSE']) : '0' ?></td>
                                                <td class="border fw-semibold"><?= $states['SCRAP'] > 0 ? number_format($states['SCRAP']) : '0' ?></td>
                                                <td class="border fw-bold" style="background:#f8fafc; color:#0f172a;"><?= $rowTotal > 0 ? number_format($rowTotal) : '0' ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="fw-bold text-dark" style="background: #cbd5e1;">
                                            <td class="text-start ps-3 border" style="font-weight: 800; border: 1px solid #94a3b8;">TOTAL</td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #94a3b8;"><?= number_format($totCntInwh) ?></td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #94a3b8;"><?= number_format($totCntInstok) ?></td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #94a3b8;"><?= number_format($totCntInuse) ?></td>
                                            <td class="border" style="font-weight: 800; border: 1px solid #94a3b8;"><?= number_format($totCntScrap) ?></td>
                                            <td class="border" style="background: #475569; color: #fff; font-weight: 900; border: 1px solid #475569;"><?= number_format($totCntGlobal) ?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATUS MATERIAL DETAIL -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="dash-card" id="status-material-detail-card">
                        <div class="dash-card-header d-flex justify-content-between align-items-center bg-white border-bottom py-3 flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="dash-card-icon bg-info bg-opacity-10 text-info" style="width:36px; height:36px; display:flex; align-items:center; justify-content:center; border-radius:8px;">
                                    <i class="bi bi-card-list"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold text-dark" style="font-size: 0.95rem; letter-spacing: 0.02em;" id="detailTableTitle">STATUS MATERIAL</h5>
                                    <small class="text-muted" style="font-size: 0.72rem;" id="catalogPeriodTitle">PERIODE <?= strtoupper(date('F Y')) ?></small>
                                </div>
                            </div>
                            
                            <!-- Filters (Period & Warehouse) -->
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <button class="btn btn-sm btn-light border-0 btn-export-img text-muted me-1" style="border-radius: 6px; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;" title="Export PNG" data-target="#status-material-detail-card">
                                    <i class="bi bi-file-earmark-image fs-6"></i>
                                </button>
                                <div class="d-flex align-items-center gap-2">
                                    <label for="catalogPeriodFilter" class="fw-bold text-muted mb-0" style="font-size: 0.8rem; text-transform: uppercase;">Periode:</label>
                                    <input type="month" id="catalogPeriodFilter" class="form-control form-control-sm border-2 rounded-3" style="width: 160px; font-size: 0.82rem; font-weight: 600; background: #f8faff; border-color: #e8edf5;" value="<?= date('Y-m') ?>" max="<?= date('Y-m') ?>">
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <label for="catalogWhFilter" class="fw-bold text-muted mb-0" style="font-size: 0.8rem; text-transform: uppercase;">Warehouse:</label>
                                    <select id="catalogWhFilter" class="form-select form-select-sm border-2 rounded-3" style="width: 150px; font-size: 0.82rem; font-weight: 600; background: #f8faff; border-color: #e8edf5;">
                                        <?php 
                                        $sessionWh = session()->get('warehouse');
                                        $defaultWh = 'RC';
                                        if ($sessionWh && $sessionWh !== 'AREA') {
                                            $defaultWh = $sessionWh;
                                        }
                                        foreach (array_keys($pivotSummary ?? []) as $whName): 
                                        ?>
                                            <option value="<?= esc($whName) ?>" <?= $whName === $defaultWh ? 'selected' : '' ?>><?= esc($whName) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="dash-card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 text-center border border-1 border-light" style="font-size: 0.8rem; border-collapse: collapse;" id="catalogDetailTable">
                                    <thead>
                                        <tr class="fw-bold border-bottom" style="background: #fafbfc; border-color: #cbd5e1;">
                                            <th rowspan="2" style="background:#e2e8f0; color:#333; font-weight:700; border: 1px solid #cbd5e1; vertical-align:middle;">Material Type</th>
                                            <th rowspan="2" style="background:#e2e8f0; color:#333; font-weight:700; border: 1px solid #cbd5e1; vertical-align:middle;">Material Name</th>
                                            
                                            <!-- INWH Header -->
                                            <th colspan="3" style="background:#4caf50; color:#fff; font-weight:700; border: 1px solid #cbd5e1;">INWH</th>
                                            
                                            <!-- INSTOK Header -->
                                            <th colspan="3" style="background:#ff9800; color:#fff; font-weight:700; border: 1px solid #cbd5e1;">INSTOK</th>
                                            
                                            <!-- INUSE Header -->
                                            <th colspan="3" style="background:#2196f3; color:#fff; font-weight:700; border: 1px solid #cbd5e1;">INUSE</th>
                                            
                                            <!-- SCRAP Header -->
                                            <th colspan="3" style="background:#f44336; color:#fff; font-weight:700; border: 1px solid #cbd5e1;">SCRAP</th>
                                            
                                            <th rowspan="2" style="background:#e2e8f0; color:#333; font-weight:700; border: 1px solid #cbd5e1; vertical-align:middle;">Unit</th>
                                        </tr>
                                        <tr class="fw-bold border-bottom" style="background: #fafbfc; border-color: #cbd5e1;">
                                            <!-- INWH Sub -->
                                            <th style="background:#e8f5e9; color:#2e7d32; font-weight:700; border: 1px solid #cbd5e1;">D-1</th>
                                            <th style="background:#c8e6c9; color:#1b5e20; font-weight:700; border: 1px solid #cbd5e1;">D</th>
                                            <th style="background:#a5d6a7; color:#1b5e20; font-weight:700; border: 1px solid #cbd5e1;">Deviation</th>
                                            
                                            <!-- INSTOK Sub -->
                                            <th style="background:#fff3e0; color:#e65100; font-weight:700; border: 1px solid #cbd5e1;">D-1</th>
                                            <th style="background:#ffe0b2; color:#e65100; font-weight:700; border: 1px solid #cbd5e1;">D</th>
                                            <th style="background:#ffcc80; color:#e65100; font-weight:700; border: 1px solid #cbd5e1;">Deviation</th>
                                            
                                            <!-- INUSE Sub -->
                                            <th style="background:#e3f2fd; color:#0d47a1; font-weight:700; border: 1px solid #cbd5e1;">D-1</th>
                                            <th style="background:#bbdefb; color:#0d47a1; font-weight:700; border: 1px solid #cbd5e1;">D</th>
                                            <th style="background:#90caf9; color:#0d47a1; font-weight:700; border: 1px solid #cbd5e1;">Deviation</th>
                                            
                                            <!-- SCRAP Sub -->
                                            <th style="background:#ffebee; color:#b71c1c; font-weight:700; border: 1px solid #cbd5e1;">D-1</th>
                                            <th style="background:#ffcdd2; color:#b71c1c; font-weight:700; border: 1px solid #cbd5e1;">D</th>
                                            <th style="background:#ef9a9a; color:#b71c1c; font-weight:700; border: 1px solid #cbd5e1;">Deviation</th>
                                        </tr>
                                    </thead>
                                    <tbody id="catalogDetailTbody">
                                        <!-- Loaded dynamically via AJAX -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Materials Tab -->
        <div class="tab-pane fade" id="materials" role="tabpanel">
            <div class="dash-card" id="comprehensive-pivot-card">
                <div class="dash-card-header d-flex justify-content-between align-items-center bg-white border-bottom py-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="dash-card-icon"><i class="bi bi-table"></i></div>
                        <h5 class="mb-0 fw-bold text-dark" style="font-size: 0.95rem; letter-spacing: 0.02em;">Comprehensive Materials Pivot</h5>
                    </div>
                    <button class="btn btn-sm btn-light border-0 btn-export-img text-muted" style="border-radius: 6px; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;" title="Export PNG" data-target="#comprehensive-pivot-card">
                        <i class="bi bi-file-earmark-image fs-6"></i>
                    </button>
                </div>
                <div class="dash-card-body p-0">
                    <div class="table-responsive">
                        <table class="dash-table pivot-table m-0">
                            <thead>
                                <tr>
                                    <th rowspan="2" class="align-middle" style="background:#fff; border-bottom:2px solid #eef2f7;">WAREHOUSE</th>
                                    <?php foreach ($statuses as $status): ?>
                                        <th colspan="<?= count($materialTypesList) ?>" style="background:#f8faff; color:#1a237e;"><?= $status ?></th>
                                    <?php endforeach; ?>
                                </tr>
                                <tr>
                                    <?php foreach ($statuses as $status): ?>
                                        <?php foreach ($materialTypesList as $mt): ?>
                                            <th style="background:#fafbfc;"><?= $mt ?></th>
                                        <?php endforeach; ?>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($pivot)): ?>
                                    <?php foreach ($pivot as $branchName => $statusData): ?>
                                        <tr>
                                            <td class="fw-bold branch-name"><?= esc($branchName) ?></td>
                                            <?php foreach ($statuses as $status): ?>
                                                <?php foreach ($materialTypesList as $mt): ?>
                                                    <?php $val = $statusData[$status][$mt]; ?>
                                                    <td>
                                                        <?php if($val > 0): ?>
                                                            <span class="pivot-clickable fw-bold text-decoration-underline" 
                                                                  data-branch="<?= esc($branchName) ?>" 
                                                                  data-status="<?= esc($status) ?>" 
                                                                  data-type="<?= esc($mt) ?>"
                                                                  style="color:#1a237e; cursor:pointer;">
                                                                <?= $val ?>
                                                            </span>
                                                        <?php else: ?>
                                                            <span style="color:#ccc;">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                <?php endforeach; ?>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="<?= 1 + (count($statuses) * count($materialTypesList)) ?>" class="text-center py-4 text-muted">No pivot data available</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Scripts -->
    <?= $this->include('dashboard/_charts') ?>
</div>

<!-- Material Detail Modal -->
<div class="modal fade" id="pivotDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #1a237e, #1565c0); color: white; border-top-left-radius: 16px; border-top-right-radius: 16px; padding: 18px 24px;">
                <h5 class="modal-title" id="pivotModalTitle" style="font-weight: 700;">
                    <i class="bi bi-boxes me-2"></i> Material Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 24px;">
                <div id="pivotModalLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
                    <div class="mt-3 text-muted fw-semibold">Loading material details...</div>
                </div>
                <div id="pivotModalContent" style="display: none;">
                    <div id="pivotModalFilterContainer" class="mb-3 border-bottom pb-3" style="display: none;">
                        <div class="d-flex align-items-center gap-2">
                            <label for="pivotFilterWorkType" class="fw-bold text-muted" style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; margin: 0;"><i class="bi bi-funnel-fill me-1"></i>Filter Jenis Pekerjaan / Job Type:</label>
                            <select id="pivotFilterWorkType" class="form-select form-select-sm border-2 rounded-3" style="width: 200px; font-size: 0.85rem; font-weight: 600; background: #f8faff; border-color: #e8edf5;">
                                <option value="">All Job Types</option>
                                <option value="Rutin">Rutin (Routine)</option>
                                <option value="Insidental">Insidental (Incidental)</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="pivotDetailsTable" class="table table-hover align-middle" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Photo</th>
                                    <th>QR Code</th>
                                    <th>Material Name</th>
                                    <th>Type</th>
                                    <th>Unit</th>
                                    <th>Year</th>
                                    <th>Measure</th>
                                    <th>Core Cap.</th>
                                    <th>Job Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="pivotDetailsBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="materialsDetailModal" tabindex="-1" aria-labelledby="materialsDetailModalLabel" aria-hidden="true" style="z-index: 1070;">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 px-4 pt-4 pb-0" style="background: #fff;">
                <h5 class="modal-title fw-bold" id="materialsDetailModalLabel" style="font-size: 1.25rem; color: #1e293b;"><i class="bi bi-info-circle me-2 text-primary"></i>Detail Material</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="background: #fff;">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="h-100 d-flex flex-column">
                            <div class="text-muted fw-bold mb-2" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Material Photo</div>
                            <div class="flex-grow-1 d-flex align-items-center justify-content-center p-3" style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 14px; min-height: 250px; position: relative; overflow: hidden;">
                                <img id="detailMaterialPhoto" src="" alt="Material Photo" style="width: 100%; height: 240px; object-fit: contain; display: none;">
                                <div id="detailMaterialNoPhoto" class="text-center text-muted" style="display: none;">
                                    <i class="bi bi-image fs-1 text-secondary opacity-40"></i>
                                    <div class="mt-2 fw-semibold" style="font-size: 0.85rem;">No Photo Available</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="text-muted fw-bold mb-3" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Material Information</div>
                        <div class="row g-3" style="font-size: 0.88rem;">
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">QR Code</div>
                                <div id="detailQR" class="fw-bold text-dark" style="font-family: monospace;">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Created At</div>
                                <div id="detailTime" class="fw-semibold text-dark">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Warehouse Branch</div>
                                <div id="detailBranch" class="fw-semibold text-dark">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Category / Status</div>
                                <div>
                                    <span id="detailCategory" class="badge bg-light text-dark border me-1">-</span>
                                    <span id="detailStatus" class="badge rounded-pill px-2 py-0.5">-</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <hr class="my-2" style="border-color: #f1f5f9;">
                            </div>
                            <div class="col-12">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Material Name</div>
                                <div id="detailMaterial" class="fw-bold text-primary" style="font-size: 0.95rem;">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Material Type</div>
                                <div id="detailType" class="fw-semibold text-dark">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Measure (Length)</div>
                                <div id="detailLength" class="fw-bold text-dark">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Core Capacity</div>
                                <div id="detailCore" class="fw-semibold text-dark">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Year of Manufacture</div>
                                <div id="detailYear" class="fw-semibold text-dark">-</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 bg-light d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-secondary px-4 py-2 fw-bold" data-bs-dismiss="modal" style="border-radius: 10px; font-size: 0.85rem;">Close</button>
                <a id="detailGoToMenuBtn" href="/materials" class="btn btn-primary px-4 py-2 fw-bold" style="border-radius: 10px; font-size: 0.85rem;">
                    <i class="bi bi-arrow-right-circle me-1"></i> Go to Menu
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Load html2canvas and DataTables scripts to ensure they are fully ready -->
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    // Image Export Handler
    $('.btn-export-img').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const btn = $(this);
        const targetId = btn.data('target');
        const targetEl = document.querySelector(targetId);
        if (!targetEl) return;

        // Hide export button temporarily so it is not visible in the screenshot image
        btn.css('visibility', 'hidden');

        // Capture image
        html2canvas(targetEl, {
            useCORS: true,
            scale: 2, // high quality
            backgroundColor: '#ffffff',
            logging: false
        }).then(canvas => {
            btn.css('visibility', 'visible');
            const dataUrl = canvas.toDataURL('image/png');
            const link = document.createElement('a');
            link.download = targetId.substring(1) + '_' + new Date().toISOString().slice(0, 10) + '.png';
            link.href = dataUrl;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }).catch(err => {
            btn.css('visibility', 'visible');
            console.error('Exporting card failed:', err);
        });
    });

    let currentBranch = '';
    let currentStatus = '';
    let currentType = '';

    $('.pivot-clickable').on('click', function() {
        currentBranch = $(this).data('branch');
        currentStatus = $(this).data('status');
        currentType = $(this).data('type');

        // Update modal title with dynamic label
        $('#pivotModalTitle').html(`<i class="bi bi-info-circle-fill me-2"></i> Details: ${currentType} (${currentStatus}) - Warehouse ${currentBranch}`);

        // Show/hide job type filters based on INUSE status
        if (currentStatus === 'INUSE') {
            $('#pivotModalFilterContainer').show();
        } else {
            $('#pivotModalFilterContainer').hide();
        }
        $('#pivotFilterWorkType').val('');

        // Instantiate and open the modal
        const modal = new bootstrap.Modal(document.getElementById('pivotDetailModal'));
        modal.show();

        loadPivotDetails('', true);
    });

    $('#pivotFilterWorkType').on('change', function() {
        loadPivotDetails($(this).val(), false);
    });

    function loadPivotDetails(workType, isInitial) {
        // Show spinner, hide content container
        $('#pivotModalLoading').show();
        $('#pivotModalContent').hide();

        // Safely destroy old DataTable instance
        if ($.fn.DataTable.isDataTable('#pivotDetailsTable')) {
            $('#pivotDetailsTable').DataTable().destroy();
        }
        $('#pivotDetailsBody').empty();

        // Fetch matching items via AJAX
        $.ajax({
            url: '/dashboard/pivot-details',
            method: 'GET',
            data: { branch_name: currentBranch, status: currentStatus, type: currentType, work_type: workType },
            dataType: 'json',
            success: function(data) {
                $('#pivotModalLoading').hide();
                $('#pivotModalContent').show();

                if (data && data.length > 0) {
                    let html = '';
                    data.forEach(function(item) {
                        let photoHtml = '';
                        if (item.photo_url) {
                            photoHtml = `<img src="${item.photo_url}" style="width:46px; height:46px; object-fit:cover; border-radius:8px;">`;
                        } else {
                            photoHtml = `<div style="width:46px; height:46px; border-radius:8px; background:#f0f3f8; display:flex; align-items:center; justify-content:center;"><i class="bi bi-image text-muted"></i></div>`;
                        }

                        let job = item.request_work_type || '-';
                        let badgeCls = '';
                        let jobTypeTd = '';
                        if (job === 'Insidental') {
                            badgeCls = 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25';
                        } else if (job === 'Rutin') {
                            badgeCls = 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25';
                        }
                        
                        if (job !== '-') {
                            jobTypeTd = `<td><span class="badge ${badgeCls} fw-bold px-3 py-1" style="font-size:0.75rem;">${job}</span></td>`;
                        } else {
                            jobTypeTd = `<td><span class="text-muted">-</span></td>`;
                        }

                        html += `
                            <tr>
                                <td>${photoHtml}</td>
                                <td><code style="font-size:.78rem; background:#f4f6fb; padding:3px 7px; border-radius:6px;">${item.qr_code}</code></td>
                                <td class="fw-semibold text-dark">${item.material_name}</td>
                                <td><span class="badge bg-light text-dark border">${item.material_type}</span></td>
                                <td>${item.unit}</td>
                                <td>${item.year_of_manufacture}</td>
                                <td>${item.measure}</td>
                                <td>${item.core_capacity}</td>
                                ${jobTypeTd}
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-pivot-view-detail" style="border-radius:6px; font-weight: 600; font-size: 0.8rem;"
                                        data-qr="${item.qr_code || '-'}"
                                        data-time="${item.created_at ? item.created_at : '-'}"
                                        data-branch="${item.branch_name || '-'}"
                                        data-category="${item.category || '-'}"
                                        data-status="${item.status || '-'}"
                                        data-name="${item.material_name || '-'}"
                                        data-type="${item.material_type || '-'}"
                                        data-length="${item.measure || '0'} ${item.unit || ''}"
                                        data-core="${item.core_capacity || '-'}"
                                        data-year="${item.year_of_manufacture || '-'}"
                                        data-photo="${item.photo || ''}">
                                        <i class="bi bi-eye-fill"></i> View
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                    $('#pivotDetailsBody').html(html);

                    // Re-initialize DataTable with responsive configuration
                    $('#pivotDetailsTable').DataTable({
                        pageLength: 5,
                        lengthMenu: [[5, 10, 25, -1], [5, 10, 25, 'All']],
                        dom: '<"dt-top d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"f>rt<"dt-bot d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3"ip>',
                        language: {
                            search: '',
                            searchPlaceholder: 'Filter details...',
                            paginate: { previous: '‹', next: '›' }
                        },
                        columnDefs: [
                            { orderable: false, targets: [0, 9] },
                            { visible: (currentStatus === 'INUSE'), targets: [8] }
                        ]
                    });
                } else {
                    $('#pivotDetailsBody').html(`<tr><td colspan="10" class="text-center text-muted py-4">No materials found.</td></tr>`);
                }
            },
            error: function() {
                $('#pivotModalLoading').hide();
                $('#pivotModalContent').show();
                $('#pivotDetailsBody').html(`<tr><td colspan="10" class="text-center text-danger py-4">Failed to load material details.</td></tr>`);
            }
        });
    }

    // Handle pivot table view detail button click
    $(document).on('click', '.btn-pivot-view-detail', function(e) {
        e.preventDefault();
        const btn = $(this);

        // Load fields
        $('#materialsDetailModal #detailQR').text(btn.data('qr'));
        
        // Format time to nicer display
        let timeStr = btn.data('time');
        if (timeStr && timeStr !== '-') {
            try {
                const dateObj = new Date(timeStr);
                if (!isNaN(dateObj.getTime())) {
                    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    const day = String(dateObj.getDate()).padStart(2, '0');
                    const month = months[dateObj.getMonth()];
                    const year = dateObj.getFullYear();
                    timeStr = `${day} ${month} ${year}`;
                }
            } catch(err) {}
        }
        $('#materialsDetailModal #detailTime').text(timeStr);
        
        $('#materialsDetailModal #detailBranch').text(btn.data('branch'));
        $('#materialsDetailModal #detailMaterial').text(btn.data('name'));
        $('#materialsDetailModal #detailType').text(btn.data('type'));
        $('#materialsDetailModal #detailLength').text(btn.data('length'));
        $('#materialsDetailModal #detailCore').text(btn.data('core'));
        $('#materialsDetailModal #detailYear').text(btn.data('year'));

        // Category / Status Badges
        const cat = btn.data('category');
        $('#materialsDetailModal #detailCategory').text(cat).removeClass().addClass('badge bg-light text-dark border me-1');
        if (cat === 'INSTOK') {
            $('#materialsDetailModal #detailCategory').removeClass('bg-light text-dark border').addClass('bg-primary text-white');
        } else if (cat === 'SCRAP') {
            $('#materialsDetailModal #detailCategory').removeClass('bg-light text-dark border').addClass('bg-warning text-dark');
        }
        
        const status = btn.data('status');
        $('#materialsDetailModal #detailStatus').text(status).removeClass().addClass('badge rounded-pill px-2 py-0.5');
        if (status === 'AVAILABLE') {
            $('#materialsDetailModal #detailStatus').addClass('bg-success text-white');
        } else if (status === 'PENDING') {
            $('#materialsDetailModal #detailStatus').addClass('bg-warning text-dark');
        } else if (status === 'USED') {
            $('#materialsDetailModal #detailStatus').addClass('bg-secondary text-white');
        } else {
            $('#materialsDetailModal #detailStatus').addClass('bg-info text-white');
        }

        // Photo loading
        const photo = btn.data('photo');
        if (photo && photo !== 'null' && photo !== 'undefined' && photo.trim() !== '') {
            $('#materialsDetailModal #detailMaterialPhoto').attr('src', '/uploads/' + photo).show();
            $('#materialsDetailModal #detailMaterialNoPhoto').hide();
        } else {
            $('#materialsDetailModal #detailMaterialPhoto').hide().attr('src', '');
            $('#materialsDetailModal #detailMaterialNoPhoto').show();
        }

        // Set dynamic Go to Menu href based on category/status
        let targetMenu = '/materials';
        if (status === 'PENDING') {
            targetMenu = '/inwh';
        } else if (status === 'USED') {
            targetMenu = '/request';
        }
        $('#materialsDetailModal #detailGoToMenuBtn').attr('href', targetMenu);
 
        // Open Materials Detail Modal
        const myModal = new bootstrap.Modal(document.getElementById('materialsDetailModal'));
        myModal.show();
    });

    // Fix scroll behavior when closing sub-modal on top of another modal
    $(document).on('hidden.bs.modal', '#materialsDetailModal', function () {
        if ($('#pivotDetailModal').hasClass('show')) {
            $('body').addClass('modal-open');
        }
    });

    function loadCatalogSummary(warehouseName, period) {
        if (!period) {
            period = $('#catalogPeriodFilter').val() || '';
        }
        
        // Update Title Header
        const months = ["JANUARY", "FEBRUARY", "MARCH", "APRIL", "MAY", "JUNE", "JULY", "AUGUST", "SEPTEMBER", "OCTOBER", "NOVEMBER", "DECEMBER"];
        if (period) {
            const parts = period.split('-');
            if (parts.length === 2) {
                const year = parts[0];
                const monthIdx = parseInt(parts[1], 10) - 1;
                if (monthIdx >= 0 && monthIdx < 12) {
                    $('#catalogPeriodTitle').text(`PERIODE ${months[monthIdx]} ${year}`);
                }
            }
        }

        $.ajax({
            url: '/dashboard/catalog-summary',
            method: 'GET',
            data: { 
                warehouse_name: warehouseName,
                period: period
            },
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data) {
                    const tbody = $('#catalogDetailTbody');
                    tbody.empty();

                    // Group items by material_type
                    const groups = {};
                    response.data.forEach(item => {
                        const type = item.material_type || 'OTHER';
                        if (!groups[type]) {
                            groups[type] = [];
                        }
                        groups[type].push(item);
                    });

                    // Order of types to display
                    const typeOrder = ['DC', 'KU', 'KD', 'ODC', 'ODP', 'TIANG', 'CLOSURE'];
                    
                    // Add any other types not in order list
                    Object.keys(groups).forEach(type => {
                        if (!typeOrder.includes(type)) {
                            typeOrder.push(type);
                        }
                    });

                    // Colors for group subtotal rows
                    const subtotalStyles = {
                        'DC': 'background: #e8f5e9; color: #1b5e20;', // light green
                        'KU': 'background: #fff3e0; color: #e65100;', // light orange
                        'KD': 'background: #e3f2fd; color: #0d47a1;', // light blue
                        'ODC': 'background: #fffde7; color: #f57f17;', // light yellow
                        'ODP': 'background: #f3e5f5; color: #4a148c;', // light purple
                        'TIANG': 'background: #efebe9; color: #4e342e;', // light brown
                        'CLOSURE': 'background: #e0f2f1; color: #004d40;', // light teal
                        'DEFAULT': 'background: #eceff1; color: #37474f;'
                    };

                    typeOrder.forEach(type => {
                        const items = groups[type];
                        if (!items || items.length === 0) return;

                        // Running totals for the group
                        const grpTotals = {
                            INWH: { H: 0, H_1: 0 },
                            INSTOK: { H: 0, H_1: 0 },
                            INUSE: { H: 0, H_1: 0 },
                            SCRAP: { H: 0, H_1: 0 }
                        };

                        items.forEach((item, index) => {
                            // Sum up
                            grpTotals.INWH.H += parseFloat(item.INWH.H || 0);
                            grpTotals.INWH.H_1 += parseFloat(item.INWH.H_1 || 0);
                            grpTotals.INSTOK.H += parseFloat(item.INSTOK.H || 0);
                            grpTotals.INSTOK.H_1 += parseFloat(item.INSTOK.H_1 || 0);
                            grpTotals.INUSE.H += parseFloat(item.INUSE.H || 0);
                            grpTotals.INUSE.H_1 += parseFloat(item.INUSE.H_1 || 0);
                            grpTotals.SCRAP.H += parseFloat(item.SCRAP.H || 0);
                            grpTotals.SCRAP.H_1 += parseFloat(item.SCRAP.H_1 || 0);

                            // Calculate Deviations
                            const devInwh = parseFloat(item.INWH.H || 0) - parseFloat(item.INWH.H_1 || 0);
                            const devInstok = parseFloat(item.INSTOK.H || 0) - parseFloat(item.INSTOK.H_1 || 0);
                            const devInuse = parseFloat(item.INUSE.H || 0) - parseFloat(item.INUSE.H_1 || 0);
                            const devScrap = parseFloat(item.SCRAP.H || 0) - parseFloat(item.SCRAP.H_1 || 0);

                            // Function to format value and deviation badge
                            function fmtVal(val) {
                                return val > 0 ? Number(val).toLocaleString() : '0';
                            }
                            
                            function fmtDev(dev) {
                                if (dev > 0) {
                                    return `<span class="badge bg-success bg-opacity-10 text-success fw-bold border border-success border-opacity-10 px-1.5 py-0.5 d-inline-flex align-items-center gap-0.5" style="font-size:0.68rem;"><i class="bi bi-arrow-up-short fs-6"></i>+${dev.toLocaleString()}</span>`;
                                } else if (dev < 0) {
                                    return `<span class="badge bg-danger bg-opacity-10 text-danger fw-bold border border-danger border-opacity-10 px-1.5 py-0.5 d-inline-flex align-items-center gap-0.5" style="font-size:0.68rem;"><i class="bi bi-arrow-down-short fs-6"></i>${dev.toLocaleString()}</span>`;
                                }
                                return `<span class="badge bg-warning bg-opacity-10 text-warning fw-bold border border-warning border-opacity-10 px-1.5 py-0.5 d-inline-flex align-items-center gap-0.5" style="font-size:0.68rem;"><i class="bi bi-arrow-right-short fs-6"></i>0</span>`;
                            }

                            // Render item row
                            let rowHtml = `<tr style="border-bottom: 1px solid #e2e8f0;">`;
                            if (index === 0) {
                                rowHtml += `<td rowspan="${items.length + 1}" class="fw-bold align-middle border-end border-start text-dark bg-light" style="font-size: 0.85rem; border: 1px solid #cbd5e1;">${type}</td>`;
                            }
                            rowHtml += `
                                <td class="text-start ps-3 border fw-semibold" style="color: #475569; font-size: 0.78rem;">${item.catalog_code}</td>
                                
                                <td class="border bg-light bg-opacity-10">${fmtVal(item.INWH.H_1)}</td>
                                <td class="border fw-semibold">${fmtVal(item.INWH.H)}</td>
                                <td class="border">${fmtDev(devInwh)}</td>
                                
                                <td class="border bg-light bg-opacity-10">${fmtVal(item.INSTOK.H_1)}</td>
                                <td class="border fw-semibold">${fmtVal(item.INSTOK.H)}</td>
                                <td class="border">${fmtDev(devInstok)}</td>
                                
                                <td class="border bg-light bg-opacity-10">${fmtVal(item.INUSE.H_1)}</td>
                                <td class="border fw-semibold">${fmtVal(item.INUSE.H)}</td>
                                <td class="border">${fmtDev(devInuse)}</td>
                                
                                <td class="border bg-light bg-opacity-10">${fmtVal(item.SCRAP.H_1)}</td>
                                <td class="border fw-semibold">${fmtVal(item.SCRAP.H)}</td>
                                <td class="border">${fmtDev(devScrap)}</td>
                                
                                <td class="border text-muted" style="font-size: 0.75rem;">${item.unit}</td>
                            </tr>`;
                            tbody.append(rowHtml);
                        });

                        // Render Group Subtotal Row
                        const grpDevInwh = grpTotals.INWH.H - grpTotals.INWH.H_1;
                        const grpDevInstok = grpTotals.INSTOK.H - grpTotals.INSTOK.H_1;
                        const grpDevInuse = grpTotals.INUSE.H - grpTotals.INUSE.H_1;
                        const grpDevScrap = grpTotals.SCRAP.H - grpTotals.SCRAP.H_1;

                        function fmtValTot(val) {
                            return val > 0 ? Number(val).toLocaleString() : '0';
                        }

                        function fmtDevTot(dev) {
                            if (dev > 0) {
                                return `<span class="badge bg-success text-white fw-bold px-1.5 py-0.5 d-inline-flex align-items-center gap-0.5" style="font-size:0.65rem;"><i class="bi bi-arrow-up-short fs-6"></i>+${dev.toLocaleString()}</span>`;
                            } else if (dev < 0) {
                                return `<span class="badge bg-danger text-white fw-bold px-1.5 py-0.5 d-inline-flex align-items-center gap-0.5" style="font-size:0.65rem;"><i class="bi bi-arrow-down-short fs-6"></i>${dev.toLocaleString()}</span>`;
                            }
                            return `<span class="badge bg-warning text-dark fw-bold px-1.5 py-0.5 d-inline-flex align-items-center gap-0.5" style="font-size:0.65rem;"><i class="bi bi-arrow-right-short fs-6"></i>0</span>`;
                        }

                        const style = subtotalStyles[type] || subtotalStyles['DEFAULT'];
                        const subtotalHtml = `
                            <tr class="fw-bold" style="${style} border-bottom: 2px solid #cbd5e1;">
                                <td class="text-start ps-3 border" style="font-weight: 800; font-size: 0.8rem;">TOTAL ${type}</td>
                                
                                <td class="border">${fmtValTot(grpTotals.INWH.H_1)}</td>
                                <td class="border" style="font-weight: 800;">${fmtValTot(grpTotals.INWH.H)}</td>
                                <td class="border">${fmtDevTot(grpDevInwh)}</td>
                                
                                <td class="border">${fmtValTot(grpTotals.INSTOK.H_1)}</td>
                                <td class="border" style="font-weight: 800;">${fmtValTot(grpTotals.INSTOK.H)}</td>
                                <td class="border">${fmtDevTot(grpDevInstok)}</td>
                                
                                <td class="border">${fmtValTot(grpTotals.INUSE.H_1)}</td>
                                <td class="border" style="font-weight: 800;">${fmtValTot(grpTotals.INUSE.H)}</td>
                                <td class="border">${fmtDevTot(grpDevInuse)}</td>
                                
                                <td class="border">${fmtValTot(grpTotals.SCRAP.H_1)}</td>
                                <td class="border" style="font-weight: 800;">${fmtValTot(grpTotals.SCRAP.H)}</td>
                                <td class="border">${fmtDevTot(grpDevScrap)}</td>
                                
                                <td class="border" style="font-size: 0.75rem;">${type === 'KU' || type === 'KT' || type === 'DC' ? 'Meter' : (type === 'TIANG' ? 'Batang' : 'Pcs')}</td>
                            </tr>`;
                        tbody.append(subtotalHtml);
                    });
                }
            },
            error: function(err) {
                console.error("Failed to load catalog summary:", err);
            }
        });
    }

    // Trigger initial load and register select/input change handlers
    const initialWh = $('#catalogWhFilter').val() || 'RC';
    const initialPeriod = $('#catalogPeriodFilter').val() || '';
    loadCatalogSummary(initialWh, initialPeriod);

    $('#catalogWhFilter, #catalogPeriodFilter').on('change', function() {
        const wh = $('#catalogWhFilter').val();
        const period = $('#catalogPeriodFilter').val();
        loadCatalogSummary(wh, period);
    });
});
</script>
<?= $this->endSection() ?>
