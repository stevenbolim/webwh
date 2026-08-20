<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$db = \Config\Database::connect();
$wh = session()->get('warehouse');
if ($wh === 'AREA') $wh = 'RC';
$branchObj = $db->table('warehouses')->where('warehouse_name', $wh)->get()->getRowArray();
$userBranchId = $branchObj ? (int)$branchObj['id_warehouse'] : null;
$userRole = session()->get('role');
?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<style>
.page-hero { background:linear-gradient(135deg,#4a148c 0%,#7b1fa2 55%,#9c27b0 100%); border-radius:16px; padding:28px 30px; margin-bottom:24px; position:relative; overflow:hidden; color:#fff; }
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
.dataTables_wrapper .dataTables_length select:focus { border-color:#7b1fa2!important; outline:none; background:#fff; }
.dataTables_wrapper .dataTables_length label,
.dataTables_wrapper .dataTables_filter label { font-size:.88rem; color:#666; font-weight:600; }
.dataTables_wrapper .dataTables_info { font-size:.83rem; color:#888; }
.dataTables_wrapper .dataTables_paginate .paginate_button { border-radius:8px!important; padding:5px 12px!important; font-size:.85rem!important; font-weight:600; }
.dataTables_wrapper .dataTables_paginate .paginate_button.current { background:linear-gradient(135deg,#7b1fa2,#9c27b0)!important; border-color:#7b1fa2!important; color:#fff!important; }
.dataTables_wrapper .dataTables_paginate .paginate_button:hover { background:#f3e5f5!important; color:#4a148c!important; border-color:#e1bee7!important; }
.table-card { background:#fff; border-radius:16px; box-shadow:0 4px 24px rgba(0,0,0,.08); overflow:hidden; }
.table-card table thead th { background:#f4f6fb; color:#555; font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; border:none; padding:14px; white-space:nowrap; }
.table-card table tbody td { padding:11px 14px; vertical-align:middle; border-color:#f0f3f8; font-size:.9rem; }
.table-card table tbody tr:hover { background:#faf5ff; }
.status-badge { display:inline-block; padding:4px 12px; border-radius:20px; font-size:.76rem; font-weight:700; }
.status-approved { background:#e8f5e9; color:#2e7d32; }
.status-received { background:#e0f2f1; color:#00796b; }
.status-pending  { background:#fff8e1; color:#f57f17; }
.status-rejected { background:#fce4e4; color:#c62828; }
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
.btn-view-sm { background:#f3e5f5; color:#7b1fa2; border:1.5px solid #ce93d8; }
.btn-view-sm:hover { background:#e1bee7; }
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

/* Shipping Stepper Timeline Styles */
.timeline-step { position: relative; margin-bottom: 24px; }
.timeline-step::before {
    content: '';
    position: absolute;
    left: -33px;
    top: 3px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #7b1fa2;
    border: 3px solid #fff;
    box-shadow: 0 0 0 3px #e0e7ff;
}
.timeline-step:last-child { margin-bottom: 0; }
.timeline-time { font-size: 0.78rem; font-weight: 700; color: #7b1fa2; }
.timeline-desc { font-size: 0.88rem; color: #444; font-weight: 500; margin-top: 2px; }
</style>

<div class="container-fluid">

    <div class="page-hero d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2><i class="bi bi-truck me-2"></i>Distribution</h2>
            <p>Material distribution and approval workflow</p>
        </div>
        <div class="hero-actions d-flex align-items-center gap-2">
            <div id="exportBtns" class="dt-buttons"></div>
            <?php if (session()->get('role') !== 'manager'): ?>
                <a href="/distribution/create" class="btn btn-hero">
                    <i class="bi bi-plus-lg me-1"></i> Add Distribution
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

    <!-- Summary Stats -->
    <div class="row g-3 mb-4">
        <?php
        $total    = count($distribution ?? []);
        $pending  = count(array_filter($distribution ?? [], fn($e) => strtolower($e['status']) === 'pending'));
        $approved = count(array_filter($distribution ?? [], fn($e) => in_array(strtolower($e['status']), ['approved','disetujui'])));
        $rejected = count(array_filter($distribution ?? [], fn($e) => in_array(strtolower($e['status']), ['rejected','ditolak'])));
        ?>
        <?php foreach ([
            ['Total',    $total,    'bi-list-task',       '#f4f6fb', '#555',    '#e8edf5'],
            ['Pending',  $pending,  'bi-hourglass-split', '#fff8e1', '#f57f17', '#ffe082'],
            ['Approved', $approved, 'bi-check-circle',    '#e8f5e9', '#2e7d32', '#c8e6c9'],
            ['Rejected', $rejected, 'bi-x-circle',        '#fce4e4', '#c62828', '#ef9a9a'],
        ] as [$label, $count, $icon, $bg, $color, $border]): ?>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 d-flex align-items-center gap-3" style="background:<?= $bg ?>;border:1.5px solid <?= $border ?>;">
                <div style="width:42px;height:42px;border-radius:10px;background:<?= $border ?>;display:flex;align-items:center;justify-content:center;">
                    <i class="bi <?= $icon ?>" style="font-size:1.2rem;color:<?= $color ?>;"></i>
                </div>
                <div>
                    <div style="font-size:1.4rem;font-weight:800;color:<?= $color ?>;"><?= $count ?></div>
                    <div style="font-size:.78rem;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:.04em;"><?= $label ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="table-card p-3">
        <div class="table-responsive">
        <table id="distributionTable" class="table" style="width:100%">
            <thead>
                <tr>
                    <th>Ticket No.</th>
                    <th>QR Code</th>
                    <th>Created At</th>
                    <th>Branch</th>
                    <th>Material Name</th>
                    <th>Status</th>
                    <th>Biteship AWB</th>
                    <th>Courier Status</th>
                    <th>Kendala / Catatan Maintenance</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($distribution) && is_array($distribution)): ?>
                    <?php foreach ($distribution as $entry): ?>
                        <?php
                        $displayStatus = ucfirst(strtolower($entry['status']));
                        if ($displayStatus === 'Disetujui') $displayStatus = 'Approved';
                        if ($displayStatus === 'Ditolak')   $displayStatus = 'Rejected';
                        $sCls = $displayStatus === 'Approved' ? 'status-approved' : ($displayStatus === 'Rejected' ? 'status-rejected' : ($displayStatus === 'Received' ? 'status-received' : 'status-pending'));
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($entry['ticket_number']) ?></td>
                            <td><code style="font-size:.77rem;background:#f4f6fb;padding:2px 7px;border-radius:6px;"><?= esc($entry['qr_code']) ?></code></td>
                            <td class="text-muted" style="font-size:.83rem;"><?= date('d M Y', strtotime($entry['created_at'])) ?></td>
                            <td><?= esc($entry['warehouse_name'] ?? 'Unknown') ?></td>
                            <td><span class="fw-semibold text-dark"><?= esc($entry['material_name'] ?: 'Unknown') ?></span></td>
                            <td><span class="status-badge <?= $sCls ?>"><?= esc($displayStatus) ?></span></td>
                            <td>
                                <?php if (!empty($entry['biteship_awb'])): ?>
                                    <code style="font-size:.77rem;background:#e3f2fd;color:#0d47a1;padding:2px 7px;border-radius:6px;"><?= esc($entry['biteship_awb']) ?></code>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($entry['biteship_status'])): ?>
                                    <span class="badge bg-light text-dark border" style="font-size: 0.74rem; font-weight: 700; text-transform: uppercase;">
                                        <?= esc($entry['biteship_status']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= !empty($entry['kendala_text']) ? esc($entry['kendala_text']) : '-' ?></td>
                            <td>
                                <div class="d-flex gap-1 flex-nowrap align-items-center">
                                    <a href="/distribution/print/<?= $entry['id_distribution'] ?>" target="_blank" class="btn btn-print-sm" title="Print Document">
                                        <i class="bi bi-printer me-1"></i>Print
                                    </a>
                                    
                                    <?php if (!empty($entry['biteship_order_id']) && $displayStatus === 'Approved'): ?>
                                        <button class="btn btn-view-sm btn-track-shipment" data-id="<?= $entry['id_distribution'] ?>" title="Track Shipment">
                                            <i class="bi bi-geo-alt me-1"></i>Track
                                        </button>
                                    <?php endif; ?>
                                    
                                    <?php if (session()->get('role') === 'admin' && $displayStatus === 'Pending'): ?>
                                        <form action="/distribution/approve/<?= $entry['id_distribution'] ?>" method="post" class="d-inline m-0"
                                            onsubmit="return confirm('Approve this distribution?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-approve-sm" title="Approve">
                                                <i class="bi bi-check-lg"></i> Approve
                                            </button>
                                        </form>
                                        <form action="/distribution/reject/<?= $entry['id_distribution'] ?>" method="post" class="d-inline m-0"
                                            onsubmit="return confirm('Reject this distribution?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-reject-sm" title="Reject">
                                                <i class="bi bi-x-lg"></i> Reject
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <?php if ($displayStatus === 'Approved' && $entry['id_warehouse'] == $userBranchId): ?>
                                        <form action="/distribution/receive/<?= $entry['id_distribution'] ?>" method="post" class="d-inline m-0"
                                             onsubmit="return confirm('Are you sure this material has been physically received at your branch?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-warning btn-sm rounded-3 px-2 py-1 text-white" style="font-size: 0.78rem; font-weight: 700; background: #f59e0b; border-color: #f59e0b;" title="Receive Shipment">
                                                <i class="bi bi-download me-1"></i>Receive
                                            </button>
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

<!-- Biteship Tracking Modal -->
<div class="modal fade" id="trackingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header text-white border-0" style="background: linear-gradient(135deg,#4a148c 0%,#7b1fa2 100%);">
                <h5 class="modal-title fw-bold"><i class="bi bi-truck me-2"></i>Shipment Tracking</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="background: #f8f9fc;">
                <div class="text-center py-2 mb-4 bg-white rounded-3 border">
                    <span class="text-muted d-block" style="font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Courier Receipt (AWB)</span>
                    <code id="trackAwb" class="fs-5 fw-bold text-primary">TEST-AWB-998811</code>
                    
                    <div class="mt-2 pt-2 border-top">
                        <span class="text-muted d-block" style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Shipping Cost</span>
                        <span id="trackPrice" class="fw-bold text-success" style="font-size: 1.05rem;">Rp 0</span>
                    </div>

                    <div class="mt-2 pt-2 border-top text-center">
                        <a id="btnExternalTrack" href="#" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1 d-none" style="font-size: 0.78rem; font-weight: 600;">
                            <i class="bi bi-map-fill me-1"></i>Buka Peta Pelacakan Biteship
                        </a>
                    </div>
                </div>
                
                <div id="trackingTimeline" class="position-relative ps-4" style="border-left: 2px solid #e0e7ff;">
                    <!-- Timelines will be populated dynamically -->
                </div>
                
                <div id="trackingLoader" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mt-2 mb-0">Retrieving courier updates...</p>
                </div>
                
                <div id="trackingError" class="alert alert-danger d-none rounded-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><span id="errorText"></span>
                </div>
            </div>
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
    const dt = $('#distributionTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10,25,50,100,-1],[10,25,50,100,'All']],
        dom: '<"d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"lf>rt<"d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3"ip>',
        buttons: [{ extend:'csv', text:'<i class="bi bi-download me-1"></i> Export CSV', className:'dt-button', filename:'distribution_list' }],
        language: { search:'', searchPlaceholder:'Search...', lengthMenu:'Show _MENU_ entries', info:'Showing _START_–_END_ of _TOTAL_', paginate:{previous:'‹',next:'›'} },
        columnDefs: [{ orderable:false, targets:[9] }],
        order: [[2,'desc']]
    });
    dt.buttons().container().appendTo('#exportBtns');

    // Biteship tracking AJAX Handler
    $('.btn-track-shipment').on('click', function() {
        const id = $(this).data('id');
        const modal = new bootstrap.Modal(document.getElementById('trackingModal'));
        
        // Reset modal UI
        $('#trackAwb').text('Retrieving...');
        $('#trackPrice').text('Rp 0');
        $('#btnExternalTrack').addClass('d-none').attr('href', '#');
        $('#trackingTimeline').empty().addClass('d-none');
        $('#trackingError').addClass('d-none');
        $('#trackingLoader').removeClass('d-none');
        
        modal.show();
        
        $.getJSON('/distribution/track/' + id, function(res) {
            $('#trackingLoader').addClass('d-none');
            
            if (res.success) {
                $('#trackAwb').text(res.awb);
                $('#trackPrice').text(res.price || 'Rp 0');
                if (res.tracking_url) {
                    $('#btnExternalTrack').attr('href', res.tracking_url).removeClass('d-none');
                }
                $('#trackingTimeline').removeClass('d-none');
                
                if (res.history && res.history.length > 0) {
                    res.history.forEach(function(step) {
                        const milestone = `
                            <div class="timeline-step">
                                <div class="timeline-time">${step.time}</div>
                                <div class="timeline-desc text-capitalize">${step.status.replace(/_/g, ' ')} - ${step.note}</div>
                            </div>
                        `;
                        $('#trackingTimeline').append(milestone);
                    });
                } else {
                    $('#trackingTimeline').append('<p class="text-muted">No shipping updates yet.</p>');
                }
            } else {
                $('#trackingError').removeClass('d-none');
                $('#errorText').text(res.error || 'Failed to retrieve tracking data');
            }
        }).fail(function() {
            $('#trackingLoader').addClass('d-none');
            $('#trackingError').removeClass('d-none');
            $('#errorText').text('Network error, please try again.');
        });
    });
});
</script>

<?= $this->endSection() ?>
