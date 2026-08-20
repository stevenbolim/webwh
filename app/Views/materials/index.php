<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<style>
.page-hero {
    background: linear-gradient(135deg, #1a237e 0%, #1565c0 60%, #0288d1 100%);
    border-radius: 16px;
    padding: 28px 30px;
    margin-bottom: 24px;
    position: relative;
    overflow: visible;
    color: #fff;
}
.page-hero::before { content:''; position:absolute; top:0; right:0; width:150px; height:150px; border-radius:50%; background:rgba(255,255,255,.07); pointer-events: none; }
.page-hero::after  { content:''; position:absolute; bottom:0; left:0; width:100px; height:100px; border-radius:50%; background:rgba(255,255,255,.05); pointer-events: none; }
.page-hero h2 { font-weight:800; margin:0; font-size:1.55rem; position:relative; z-index:1; }
.page-hero p  { margin:4px 0 0; opacity:.8; font-size:.9rem; position:relative; z-index:1; }
.hero-actions { position:relative; z-index:1; }
.btn-hero {
    background: rgba(255,255,255,.18);
    border: 2px solid rgba(255,255,255,.5);
    color: #fff; border-radius:10px;
    padding: 9px 20px; font-weight:700; font-size:.88rem;
    backdrop-filter: blur(4px);
    transition: background .2s, transform .15s;
}
.badge-priority { font-weight: 700; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; display: inline-block; }
.priority-high { background: #ffebee; color: #c62828; }
.priority-medium { background: #fff3e0; color: #ef6c00; }
.priority-low { background: #e0f2f1; color: #00695c; }


/* DataTables toolbar override */
.dt-toolbar { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:16px; }
.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input {
    border-radius: 10px !important;
    border: 2px solid #e8edf5 !important;
    padding: 7px 12px;
    font-size: .9rem;
    background: #f8faff;
    transition: border-color .2s;
}
.dataTables_wrapper .dataTables_filter input:focus,
.dataTables_wrapper .dataTables_length select:focus {
    border-color: #1565c0 !important;
    outline: none;
    background: #fff;
}
.dataTables_wrapper .dataTables_filter label,
.dataTables_wrapper .dataTables_length label { font-size:.88rem; color:#666; font-weight:600; }
.dataTables_wrapper .dataTables_info { font-size:.83rem; color:#888; }
.dataTables_wrapper .dataTables_paginate .paginate_button {
    border-radius: 8px !important;
    padding: 5px 12px !important;
    font-size: .85rem !important;
    font-weight: 600;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: linear-gradient(135deg,#1565c0,#0288d1) !important;
    border-color: #1565c0 !important;
    color: #fff !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: #eaf1ff !important;
    color: #1565c0 !important;
    border-color: #d0e0ff !important;
}

/* Buttons (Export) */
.dt-buttons { display:flex; gap:6px; }
.dt-button {
    background: rgba(255,255,255,.18) !important;
    border: 2px solid rgba(255,255,255,.5) !important;
    color: #fff !important;
    border-radius: 9px !important;
    padding: 7px 16px !important;
    font-weight: 700 !important;
    font-size: .84rem !important;
    backdrop-filter: blur(4px);
    transition: background .2s !important;
}
.dt-button:hover { background: rgba(255,255,255,.3) !important; }

/* Table Card */
.table-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 24px rgba(0,0,0,.08);
    overflow: hidden;
}
.table-card table thead th,
.tab-content table thead th {
    background: #f4f6fb;
    color: #555;
    font-size: .78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    border: none;
    padding: 14px 14px;
    white-space: nowrap;
}
.table-card table tbody td,
.tab-content table tbody td {
    padding: 11px 14px;
    vertical-align: middle;
    border-color: #f0f3f8;
    font-size: .9rem;
}
.table-card table tbody tr:hover,
.tab-content table tbody tr:hover { background: #f8fbff; }
.mat-photo { width:70px; height:70px; border-radius:12px; object-fit:cover; border:2px solid #e0e7ff; transition:transform 0.2s, box-shadow 0.2s; cursor:pointer; }
.mat-photo:hover { transform:scale(1.15); box-shadow:0 4px 12px rgba(0,0,0,0.15); position:relative; z-index:10; }
.badge-cat {
    display:inline-block; padding:3px 10px; border-radius:20px;
    font-size:.73rem; font-weight:700; text-transform:uppercase; letter-spacing:.04em;
}
.badge-instok { background:#e3f0ff; color:#1565c0; }
.badge-scrap  { background:#fff3e0; color:#e65100; }
.badge-pend   { background:#fff8e1; color:#f57f17; }
.badge-avail  { background:#e8f5e9; color:#2e7d32; }
.badge-used   { background:#fce4e4; color:#c62828; }
.btn-view-sm, .btn-edit-sm, .btn-del-sm, .btn-print-sm {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: .8rem;
    font-weight: 600;
    transition: background .15s, border-color .15s;
    text-decoration: none;
    white-space: nowrap;
}
.btn-view-sm { background:#e3f0ff; color:#1565c0; border:1.5px solid #90caf9; }
.btn-view-sm:hover { background:#bbdefb; color:#0d47a1; }
.btn-edit-sm { background:#fff8e1; color:#f57f17; border:1.5px solid #ffe082; }
.btn-edit-sm:hover { background:#ffe082; color:#e65100; }
.btn-del-sm  { background:#fce4e4; color:#c62828; border:1.5px solid #ef9a9a; }
.btn-del-sm:hover { background:#ef9a9a; color:#b71c1c; }
.btn-print-sm { background:#f3f4f6; color:#374151; border:1.5px solid #d1d5db; }
.btn-print-sm:hover { background:#e5e7eb; color:#111827; }
.btn-approve-sm {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    border-radius: 8px;
    padding: 6px 13px;
    font-size: .8rem;
    font-weight: 700;
    transition: background .15s, border-color .15s;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    border: 1.5px solid #a5d6a7;
    background: #e8f5e9;
    color: #2e7d32;
}
.btn-approve-sm:hover { background: #a5d6a7; color: #1b5e20; }
.btn-reject-sm {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    border-radius: 8px;
    padding: 6px 13px;
    font-size: .8rem;
    font-weight: 700;
    transition: background .15s, border-color .15s;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    border: 1.5px solid #ef9a9a;
    background: #fce4e4;
    color: #c62828;
}
.btn-reject-sm:hover { background: #ef9a9a; color: #b71c1c; }
.btn-distribute-sm {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    border-radius: 8px;
    padding: 6px 13px;
    font-size: .8rem;
    font-weight: 700;
    transition: background .15s, border-color .15s;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    border: 1.5px solid #b8d5ff;
    background: #e3efff;
    color: #1565c0;
}
.btn-distribute-sm:hover { background: #b8d5ff; color: #0d47a1; }

/* Tabs */
.nav-tabs .nav-link { font-weight:700; font-size:.88rem; border-radius:10px 10px 0 0 !important; color:#888; }
.nav-tabs .nav-link.active { color:#1565c0; background:#f4f6fb; border-bottom-color:#f4f6fb; }
.tab-content { background:#fff; border:1px solid #e8edf5; border-top:none; border-radius:0 0 14px 14px; overflow:hidden; }

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.15); }
    100% { transform: scale(1); }
}
</style>

<div class="container-fluid">

    <!-- Hero -->
    <div class="page-hero d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2><i class="bi bi-box-seam me-2"></i>Materials</h2>
            <p>Manage INSTOK and SCRAP materials inventory</p>
        </div>
        <div class="hero-actions d-flex align-items-center gap-2">
            <?php if (session()->get('role') !== 'teknisi'): ?>
            <div class="dropdown d-inline-block">
                <button class="btn btn-hero dropdown-toggle" type="button" id="printStockOpnameDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background: linear-gradient(135deg, #1565c0, #0d47a1); border: none;">
                    <i class="bi bi-printer me-1"></i> Print Stock Opname
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" aria-labelledby="printStockOpnameDropdown" style="border-radius: 12px; padding: 6px; min-width: 190px;">
                    <li>
                        <a class="dropdown-item py-2" href="/materials/stock-take?type=ALL" target="_blank" style="border-radius: 8px; font-weight: 600; font-size: 0.88rem;">
                            <i class="bi bi-collection me-2 text-primary"></i> Print All Stock
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="/materials/stock-take?type=INSTOK" target="_blank" style="border-radius: 8px; font-weight: 600; font-size: 0.88rem;">
                            <i class="bi bi-layers me-2 text-success"></i> Print INSTOK Only
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="/materials/stock-take?type=SCRAP" target="_blank" style="border-radius: 8px; font-weight: 600; font-size: 0.88rem;">
                            <i class="bi bi-trash3 me-2 text-danger"></i> Print SCRAP Only
                        </a>
                    </li>
                </ul>
            </div>
            <?php endif; ?>
            <!-- CSV export buttons will be injected here by DataTables -->
            <?php if (session()->get('role') !== 'teknisi'): ?>
            <div id="exportBtns" class="dt-buttons"></div>
            <?php endif; ?>
            <?php if (session()->get('role') === 'admin' || session()->get('role') === 'staff'): ?>
                <a href="/materials/create" class="btn btn-hero">
                    <i class="bi bi-plus-lg me-1"></i> Add Material
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3">
            <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-0" id="materialTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="instok-tab" data-bs-toggle="tab" data-bs-target="#instok" type="button">
                <i class="bi bi-layers me-1"></i> INSTOK
                <span class="badge bg-primary ms-1" style="font-size:.72rem;"><?= count($instok ?? []) ?></span>
            </button>
        </li>
        <?php if (session()->get('role') !== 'teknisi'): ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="scrap-tab" data-bs-toggle="tab" data-bs-target="#scrap" type="button">
                <i class="bi bi-trash2 me-1"></i> SCRAP
                <span class="badge bg-warning text-dark ms-1" style="font-size:.72rem;"><?= count($scrap ?? []) ?></span>
            </button>
        </li>
        <?php endif; ?>
        <?php if (session()->get('role') === 'staff' || session()->get('role') === 'admin' || session()->get('role') === 'manager'): ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="other-tab" data-bs-toggle="tab" data-bs-target="#otherStockTab" type="button">
                <i class="bi bi-globe me-1"></i> Other Warehouse Stock
                <span class="badge bg-info text-dark ms-1" style="font-size:.72rem;"><?= count($otherStock ?? []) ?></span>
            </button>
        </li>
        <?php endif; ?>
        <?php if (session()->get('role') !== 'teknisi'): ?>
        <?php 
            $pendingIncomingCount = 0;
            if (!empty($incomingRequests)) {
                foreach ($incomingRequests as $req) {
                    if (isset($req['status']) && strtolower($req['status']) === 'pending') {
                        $pendingIncomingCount++;
                    }
                }
            }
        ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="requests-tab" data-bs-toggle="tab" data-bs-target="#requestsTab" type="button">
                <i class="bi bi-chat-left-text me-1"></i> Material Requests
                <?php if ($pendingIncomingCount > 0): ?>
                    <span class="badge bg-danger ms-1 rounded-pill" style="font-size:.72rem; padding: 3px 8px; font-weight: 800; animation: pulse 2s infinite;"><?= $pendingIncomingCount ?></span>
                <?php endif; ?>
            </button>
        </li>
        <?php endif; ?>
    </ul>

    <div class="tab-content" id="materialTabContent">
        <!-- INSTOK Tab -->
        <div class="tab-pane fade show active" id="instok" role="tabpanel">
            <div class="p-3">
                <div class="table-responsive">
                <table id="instokTable" class="table" style="width:100%">
                    <thead>
                        <tr>
                            <th>QR Code</th>
                            <th>Created At</th>
                            <th>Warehouse</th>
                            <th>Photo</th>
                            <th>Material Name</th>
                            <th>Type</th>
                            <th>Unit</th>
                            <th>Year</th>
                            <th>Measure</th>
                            <th>Core Capacity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($instok) && is_array($instok)): ?>
                            <?php foreach ($instok as $material): ?>
                                <tr>
                                    <td><code style="font-size:.78rem;background:#f4f6fb;padding:3px 7px;border-radius:6px;"><?= esc($material['qr_code']) ?></code></td>
                                    <td class="text-muted" style="font-size:0.83rem; white-space: nowrap;">
                                        <?= !empty($material['created_at']) ? date('d M Y', strtotime($material['created_at'])) : '-' ?>
                                        <?php 
                                        if (!empty($material['created_at'])) {
                                            $days = floor((time() - strtotime($material['created_at'])) / 86400);
                                            if ($days >= 30) {
                                                echo '<br><span class="badge bg-warning text-dark mt-1" style="font-size: 0.7rem; font-weight: 700;"><i class="bi bi-clock-history me-1"></i>Aging: ' . $days . ' Days</span>';
                                            }
                                        }
                                        ?>
                                    </td>
                                    <td><span class="badge bg-secondary"><?= esc($material['warehouse_name'] ?? 'RC/AREA') ?></span></td>
                                    <td>
                                        <?php if (!empty($material['photo'])): ?>
                                            <a href="/uploads/<?= esc($material['photo']) ?>" target="_blank" title="Click to view full size">
                                                <img src="/uploads/<?= esc($material['photo']) ?>" class="mat-photo" alt="">
                                            </a>
                                        <?php else: ?>
                                            <div style="width:46px;height:46px;border-radius:10px;background:#f0f3f8;display:flex;align-items:center;justify-content:center;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-semibold"><?= esc($material['material_name']) ?></td>
                                    <td><?= esc($material['material_type']) ?></td>
                                    <td><?= esc($material['unit']) ?></td>
                                    <td><?= (empty($material['year_of_manufacture']) || $material['year_of_manufacture'] == '0' || $material['year_of_manufacture'] == '0000') ? '-' : esc($material['year_of_manufacture']) ?></td>
                                    <td><?= (float)$material['length'] ?></td>
                                    <td><?= esc($material['core_capacity']) ?></td>
                                    <td>
                                        <div class="d-flex gap-1 flex-nowrap">
                                            <a href="#" class="btn btn-view-sm btn-detail-trigger" title="Detail"
                                               data-qr="<?= esc($material['qr_code']) ?>"
                                               data-time="<?= !empty($material['created_at']) ? date('d M Y', strtotime($material['created_at'])) : '-' ?>"
                                               data-branch="<?= esc($material['warehouse_name'] ?? 'RC/AREA') ?>"
                                               data-category="<?= esc($material['category']) ?>"
                                               data-status="<?= esc($material['status']) ?>"
                                               data-name="<?= esc($material['material_name']) ?>"
                                               data-type="<?= esc($material['material_type']) ?>"
                                               data-length="<?= (float)$material['length'] ?> <?= esc($material['unit']) ?>"
                                               data-core="<?= esc($material['core_capacity']) ?>"
                                               data-year="<?= (empty($material['year_of_manufacture']) || $material['year_of_manufacture'] == '0' || $material['year_of_manufacture'] == '0000') ? '-' : esc($material['year_of_manufacture']) ?>"
                                               data-photo="<?= esc($material['photo']) ?>">
                                                <i class="bi bi-eye me-1"></i>Detail
                                            </a>
                                            <?php if (session()->get('role') === 'admin' || session()->get('role') === 'staff'): ?>
                                                <a href="/materials/edit/<?= $material['id_material'] ?>" class="btn btn-edit-sm" title="Edit"><i class="bi bi-pencil me-1"></i>Edit</a>
                                            <?php endif; ?>
                                            <?php if (session()->get('role') !== 'teknisi'): ?>
                                                <a href="/materials/print/<?= $material['id_material'] ?>" target="_blank" class="btn btn-print-sm" title="Print Document"><i class="bi bi-printer me-1"></i>Print</a> <a href="/materials/print-label/<?= $material['id_material'] ?>" target="_blank" class="btn btn-print-sm" title="Print Sticker" style="background:#e0f2f1; color:#00695c; border:1.5px solid #80cbc4; margin-left:4px;"><i class="bi bi-tag me-1"></i>Label</a>
                                            <?php endif; ?>
                                            <?php if (session()->get('role') === 'admin' || session()->get('role') === 'staff'): ?>
                                                <form action="/materials/delete/<?= $material['id_material'] ?>" method="post" class="d-inline"
                                                    onsubmit="return confirm('Delete this material?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-del-sm" title="Delete"><i class="bi bi-trash me-1"></i>Delete</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <!-- SCRAP Tab -->
        <?php if (session()->get('role') !== 'teknisi'): ?>
        <div class="tab-pane fade" id="scrap" role="tabpanel">
            <div class="p-3">
                <div class="table-responsive">
                <table id="scrapTable" class="table" style="width:100%">
                    <thead>
                        <tr>
                            <th>QR Code</th>
                            <th>Created At</th>
                            <th>Warehouse</th>
                            <th>Photo</th>
                            <th>Material Name</th>
                            <th>Type</th>
                            <th>Unit</th>
                            <th>Year</th>
                            <th>Measure</th>
                            <th>Core Cap.</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($scrap) && is_array($scrap)): ?>
                            <?php foreach ($scrap as $material): ?>
                                <tr>
                                    <td><code style="font-size:.78rem;background:#f4f6fb;padding:3px 7px;border-radius:6px;"><?= esc($material['qr_code']) ?></code></td>
                                    <td class="text-muted" style="font-size:0.83rem; white-space: nowrap;"><?= !empty($material['created_at']) ? date('d M Y', strtotime($material['created_at'])) : '-' ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($material['warehouse_name'] ?? 'RC/AREA') ?></span></td>
                                    <td>
                                        <?php if (!empty($material['photo'])): ?>
                                            <a href="/uploads/<?= esc($material['photo']) ?>" target="_blank" title="Click to view full size">
                                                <img src="/uploads/<?= esc($material['photo']) ?>" class="mat-photo" alt="">
                                            </a>
                                        <?php else: ?>
                                            <div style="width:46px;height:46px;border-radius:10px;background:#f0f3f8;display:flex;align-items:center;justify-content:center;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-semibold"><?= esc($material['material_name']) ?></td>
                                    <td><?= esc($material['material_type']) ?></td>
                                    <td><?= esc($material['unit']) ?></td>
                                    <td><?= (empty($material['year_of_manufacture']) || $material['year_of_manufacture'] == '0' || $material['year_of_manufacture'] == '0000') ? '-' : esc($material['year_of_manufacture']) ?></td>
                                    <td><?= (float)$material['length'] ?></td>
                                    <td><?= esc($material['core_capacity']) ?></td>
                                    <td>
                                        <div class="d-flex gap-1 flex-nowrap">
                                            <a href="#" class="btn btn-view-sm btn-detail-trigger" title="Detail"
                                               data-qr="<?= esc($material['qr_code']) ?>"
                                               data-time="<?= !empty($material['created_at']) ? date('d M Y', strtotime($material['created_at'])) : '-' ?>"
                                               data-branch="<?= esc($material['warehouse_name'] ?? 'RC/AREA') ?>"
                                               data-category="<?= esc($material['category']) ?>"
                                               data-status="<?= esc($material['status']) ?>"
                                               data-name="<?= esc($material['material_name']) ?>"
                                               data-type="<?= esc($material['material_type']) ?>"
                                               data-length="<?= (float)$material['length'] ?> <?= esc($material['unit']) ?>"
                                               data-core="<?= esc($material['core_capacity']) ?>"
                                               data-year="<?= (empty($material['year_of_manufacture']) || $material['year_of_manufacture'] == '0' || $material['year_of_manufacture'] == '0000') ? '-' : esc($material['year_of_manufacture']) ?>"
                                               data-photo="<?= esc($material['photo']) ?>">
                                                <i class="bi bi-eye me-1"></i>Detail
                                            </a>
                                            <?php if (session()->get('role') === 'admin' || session()->get('role') === 'staff'): ?>
                                                <a href="/materials/edit/<?= $material['id_material'] ?>" class="btn btn-edit-sm" title="Edit"><i class="bi bi-pencil me-1"></i>Edit</a>
                                            <?php endif; ?>
                                            <?php if (session()->get('role') !== 'teknisi'): ?>
                                                <a href="/materials/print/<?= $material['id_material'] ?>" target="_blank" class="btn btn-print-sm" title="Print Document"><i class="bi bi-printer me-1"></i>Print</a> <a href="/materials/print-label/<?= $material['id_material'] ?>" target="_blank" class="btn btn-print-sm" title="Print Sticker" style="background:#e0f2f1; color:#00695c; border:1.5px solid #80cbc4; margin-left:4px;"><i class="bi bi-tag me-1"></i>Label</a>
                                            <?php endif; ?>
                                            <?php if (session()->get('role') === 'admin' || session()->get('role') === 'staff'): ?>
                                                <form action="/materials/delete/<?= $material['id_material'] ?>" method="post" class="d-inline"
                                                    onsubmit="return confirm('Delete this material?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-del-sm" title="Delete"><i class="bi bi-trash me-1"></i>Delete</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Other Stock Tab -->
        <?php if (session()->get('role') === 'staff' || session()->get('role') === 'admin' || session()->get('role') === 'manager'): ?>
        <div class="tab-pane fade" id="otherStockTab" role="tabpanel">
            <div class="table-card p-3">
                <div class="table-responsive">
                <table id="otherStockTable" class="table" style="width:100%">
                    <thead>
                        <tr>
                            <th>QR Code</th>
                            <th>Created At</th>
                            <th>Warehouse</th>
                            <th>Photo</th>
                            <th>Material Name</th>
                            <th>Type</th>
                            <th>Unit</th>
                            <th>Year</th>
                            <th>Measure</th>
                            <th>Core Cap.</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($otherStock) && is_array($otherStock)): ?>
                            <?php foreach ($otherStock as $material): ?>
                                <tr>
                                    <td><code style="font-size:.78rem;background:#f4f6fb;padding:3px 7px;border-radius:6px;"><?= esc($material['qr_code']) ?></code></td>
                                    <td class="text-muted" style="font-size:0.83rem; white-space: nowrap;"><?= !empty($material['created_at']) ? date('d M Y', strtotime($material['created_at'])) : '-' ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($material['warehouse_name'] ?? '') ?></span></td>
                                    <td>
                                        <?php if (!empty($material['photo'])): ?>
                                            <a href="/uploads/<?= esc($material['photo']) ?>" target="_blank" title="Click to view full size">
                                                <img src="/uploads/<?= esc($material['photo']) ?>" class="mat-photo" alt="">
                                            </a>
                                        <?php else: ?>
                                            <div style="width:46px;height:46px;border-radius:10px;background:#f0f3f8;display:flex;align-items:center;justify-content:center;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-semibold"><?= esc($material['material_name']) ?></td>
                                    <td><?= esc($material['material_type']) ?></td>
                                    <td><?= esc($material['unit']) ?></td>
                                    <td><?= (empty($material['year_of_manufacture']) || $material['year_of_manufacture'] == '0' || $material['year_of_manufacture'] == '0000') ? '-' : esc($material['year_of_manufacture']) ?></td>
                                    <td><?= (float)$material['length'] ?></td>
                                    <td><?= esc($material['core_capacity']) ?></td>
                                    <td>
                                        <?php if (session()->get('role') === 'manager'): ?>
                                            <span class="text-muted" style="font-size:0.85rem;">View Only</span>
                                        <?php elseif (!empty($material['is_requested'])): ?>
                                            <span class="badge bg-secondary rounded-pill px-3 py-2" style="font-size:0.8rem;"><i class="bi bi-clock-history me-1"></i> Already Requested</span>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 btn-request-trigger" 
                                                    data-id="<?= $material['id_material'] ?>" 
                                                    data-name="<?= esc($material['material_name']) ?>"
                                                    data-branch="<?= esc($material['warehouse_name'] ?? '') ?>">
                                                <i class="bi bi-send me-1"></i> Request Item
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Requests Tab -->
        <?php if (session()->get('role') !== 'teknisi'): ?>
        <?php
        if (!function_exists('get_relative_time')) {
            function get_relative_time($datetime) {
                if (empty($datetime)) return '-';
                $time = strtotime($datetime);
                $diff = time() - $time;
                if ($diff < 0) $diff = 0;
                if ($diff < 60) return 'Just now';
                
                $intervals = [
                    31536000 => 'year',
                    2592000  => 'month',
                    604800   => 'week',
                    86400    => 'day',
                    3600     => 'hour',
                    60       => 'minute'
                ];
                
                foreach ($intervals as $secs => $label) {
                    $div = $diff / $secs;
                    if ($div >= 1) {
                        $value = round($div);
                        return $value . ' ' . $label . ($value > 1 ? 's' : '') . ' ago';
                    }
                }
                return '-';
            }
        }
        ?>
        <div class="tab-pane fade" id="requestsTab" role="tabpanel">
            <div class="p-4" style="background:#fff;">
                
                <h5 class="fw-bold mb-3 text-primary"><i class="bi bi-arrow-down-left-circle me-2"></i>Incoming Requests</h5>
                <div class="table-card p-3 mb-5">
                    <div class="table-responsive">
                    <table id="incomingReqTable" class="table" style="width:100%">
                        <thead>
                            <tr>
                                <th>QR Code</th>
                                <th>Created At</th>
                                <th>From Warehouse</th>
                                <th>Photo</th>
                                <th>Material Name</th>
                                <th>Type</th>
                                <th>Priority</th>
                                <th>Notes</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($incomingRequests) && is_array($incomingRequests)): ?>
                                <?php foreach ($incomingRequests as $req): ?>
                                    <tr>
                                        <td><code><?= esc($req['qr_code']) ?></code></td>
                                        <td style="white-space: nowrap;">
                                            <div class="fw-semibold text-dark" style="font-size: 0.88rem;">
                                                <?= !empty($req['created_at']) ? date('d M Y', strtotime($req['created_at'])) : '-' ?>
                                            </div>
                                            <?php if (!empty($req['created_at'])): ?>
                                                <div class="text-muted" style="font-size: 0.76rem; font-weight: 500;">
                                                    <i class="bi bi-clock me-1"></i><?= get_relative_time($req['created_at']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge bg-secondary text-white fw-bold"><?= esc($req['requesting_branch_name']) ?></span></td>
                                        <td>
                                            <?php if (!empty($req['photo'])): ?>
                                                <a href="/uploads/<?= esc($req['photo']) ?>" target="_blank" title="Click to view full size">
                                                    <img src="/uploads/<?= esc($req['photo']) ?>" class="mat-photo" alt="">
                                                </a>
                                            <?php else: ?>
                                                <div style="width:46px;height:46px;border-radius:10px;background:#f0f3f8;display:flex;align-items:center;justify-content:center;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-semibold"><?= esc($req['material_name']) ?></td>
                                        <td><?= esc($req['material_type']) ?></td>
                                        <td>
                                            <?php 
                                            $prio = esc($req['priority'] ?: 'Medium'); 
                                            $prioClass = 'priority-low';
                                            if ($prio === 'High') $prioClass = 'priority-high';
                                            if ($prio === 'Medium') $prioClass = 'priority-medium';
                                            ?>
                                            <span class="badge-priority <?= $prioClass ?>"><?= $prio ?></span>
                                        </td>
                                        <td><span class="text-secondary fw-medium" style="font-size: 0.85rem;"><?= esc($req['note'] ?: '-') ?></span></td>
                                        <td>
                                            <span class="badge <?= $req['status'] === 'Pending' ? 'bg-warning text-white' : ($req['status'] === 'Approved' ? 'bg-success text-white' : ($req['status'] === 'Distributed' ? 'bg-primary text-white' : ($req['status'] === 'Received' ? 'bg-success text-white' : 'bg-danger text-white'))) ?>">
                                                <?= esc($req['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (session()->get('role') === 'manager'): ?>
                                                <span class="text-muted" style="font-size:0.85rem;">View Only</span>
                                            <?php elseif ($req['status'] === 'Pending'): ?>
                                            <div class="d-flex gap-1">
                                                    <form action="/materials/request-approve/<?= $req['id_material_request'] ?>" method="post" style="display:inline;">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn-approve-sm"><i class="bi bi-check-lg"></i> Approve</button>
                                                    </form>
                                                    <form action="/materials/request-reject/<?= $req['id_material_request'] ?>" method="post" style="display:inline;">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn-reject-sm"><i class="bi bi-x-lg"></i> Reject</button>
                                                    </form>
                                                </div>
                                            <?php elseif ($req['status'] === 'Approved'): ?>
                                                 <a href="/distribution/create?qr_code=<?= esc($req['qr_code']) ?>&branch_id=<?= esc($req['id_requesting_warehouse']) ?>" class="btn-distribute-sm">
                                                    <i class="bi bi-truck"></i> Send / Distribute
                                                 </a>
                                            <?php else: ?>
                                                <span class="text-muted" style="font-size:0.85rem;">No action available</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    </div>
                </div>

                <h5 class="fw-bold mb-3 text-secondary mt-4"><i class="bi bi-arrow-up-right-circle me-2"></i>Sent Requests</h5>
                <div class="table-card p-3">
                    <div class="table-responsive">
                    <table id="sentReqTable" class="table" style="width:100%">
                        <thead>
                            <tr>
                                <th>QR Code</th>
                                <th>Requested At</th>
                                <th>To Warehouse</th>
                                <th>Photo</th>
                                <th>Material Name</th>
                                <th>Type</th>
                                <th>Priority</th>
                                <th>Notes</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($sentRequests) && is_array($sentRequests)): ?>
                                <?php foreach ($sentRequests as $req): ?>
                                    <tr>
                                        <td><code><?= esc($req['qr_code']) ?></code></td>
                                        <td style="white-space: nowrap;">
                                            <div class="fw-semibold text-dark" style="font-size: 0.88rem;">
                                                <?= !empty($req['created_at']) ? date('d M Y H:i', strtotime($req['created_at'])) : '-' ?>
                                            </div>
                                            <?php if (!empty($req['created_at'])): ?>
                                                <div class="text-muted" style="font-size: 0.76rem; font-weight: 500;">
                                                    <i class="bi bi-clock me-1"></i><?= get_relative_time($req['created_at']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge bg-secondary"><?= esc($req['target_branch_name']) ?></span></td>
                                        <td>
                                            <?php if (!empty($req['photo'])): ?>
                                                <a href="/uploads/<?= esc($req['photo']) ?>" target="_blank" title="Click to view full size">
                                                    <img src="/uploads/<?= esc($req['photo']) ?>" class="mat-photo" alt="">
                                                </a>
                                            <?php else: ?>
                                                <div style="width:46px;height:46px;border-radius:10px;background:#f0f3f8;display:flex;align-items:center;justify-content:center;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-semibold"><?= esc($req['material_name']) ?></td>
                                        <td><?= esc($req['material_type']) ?></td>
                                        <td>
                                            <?php 
                                            $prio = esc($req['priority'] ?: 'Medium'); 
                                            $prioClass = 'priority-low';
                                            if ($prio === 'High') $prioClass = 'priority-high';
                                            if ($prio === 'Medium') $prioClass = 'priority-medium';
                                            ?>
                                            <span class="badge-priority <?= $prioClass ?>"><?= $prio ?></span>
                                        </td>
                                        <td><span class="text-secondary fw-medium" style="font-size: 0.85rem;"><?= esc($req['note'] ?: '-') ?></span></td>
                                        <td>
                                            <span class="badge" style="color: #ffffff !important; font-weight: bold; background-color: <?= $req['status'] === 'Pending' ? '#ff9800' : ($req['status'] === 'Approved' ? '#198754' : ($req['status'] === 'Distributed' ? '#0d6efd' : ($req['status'] === 'Received' ? '#198754' : '#dc3545'))) ?> !important;">
                                                <?= esc($req['status']) ?>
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
        </div>
        <?php endif; ?>

    </div>

</div>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script>
const dtConfig = {
    order: [],
    pageLength: 10,
    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
    dom: '<"dt-top d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"lf>rt<"dt-bot d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3"ip>',
    buttons: [{ extend:'csv', text:'<i class="bi bi-download me-1"></i> Export CSV', className:'dt-button' }],
    language: {
        search: '',
        searchPlaceholder: 'Search...',
        lengthMenu: 'Show _MENU_ entries',
        info: 'Showing _START_–_END_ of _TOTAL_ entries',
        paginate: { previous: '‹', next: '›' }
    },
    columnDefs: [{ orderable: false, targets: [3, 10] }]
};

let instokDT, scrapDT, otherStockDT, incomingReqDT, sentReqDT;

function setupMaterialTypeFilter(tableId, tableDT, colIndex) {
    if (!tableDT) return;
    
    const filterSelect = $('<select class="form-select d-inline-block me-2" style="width: 170px; border-radius: 10px; border: 2px solid #e8edf5; padding: 6px 12px; font-size: 0.88rem; font-weight: 600; color: #444; background: #f8faff; transition: border-color 0.2s, box-shadow 0.2s; outline: none;"><option value="">All Types</option></select>');
    
    // Blue accent matching Materials hero
    filterSelect.on('focus', function() {
        $(this).css({ 'border-color': '#1565c0', 'box-shadow': '0 0 0 3px rgba(21,101,192,0.12)', 'background': '#fff' });
    }).on('blur', function() {
        $(this).css({ 'border-color': '#e8edf5', 'box-shadow': 'none', 'background': '#f8faff' });
    });

    const $wrapper = $(`#${tableId}_wrapper`);
    $wrapper.find('.dataTables_filter').prepend(filterSelect);

    const uniqueTypes = [];
    tableDT.column(colIndex).data().each(function(val) {
        const cleanText = $('<div>').html(val).text().trim();
        if (cleanText && !uniqueTypes.includes(cleanText)) {
            uniqueTypes.push(cleanText);
        }
    });

    uniqueTypes.sort().forEach(type => {
        filterSelect.append(`<option value="${type}">${type}</option>`);
    });

    filterSelect.on('change', function() {
        const val = $(this).val();
        tableDT.column(colIndex).search(val ? '^' + $.fn.dataTable.util.escapeRegex(val) + '$' : '', true, false).draw();
    });
}

$(document).ready(function() {
    instokDT = $('#instokTable').DataTable({ ...dtConfig,
        buttons: [{ extend:'csv', text:'<i class="bi bi-download me-1"></i> Export CSV', className:'dt-button', filename:'materials_instok' }]
    });
    setupMaterialTypeFilter('instokTable', instokDT, 5);

    if ($('#scrapTable').length) {
        scrapDT = $('#scrapTable').DataTable({ ...dtConfig,
            buttons: [{ extend:'csv', text:'<i class="bi bi-download me-1"></i> Export CSV', className:'dt-button', filename:'materials_scrap' }]
        });
        setupMaterialTypeFilter('scrapTable', scrapDT, 5);
    }

    if ($('#otherStockTable').length) {
        otherStockDT = $('#otherStockTable').DataTable({ ...dtConfig,
            columnDefs: [{ orderable: false, targets: [3, 10] }],
            buttons: [{ extend:'csv', text:'<i class="bi bi-download me-1"></i> Export CSV', className:'dt-button', filename:'materials_gudang_lain' }]
        });
        setupMaterialTypeFilter('otherStockTable', otherStockDT, 5);
    }

    if ($('#incomingReqTable').length) {
        incomingReqDT = $('#incomingReqTable').DataTable({ ...dtConfig,
            columnDefs: [{ orderable: false, targets: [3, 7] }],
            buttons: [{ extend:'csv', text:'<i class="bi bi-download me-1"></i> Export CSV', className:'dt-button', filename:'permintaan_masuk' }]
        });
    }

    if ($('#sentReqTable').length) {
        sentReqDT = $('#sentReqTable').DataTable({ ...dtConfig,
            columnDefs: [{ orderable: false, targets: [3] }],
            buttons: [{ extend:'csv', text:'<i class="bi bi-download me-1"></i> Export CSV', className:'dt-button', filename:'permintaan_terkirim' }]
        });
    }

    // Show export button in hero
    function updateExportBtn(dt) {
        $('#exportBtns').empty();
        if (dt) {
            dt.buttons().container().appendTo('#exportBtns');
        }
    }
    updateExportBtn(instokDT);

    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
        const target = $(e.target).data('bs-target');
        if (target === '#instok' && instokDT) { instokDT.columns.adjust(); updateExportBtn(instokDT); }
        if (target === '#scrap' && scrapDT)  { scrapDT.columns.adjust();  updateExportBtn(scrapDT); }
        if (target === '#otherStockTab' && otherStockDT) { otherStockDT.columns.adjust(); updateExportBtn(otherStockDT); }
        if (target === '#requestsTab' && incomingReqDT) { 
            incomingReqDT.columns.adjust(); 
            if (sentReqDT) sentReqDT.columns.adjust(); 
            updateExportBtn(incomingReqDT); 
        }
    });

    // Request Material modal handler with event delegation for DataTables search/filter compatibility
    $(document).on('click', '.btn-request-trigger', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const branch = $(this).data('branch');
        
        $('#requestForm').attr('action', `/materials/request/${id}`);
        $('#requestMaterialName').text(name);
        $('#requestBranchName').text(branch);
        
        const myModal = new bootstrap.Modal(document.getElementById('requestItemModal'));
        myModal.show();
    });

    // Handle detail trigger click
    $(document).on('click', '.btn-detail-trigger', function(e) {
        e.preventDefault();
        const btn = $(this);
        
        // Load fields
        $('#materialsDetailModal #detailQR').text(btn.data('qr'));
        $('#materialsDetailModal #detailTime').text(btn.data('time'));
        $('#materialsDetailModal #detailBranch').text(btn.data('branch'));
        $('#materialsDetailModal #detailMaterial').text(btn.data('name'));
        $('#materialsDetailModal #detailType').text(btn.data('type'));
        $('#materialsDetailModal #detailLength').text(btn.data('length'));
        $('#materialsDetailModal #detailCore').text(btn.data('core'));
        $('#materialsDetailModal #detailYear').text(btn.data('year'));
        
        // Category Badge
        const cat = btn.data('category');
        $('#materialsDetailModal #detailCategory').text(cat).removeClass().addClass('badge me-1');
        if (cat === 'INSTOK') {
            $('#materialsDetailModal #detailCategory').addClass('bg-primary text-white');
        } else {
            $('#materialsDetailModal #detailCategory').addClass('bg-warning text-dark');
        }
        
        // Status Badge
        const status = btn.data('status');
        $('#materialsDetailModal #detailStatus').text(status).removeClass().addClass('badge rounded-pill');
        if (status === 'AVAILABLE' || status === 'Available') {
            $('#materialsDetailModal #detailStatus').addClass('bg-success text-white');
        } else if (status === 'USED' || status === 'Used') {
            $('#materialsDetailModal #detailStatus').addClass('bg-danger text-white');
        } else if (status === 'OBSOLETE' || status === 'Obsolete') {
            $('#materialsDetailModal #detailStatus').addClass('bg-secondary text-white');
        } else {
            $('#materialsDetailModal #detailStatus').addClass('bg-warning text-dark');
        }
        
        // Load Photo
        const photo = btn.data('photo');
        if (photo && photo !== 'null' && photo !== 'undefined' && photo.trim() !== '') {
            $('#materialsDetailModal #detailMaterialPhoto').attr('src', '/uploads/' + photo).show();
            $('#materialsDetailModal #detailMaterialNoPhoto').hide();
        } else {
            $('#materialsDetailModal #detailMaterialPhoto').hide().attr('src', '');
            $('#materialsDetailModal #detailMaterialNoPhoto').show();
        }
        
        // Open Modal
        const myModal = new bootstrap.Modal(document.getElementById('materialsDetailModal'));
        myModal.show();
    });
});
</script>

<!-- Modal Request Material -->
<div class="modal fade" id="requestItemModal" tabindex="-1" aria-labelledby="requestItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-bottom-0 pb-0" style="padding: 24px 28px;">
                <h5 class="modal-title fw-bold text-dark" id="requestItemModalLabel"><i class="bi bi-send-fill text-primary me-2"></i>Request Material</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="requestForm" method="post" action="">
                <?= csrf_field() ?>
                <div class="modal-body" style="padding: 20px 28px 28px;">
                    <p class="text-muted mb-4" style="font-size: 0.88rem;">
                        Anda sedang meminta barang <strong class="text-dark" id="requestMaterialName">-</strong> dari gudang <span class="badge bg-secondary text-white" id="requestBranchName">-</span>.
                    </p>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark mb-2" style="font-size: 0.88rem;">Skala Prioritas</label>
                        <select name="priority" class="form-select" style="border-radius: 12px; border: 2px solid #e8edf5; padding: 10px 14px; font-size: 0.88rem; font-weight: 600;" required>
                            <option value="Low">Low (Rendah)</option>
                            <option value="Medium" selected>Medium (Sedang)</option>
                            <option value="High">High (Tinggi)</option>
                        </select>
                    </div>
                    
                    <div class="mb-0">
                        <label class="form-label fw-bold text-dark mb-2" style="font-size: 0.88rem;">Keterangan / Catatan Tambahan</label>
                        <textarea name="note" class="form-control" rows="4" placeholder="Tulis alasan atau detail keperluan permintaan barang di sini..." style="border-radius: 12px; border: 2px solid #e8edf5; padding: 12px; font-size: 0.88rem; resize: none;" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0" style="padding: 0 28px 28px;">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal" style="font-weight: 600; padding: 10px 20px; font-size: 0.88rem;">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4" style="font-weight: 600; padding: 10px 20px; font-size: 0.88rem; background: linear-gradient(135deg, #1565c0 0%, #0288d1 100%); border: none;">Kirim Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="materialsDetailModal" tabindex="-1" aria-labelledby="materialsDetailModalLabel" aria-hidden="true">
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
            <div class="modal-footer border-0 p-3 bg-light d-flex justify-content-end">
                <button type="button" class="btn btn-secondary px-4 py-2 fw-bold" data-bs-dismiss="modal" style="border-radius: 10px; font-size: 0.85rem;">Close</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
