<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<style>
.page-header { 
    background:linear-gradient(135deg,#4a148c 0%,#7b1fa2 100%); 
    border-radius:16px; 
    padding:28px 30px; 
    margin-bottom:24px; 
    color:#fff; 
    display:flex; 
    justify-content:space-between; 
    align-items:center; 
    box-shadow:0 8px 20px rgba(123,31,162,.15); 
    position: relative;
    overflow: hidden;
}
.page-header::before { 
    content: ''; 
    position: absolute; 
    top: -50px; 
    right: -50px; 
    width: 180px; 
    height: 180px; 
    border-radius: 50%; 
    background: rgba(255, 255, 255, 0.07); 
}
.page-header::after { 
    content: ''; 
    position: absolute; 
    bottom: -35px; 
    left: -35px; 
    width: 130px; 
    height: 130px; 
    border-radius: 50%; 
    background: rgba(255, 255, 255, 0.05); 
}
.page-header h1 { font-size:1.6rem; font-weight:800; margin:0; }
.page-header p { color:rgba(255,255,255,.8); margin:4px 0 0; font-size:.9rem; }
.btn-outline-action {
    background: rgba(255, 255, 255, 0.18) !important;
    border: 2px solid rgba(255, 255, 255, 0.5) !important;
    color: #fff !important; 
    border-radius: 10px !important;
    padding: 9px 20px !important; 
    font-weight: 700 !important; 
    font-size: 0.88rem !important;
    backdrop-filter: blur(4px) !important;
    transition: background 0.2s !important, transform 0.15s !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
}
.btn-outline-action:hover { background: rgba(255, 255, 255, 0.3) !important; color: #fff !important; transform: translateY(-1px) !important; }
.table-card { background:#fff; border-radius:16px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,.03); border:1px solid #f0f0f0; }
.custom-table { width:100%; border-collapse:separate; border-spacing:0; }
.custom-table th { background:#f4f6fb; font-weight:700; font-size:.78rem; text-transform:uppercase; letter-spacing:.06em; color:#555; padding:14px 16px; border:none; }
.custom-table td { padding:14px 16px; font-size:.9rem; color:#444; border-bottom:1px solid #f0f3f8; vertical-align:middle; }
.custom-table tr:hover td { background:#fafcff; }
.custom-table tr:last-child td { border-bottom:none; }
.badge-type { background:#f3e5f5; color:#7b1fa2; font-weight:700; padding:4px 12px; border-radius:20px; font-size:.78rem; display:inline-block; }
.btn-edit-sm {
    border-radius: 8px;
    padding: 5px 14px;
    font-size: 0.82rem;
    font-weight: 600;
    background: #fff8e1;
    color: #f57f17;
    border: 1.5px solid #ffe082;
    transition: background 0.15s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}
.btn-edit-sm:hover { background: #ffe082; color: #e65100; }
.btn-del-sm {
    border-radius: 8px;
    padding: 5px 14px;
    font-size: 0.82rem;
    font-weight: 600;
    background: #fce4e4;
    color: #c62828;
    border: 1.5px solid #ef9a9a;
    transition: background 0.15s;
    display: inline-flex;
    align-items: center;
}
.btn-del-sm:hover { background: #ef9a9a; color: #b71c1c; }

.dt-button.btn-add { background:rgba(255,255,255,.18)!important; border:2px solid rgba(255,255,255,.5)!important; color:#fff!important; border-radius:9px!important; padding:7px 16px!important; font-weight:700!important; font-size:.84rem!important; }
.dt-button.btn-add:hover { background:rgba(255,255,255,.3)!important; }
.dataTables_wrapper .dataTables_length select,
...dataTables_wrapper .dataTables_filter input { border-radius:10px!important; border:2px solid #e8edf5!important; padding:7px 12px; font-size:.9rem; background:#f8faff; }
.dataTables_wrapper .dataTables_filter input:focus,
.dataTables_wrapper .dataTables_length select:focus { border-color:#7b1fa2!important; outline:none; }
.dataTables_wrapper .dataTables_length label,
.dataTables_wrapper .dataTables_filter label { font-size:.88rem; color:#666; font-weight:600; }
.dataTables_wrapper .dataTables_info { font-size:.83rem; color:#888; }
.dataTables_wrapper .dataTables_paginate .paginate_button { border-radius:8px!important; padding:5px 12px!important; font-size:.85rem!important; font-weight:600; }
.dataTables_wrapper .dataTables_paginate .paginate_button.current { background:linear-gradient(135deg,#7b1fa2,#4a148c)!important; border-color:#7b1fa2!important; color:#fff!important; }
.dataTables_wrapper .dataTables_paginate .paginate_button:hover { background:#f3e5f5!important; color:#7b1fa2!important; border-color:#d0e0ff!important; }
</style>

<div class="container mt-4 mb-5">
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-graph-up-arrow me-2"></i>Predictions</h1>
            <p>Manage and analyze material demand predictions</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div id="exportBtns" class="dt-buttons"></div>
            <a href="/prediction/recommend" class="btn btn-outline-action"><i class="bi bi-lightbulb-fill me-2"></i>View Recommendations</a>
            <?php if (session()->get('role') === 'manager'): ?>
                <a href="/prediction/create" class="btn btn-outline-action"><i class="bi bi-plus-lg me-2"></i>Add Prediction</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (session()->get('role') === 'manager'): ?>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <!-- Manager Forecasting Dashboard Charts -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="table-card h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div style="background: rgba(21, 101, 192, 0.1); color: #1565c0; width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                            <i class="bi bi-graph-up fs-5"></i>
                        </div>
                        <h6 class="fw-bold text-dark m-0" style="font-size: 0.95rem;">Routine Maintenance Forecast (Rutin)</h6>
                    </div>
                    <div style="height: 220px; position: relative;">
                        <canvas id="routineForecastChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="table-card h-100">
                    <div class="d-flex align-items-center mb-3">
                        <div style="background: rgba(220, 53, 69, 0.1); color: #dc3545; width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                            <i class="bi bi-graph-up fs-5"></i>
                        </div>
                        <h6 class="fw-bold text-dark m-0" style="font-size: 0.95rem;">Incidental Job Forecast (Insidental)</h6>
                    </div>
                    <div style="height: 220px; position: relative;">
                        <canvas id="incidentalForecastChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="table-card">
                    <div class="d-flex align-items-center mb-3">
                        <div style="background: rgba(40, 167, 69, 0.1); color: #28a745; width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                            <i class="bi bi-graph-up-arrow fs-5"></i>
                        </div>
                        <h6 class="fw-bold text-dark m-0" style="font-size: 0.95rem;">Accumulated Total Demand Forecast</h6>
                    </div>
                    <div style="height: 260px; position: relative;">
                        <canvas id="accumulatedForecastChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="table-card">
        <div class="table-responsive">
            <table id="predictionTable" class="custom-table table">
                <thead>
                    <tr>
                        <th width="12%">Material Type</th>
                        <th width="12%">Warehouse</th>
                        <th width="16%">Maintenance Type</th>
                        <th width="6%">N</th>
                        <th width="12%">Target Period</th>
                        <th width="12%">Prediction Result (QTY)</th>
                        <th width="8%">MAD Error</th>
                        <th width="10%">Created At</th>
                        <th width="12%">Note</th>
                        <?php if (session()->get('role') === 'manager'): ?>
                        <th width="10%" class="text-end">Action</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($predictions)): ?>
                        <?php foreach ($predictions as $index => $prediction): ?>
                            <tr>
                                <td><span class="badge-type"><?= esc($prediction['material_type']) ?></span></td>
                                <td class="fw-semibold text-dark"><?= esc($prediction['warehouse']) ?></td>
                                <td>
                                    <?php 
                                    $mType = esc($prediction['maintenance_type'] ?? 'Maintenance Routine');
                                    if ($mType === 'Maintenance Incidental') {
                                        $badgeClass = 'bg-danger text-white';
                                        $badgeStyle = '';
                                    } else {
                                        $badgeClass = 'text-white';
                                        $badgeStyle = 'background: #1565c0; color: #ffffff !important; border: none !important;';
                                    }
                                    ?>
                                    <span class="badge <?= $badgeClass ?> fw-semibold rounded-pill px-3 py-1" style="font-size: 0.8rem; <?= $badgeStyle ?>">
                                        <?= $mType ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary text-white fw-bold px-2 py-1" style="font-size: 0.82rem;">
                                        n = <?= esc($prediction['periode_n'] ?? '3') ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 fw-bold px-3 py-1" style="font-size: 0.8rem;">
                                        <?= esc($prediction['target_period'] ?: '-') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $resVal = $prediction['prediction_result'];
                                    if (empty($resVal) || $resVal === '0 Unit') {
                                        $mTypeUpper = strtoupper(trim($prediction['material_type'] ?? ''));
                                        $unit = 'Unit';
                                        if (in_array($mTypeUpper, ['DC', 'KU', 'KD'])) {
                                            $unit = 'Meter';
                                        } elseif (in_array($mTypeUpper, ['ODP', 'ODC', 'CLOSURE'])) {
                                            $unit = 'Pcs';
                                        } elseif ($mTypeUpper === 'TIANG') {
                                            $unit = 'Batang';
                                        }
                                        $resVal = '0 ' . $unit;
                                    }
                                    ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 fw-bold px-3 py-1" style="font-size: 0.82rem;">
                                        <?= esc($resVal) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $madDisplay = esc($prediction['mad_error']) ?: '0.00';
                                    ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 fw-bold px-3 py-1" style="font-size: 0.82rem;">
                                        <?= $madDisplay ?>
                                    </span>
                                </td>
                                <td class="text-muted" style="font-size:0.83rem; white-space: nowrap;"><?= !empty($prediction['created_at']) ? date('d M Y', strtotime($prediction['created_at'])) : '-' ?></td>
                                <td><?= esc($prediction['note'] ?: '-') ?></td>
                                <?php if (session()->get('role') === 'manager'): ?>
                                <td class="text-end" style="white-space: nowrap;">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <a href="/prediction/edit/<?= $prediction['id_prediction'] ?>" class="btn btn-edit-sm" title="Edit">
                                            <i class="bi bi-pencil me-1"></i>Edit
                                        </a>
                                        <form action="/prediction/delete/<?= $prediction['id_prediction'] ?>" method="post" class="m-0 d-inline" onsubmit="return confirm('Delete this prediction?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-del-sm" title="Delete">
                                                <i class="bi bi-trash me-1"></i>Delete
                                            </button>
                                        </form>
                                    </div>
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

<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script>
$(document).ready(function() {
    const dt = $('#predictionTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10,25,50,100,-1],[10,25,50,100,'All']],
        dom: '<"d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"lf>rt<"d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3"ip>',
        buttons: [{ extend:'csv', text:'<i class="bi bi-download me-1"></i> Export CSV', className:'dt-button btn-add', filename:'predictions_list' }],
        language: { search:'', searchPlaceholder:'Search...', lengthMenu:'Show _MENU_ entries', info:'Showing _START_–_END_ of _TOTAL_', paginate:{previous:'‹',next:'›'} },
        columnDefs: [
            <?php if (session()->get('role') === 'manager'): ?>
                { orderable: false, targets: [9] }
            <?php endif; ?>
        ]
    });
    dt.buttons().container().appendTo('#exportBtns');

    <?php if (session()->get('role') === 'manager'): ?>
    const labels = <?= json_encode($chartLabels) ?>;
    
    // 1. Routine Chart
    new Chart(document.getElementById('routineForecastChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Actual Demand',
                    data: <?= json_encode($routineData) ?>,
                    borderColor: '#1565c0',
                    backgroundColor: 'rgba(21, 101, 192, 0.08)',
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#1565c0',
                    pointRadius: 4,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Forecasted Trend',
                    data: <?= json_encode($routineForecast) ?>,
                    borderColor: 'rgba(21, 101, 192, 0.4)',
                    borderDash: [5, 5],
                    borderWidth: 2,
                    pointRadius: 0,
                    fill: false,
                    tension: 0.4
                }
            ]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { weight: 'bold' } } }
            }
        }
    });

    // 2. Incidental Chart
    new Chart(document.getElementById('incidentalForecastChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Actual Demand',
                    data: <?= json_encode($incidentalData) ?>,
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.08)',
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#dc3545',
                    pointRadius: 4,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Forecasted Trend',
                    data: <?= json_encode($incidentalForecast) ?>,
                    borderColor: 'rgba(220, 53, 69, 0.4)',
                    borderDash: [5, 5],
                    borderWidth: 2,
                    pointRadius: 0,
                    fill: false,
                    tension: 0.4
                }
            ]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { weight: 'bold' } } }
            }
        }
    });

    // 3. Accumulated Chart
    new Chart(document.getElementById('accumulatedForecastChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Actual Accumulated',
                    data: <?= json_encode($accumulatedData) ?>,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.08)',
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#28a745',
                    pointRadius: 4,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Forecasted Accumulated',
                    data: <?= json_encode($accumulatedForecast) ?>,
                    borderColor: 'rgba(40, 167, 69, 0.4)',
                    borderDash: [5, 5],
                    borderWidth: 2,
                    pointRadius: 0,
                    fill: false,
                    tension: 0.4
                }
            ]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { weight: 'bold' } } }
            }
        }
    });
    <?php endif; ?>
});
</script>
<?= $this->endSection() ?>
