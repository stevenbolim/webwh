<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<style>
.page-hero { background:linear-gradient(135deg,#0d47a1 0%,#1565c0 55%,#1976d2 100%); border-radius:16px; padding:28px 30px; margin-bottom:24px; position:relative; overflow:hidden; color:#fff; }
.page-hero::before { content:''; position:absolute; top:-50px; right:-50px; width:180px; height:180px; border-radius:50%; background:rgba(255,255,255,.07); }
.page-hero::after  { content:''; position:absolute; bottom:-35px; left:-35px; width:130px; height:130px; border-radius:50%; background:rgba(255,255,255,.05); }
.page-hero h2 { font-weight:800; margin:0; font-size:1.55rem; position:relative; z-index:1; }
.page-hero p  { margin:4px 0 0; opacity:.8; font-size:.9rem; position:relative; z-index:1; }
.hero-actions { position:relative; z-index:1; }
.btn-hero { background:rgba(255,255,255,.18); border:2px solid rgba(255,255,255,.5); color:#fff; border-radius:10px; padding:9px 20px; font-weight:700; font-size:.88rem; backdrop-filter:blur(4px); transition:background .2s,transform .15s; }
.btn-hero:hover { background:rgba(255,255,255,.3); color:#fff; transform:translateY(-1px); }
.dt-button { background:rgba(255,255,255,.18)!important; border:2px solid rgba(255,255,255,.5)!important; color:#fff!important; border-radius:9px!important; padding:7px 16px!important; font-weight:700!important; font-size:.84rem!important; transition:background .2s!important; }
.dt-button:hover { background:rgba(255,255,255,.3)!important; }
.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input { border-radius:10px!important; border:2px solid #e8edf5!important; padding:7px 12px; font-size:.9rem; background:#f8faff; }
.dataTables_wrapper .dataTables_filter input:focus,
.dataTables_wrapper .dataTables_length select:focus { border-color:#1565c0!important; outline:none; background:#fff; }
.dataTables_wrapper .dataTables_length label,
.dataTables_wrapper .dataTables_filter label { font-size:.88rem; color:#666; font-weight:600; }
.dataTables_wrapper .dataTables_info { font-size:.83rem; color:#888; }
.dataTables_wrapper .dataTables_paginate .paginate_button { border-radius:8px!important; padding:5px 12px!important; font-size:.85rem!important; font-weight:600; }
.dataTables_wrapper .dataTables_paginate .paginate_button.current { background:linear-gradient(135deg,#1565c0,#1976d2)!important; border-color:#1565c0!important; color:#fff!important; }
.dataTables_wrapper .dataTables_paginate .paginate_button:hover { background:#e8f0fe!important; color:#0d47a1!important; border-color:#c8dbf9!important; }
.table-card { background:#fff; border-radius:16px; box-shadow:0 4px 24px rgba(0,0,0,.08); overflow:hidden; }
.table-card table thead th { background:#f4f6fb; color:#555; font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; border:none; padding:14px; white-space:nowrap; }
.table-card table tbody td { padding:11px 14px; vertical-align:middle; border-color:#f0f3f8; font-size:.9rem; }
.table-card table tbody tr:hover { background:#f8faff; }
.mat-photo { width:54px; height:54px; border-radius:10px; object-fit:cover; border:2px solid #d0d7de; transition:transform 0.2s, box-shadow 0.2s; cursor:pointer; }
.mat-photo:hover { transform:scale(1.15); box-shadow:0 4px 12px rgba(0,0,0,0.15); position:relative; z-index:10; }
.badge-cat { display:inline-block; padding:3px 10px; border-radius:20px; font-size:.73rem; font-weight:700; text-transform:uppercase; }
.badge-instok { background:#e3f0ff; color:#1565c0; }
.badge-scrap { background:#fff3e0; color:#e65100; }
.btn-print-sm {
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
    background:#f3f4f6;
    color:#374151;
    border:1.5px solid #d1d5db;
}
.btn-print-sm:hover {
    background:#e5e7eb;
    color:#111827;
}
</style>

<div class="container-fluid">

    <div class="page-hero d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2><i class="bi bi-clock-history me-2"></i>Inwarehouse Log</h2>
            <p>Permanent transaction history of all staging and shifted items</p>
        </div>
        <div class="hero-actions d-flex align-items-center gap-2">
            <div id="exportBtns" class="dt-buttons"></div>
        </div>
    </div>

    <div class="table-card p-3">
        <div class="table-responsive">
        <table id="logTable" class="table" style="width:100%">
            <thead>
                <tr>
                    <th>Ticket No.</th>
                    <th>QR Code</th>
                    <th>Logged At</th>
                    <th>From Wh</th>
                    <th>Warehouse</th>
                    <th>Photo</th>
                    <th>Material Name</th>
                    <th>Type</th>
                    <th>Unit</th>
                    <th>Year</th>
                    <th>Measure</th>
                    <th>Core Capacity</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($logs) && is_array($logs)): ?>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><span class="fw-semibold text-primary"><?= esc($log['ticket_number']) ?></span></td>
                            <td><code style="font-size:.77rem;background:#f4f6fb;padding:2px 7px;border-radius:6px;"><?= esc($log['qr_code']) ?></code></td>
                            <td class="text-muted" style="font-size:0.83rem; white-space: nowrap;"><?= !empty($log['created_at']) ? date('d M Y H:i', strtotime($log['created_at'])) : '-' ?></td>
                            <td><span class="badge bg-secondary"><?= esc($log['warehouse_asal_name'] ?? '-') ?></span></td>
                            <td><span class="badge bg-dark"><?= esc($log['warehouse_name'] ?? 'RC/AREA') ?></span></td>
                            <td>
                                <?php if (!empty($log['photo'])): ?>
                                    <a href="/uploads/<?= esc($log['photo']) ?>" target="_blank">
                                        <img src="/uploads/<?= esc($log['photo']) ?>" class="mat-photo" alt="">
                                    </a>
                                <?php else: ?>
                                    <div style="width:40px;height:40px;border-radius:10px;background:#f0f3f8;display:flex;align-items:center;justify-content:center;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold"><?= esc($log['material_name']) ?></td>
                            <td><?= esc($log['material_type']) ?></td>
                            <td><?= esc($log['unit']) ?></td>
                            <td><?= (empty($log['year_of_manufacture']) || $log['year_of_manufacture'] == '0' || $log['year_of_manufacture'] == '0000') ? '-' : esc($log['year_of_manufacture']) ?></td>
                            <td><?= (float)$log['length'] ?></td>
                            <td><?= esc($log['core_capacity']) ?: '-' ?></td>
                            <td>
                                <span class="badge badge-cat <?= $log['category'] === 'INSTOK' ? 'badge-instok' : 'badge-scrap' ?>">
                                    <?= esc($log['category']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($log['status'] === 'STAGING'): ?>
                                    <span class="badge bg-warning text-dark px-3 py-1.5 rounded-pill" style="font-size:.75rem;font-weight:700;"><i class="bi bi-clock-history me-1"></i> STAGING</span>
                                <?php else: ?>
                                    <span class="badge bg-success px-3 py-1.5 rounded-pill" style="font-size:.75rem;font-weight:700;"><i class="bi bi-check-circle-fill me-1"></i> MOVED</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="/inwh/print-log/<?= $log['id_inwh_log'] ?>" target="_blank" class="btn btn-print-sm" title="Print Document">
                                    <i class="bi bi-printer me-1"></i>Print
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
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
$(document).ready(function() {
    const table = $('#logTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        dom: '<"dt-top d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"lf>rt<"dt-bot d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3"ip>',
        buttons: [
            {
                extend: 'csv',
                text: '<i class="bi bi-download me-1"></i> Export Log CSV',
                className: 'dt-button',
                filename: 'inwarehouse_transactions_log'
            }
        ],
        language: {
            search: '',
            searchPlaceholder: 'Search...',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_–_END_ of _TOTAL_ entries',
            paginate: {
                previous: '‹',
                next: '›'
            }
        },
        columnDefs: [
            { orderable: false, targets: [5, 14] }
        ],
        order: [[2, 'desc']] // Sort by Logged At (date) descending by default
    });

    table.buttons().container().appendTo('#exportBtns');

    // Create dynamic select filter exactly to the left of the search bar
    const filterSelect = $('<select id="typeFilter" class="form-select d-inline-block me-2" style="width: 170px; border-radius: 10px; border: 2px solid #e8edf5; padding: 6px 12px; font-size: 0.88rem; font-weight: 600; color: #444; background: #f8faff; transition: border-color 0.2s, box-shadow 0.2s; outline: none;"><option value="">All Types</option></select>');
    
    // Blue focus state
    filterSelect.on('focus', function() {
        $(this).css({ 'border-color': '#1565c0', 'box-shadow': '0 0 0 3px rgba(21,101,192,0.12)', 'background': '#fff' });
    }).on('blur', function() {
        $(this).css({ 'border-color': '#e8edf5', 'box-shadow': 'none', 'background': '#f8faff' });
    });

    $('.dataTables_filter').prepend(filterSelect);

    // Extract unique material types dynamically (Column Index 7)
    const uniqueTypes = [];
    table.column(7).data().each(function(val) {
        const cleanText = $('<div>').html(val).text().trim();
        if (cleanText && !uniqueTypes.includes(cleanText)) {
            uniqueTypes.push(cleanText);
        }
    });
    
    uniqueTypes.sort().forEach(type => {
        filterSelect.append(`<option value="${type}">${type}</option>`);
    });

    // Exact match search trigger
    filterSelect.on('change', function() {
        const val = $(this).val();
        table.column(7).search(val ? '^' + $.fn.dataTable.util.escapeRegex(val) + '$' : '', true, false).draw();
    });
});
</script>

<?= $this->endSection() ?>
