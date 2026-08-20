<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$db = \Config\Database::connect();
$wh = session()->get('warehouse');
if ($wh === 'AREA') $wh = 'RC';
$branchObj = $db->table('warehouses')->where('warehouse_name', $wh)->get()->getRowArray();
$userBranchId = $branchObj ? (int)$branchObj['id_warehouse'] : null;
?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<style>
.page-header { 
    background: linear-gradient(135deg, #1565c0 0%, #0d47a1 100%); 
    border-radius: 16px; 
    padding: 28px 30px; 
    margin-bottom: 24px; 
    color: #fff; 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    box-shadow: 0 8px 20px rgba(13, 71, 161, 0.15); 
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
.page-header h1 { font-size: 1.6rem; font-weight: 800; margin: 0; }
.page-header p { color: rgba(255, 255, 255, 0.8); margin: 4px 0 0; font-size: 0.9rem; }
.btn-light-action { 
    background: #fff !important; 
    color: #0d47a1 !important; 
    font-weight: 700 !important; 
    border: none !important; 
    border-radius: 10px !important; 
    padding: 10px 20px !important; 
    transition: all 0.2s !important; 
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
}
.btn-light-action:hover { background: #e3f2fd !important; transform: translateY(-1px) !important; }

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
.table-card { 
    background: #fff; 
    border-radius: 16px; 
    padding: 20px; 
    box-shadow: 0 4px 12px rgba(0,0,0,0.03); 
    border: 1px solid #f0f0f0; 
}
.custom-table { width: 100%; border-collapse: separate; border-spacing: 0; }
.custom-table th { 
    background: #f4f6fb; 
    font-weight: 700; 
    font-size: 0.78rem; 
    text-transform: uppercase; 
    letter-spacing: 0.06em; 
    color: #555; 
    padding: 14px 16px; 
    border: none; 
}
.custom-table td { 
    padding: 14px 16px; 
    font-size: 0.9rem; 
    color: #444; 
    border-bottom: 1px solid #f0f3f8; 
    vertical-align: middle; 
}
.custom-table tr:hover td { background: #fafcff; }
.custom-table tr:last-child td { border-bottom: none; }

.badge-priority { font-weight: 700; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; display: inline-block; }
.priority-high { background: #ffebee; color: #c62828; }
.priority-medium { background: #fff3e0; color: #ef6c00; }
.priority-low { background: #e0f2f1; color: #00695c; }

.btn-approve-sm {
    border-radius: 8px;
    padding: 5px 12px;
    font-size: 0.82rem;
    font-weight: 600;
    background: #e8f5e9;
    color: #0f5132;
    border: 1.5px solid #a3cfbb;
    transition: background 0.15s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-approve-sm:hover {
    background: #d1e7dd;
    color: #0f5132;
}
.btn-reject-sm {
    border-radius: 8px;
    padding: 5px 12px;
    font-size: 0.82rem;
    font-weight: 600;
    background: #f8d7da;
    color: #842029;
    border: 1.5px solid #f5c2c7;
    transition: background 0.15s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-reject-sm:hover {
    background: #f1aeb5;
    color: #842029;
}
.btn-print-sm {
    border-radius: 8px;
    padding: 5px 12px;
    font-size: 0.82rem;
    font-weight: 600;
    background: #e3f2fd;
    color: #0d47a1;
    border: 1.5px solid #90caf9;
    transition: background 0.15s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-print-sm:hover {
    background: #bbdefb;
    color: #0d47a1;
}
.btn-view-sm {
    border-radius: 8px;
    padding: 5px 12px;
    font-size: 0.82rem;
    font-weight: 600;
    background: #f3e5f5;
    color: #7b1fa2;
    border: 1.5px solid #ce93d8;
    transition: background 0.15s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-view-sm:hover {
    background: #e1bee7;
    color: #4a148c;
}

.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input { 
    border-radius: 10px!important; 
    border: 2px solid #e8edf5!important; 
    padding: 7px 12px; 
    font-size: 0.9rem; 
    background: #f8faff; 
}
.dataTables_wrapper .dataTables_filter input:focus,
.dataTables_wrapper .dataTables_length select:focus { border-color: #0d47a1!important; outline: none; }
.dataTables_wrapper .dataTables_length label,
.dataTables_wrapper .dataTables_filter label { font-size: 0.88rem; color: #666; font-weight: 600; }
.dataTables_wrapper .dataTables_info { font-size: 0.83rem; color: #888; }
.dataTables_wrapper .dataTables_paginate .paginate_button { border-radius: 8px!important; padding: 5px 12px!important; font-size: 0.85rem!important; font-weight: 600; }
.dataTables_wrapper .dataTables_paginate .paginate_button.current { background: linear-gradient(135deg, #1565c0, #0d47a1)!important; border-color: #0d47a1!important; color: #fff!important; }
.dataTables_wrapper .dataTables_paginate .paginate_button:hover { background: #e3f2fd!important; color: #0d47a1!important; border-color: #bbdefb!important; }
</style>

<div class="container mt-4 mb-5">
    <!-- Session Messages -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="page-header flex-wrap gap-3">
        <div>
            <h1><i class="bi bi-chat-left-text me-2"></i>Material Requests</h1>
            <p>Technician material requests, approvals, and stock fulfillment</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div id="exportBtns" class="dt-buttons"></div>
            <?php if (session()->get('role') === 'teknisi' || session()->get('role') === 'admin' || session()->get('role') === 'staff'): ?>
                <a href="/request/create" class="btn btn-outline-action"><i class="bi bi-plus-lg me-2"></i>Add Request</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-card">
        <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2 pb-2 border-bottom">
            <div class="d-flex align-items-center gap-2">
                <label for="filterWorkType" class="fw-bold text-muted" style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; margin: 0;"><i class="bi bi-funnel-fill me-1"></i>Filter Job Type:</label>
                <select id="filterWorkType" class="form-select form-select-sm border-2 rounded-3" style="width: 190px; font-size: 0.85rem; font-weight: 600; background: #f8faff; border-color: #e8edf5;">
                    <option value="">All Job Types</option>
                    <option value="Rutin">Rutin (Routine)</option>
                    <option value="Insidental">Insidental (Incidental)</option>
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table id="requestTable" class="custom-table table">
                <thead>
                    <tr>
                        <th width="10%">Ticket Number</th>
                        <th width="10%">Technician</th>
                        <th width="10%">Created At</th>
                        <th width="10%">Source WH</th>
                        <th width="10%">Destination WH</th>
                        <th width="10%">Job Type</th>
                        <th width="15%">Material Requested</th>
                        <th width="10%">Inet/Tel</th>
                        <th width="7%">Priority</th>
                        <th width="7%">Status</th>
                        <th width="7%" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($requests)): ?>
                        <?php foreach ($requests as $index => $req): ?>
                            <tr>
                                <td><code class="px-2 py-1 bg-light text-primary border rounded" style="font-size: 0.8rem;"><?= esc($req['ticket_number']) ?></code></td>
                                <td class="fw-semibold text-dark"><?= esc($req['technician_name'] ?: 'Unknown') ?></td>
                                <td class="text-muted" style="font-size:0.83rem; white-space: nowrap;"><?= date('d M Y', strtotime($req['created_at'])) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= esc($req['warehouse_name'] ?: 'None') ?></span></td>
                                <td><span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25"><?= esc($req['destination_warehouse_name'] ?: '-') ?></span></td>
                                <td>
                                    <?php 
                                    $wType = esc($req['work_type'] ?: 'Rutin');
                                    $wClass = ($wType === 'Insidental') ? 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25' : 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25';
                                    ?>
                                    <span class="badge <?= $wClass ?> fw-bold px-3 py-1" style="font-size: 0.76rem;">
                                        <?= $wType ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= esc($req['material_name'] ?: 'Unknown') ?></div>
                                    <small class="text-muted" style="font-size: 0.75rem;">Type: <?= esc($req['material_type']) ?> | QR: <?= esc($req['qr_code']) ?></small>
                                </td>
                                <td><span class="fw-bold text-primary" style="font-family: monospace; font-size:0.88rem;"><?= esc($req['inet_tel'] ?: '-') ?></span></td>
                                <td>
                                    <?php 
                                    $prio = esc($req['priority']); 
                                    $prioClass = 'priority-low';
                                    if ($prio === 'High') $prioClass = 'priority-high';
                                    if ($prio === 'Medium') $prioClass = 'priority-medium';
                                    ?>
                                    <span class="badge-priority <?= $prioClass ?>"><?= $prio ?></span>
                                </td>
                                <td>
                                    <?php 
                                    $status = esc($req['status']);
                                    $badge = 'bg-warning text-dark';
                                    if ($status === 'Approved') $badge = 'bg-success text-white';
                                    if ($status === 'Rejected') $badge = 'bg-danger text-white';
                                    ?>
                                    <span class="badge <?= $badge ?> rounded-pill px-3 py-1" style="font-size: 0.78rem;"><?= $status ?></span>
                                </td>
                                    <td class="text-end" style="white-space: nowrap;">
                                        <div class="d-inline-flex gap-1 align-items-center">
                                            <a href="#" class="btn btn-view-sm btn-detail-trigger m-0" 
                                               data-ticket="<?= esc($req['ticket_number']) ?>" 
                                               data-material="<?= esc($req['material_name']) ?>"
                                               data-type="<?= esc($req['material_type']) ?>"
                                               data-qr="<?= esc($req['qr_code']) ?>"
                                               data-unit="<?= esc($req['unit']) ?>"
                                               data-length="<?= (float)$req['length'] ?>"
                                               data-inet="<?= esc($req['inet_tel']) ?>"
                                               data-priority="<?= esc($req['priority']) ?>"
                                               data-status="<?= esc($req['status']) ?>"
                                               data-tech="<?= esc($req['technician_name'] ?: 'Unknown') ?>"
                                               data-branch="<?= esc($req['warehouse_name'] ?: 'None') ?>"
                                               data-destbranch="<?= esc($req['destination_warehouse_name'] ?: '-') ?>"
                                               data-worktype="<?= esc($req['work_type'] ?: 'Rutin') ?>"
                                               data-note="<?= esc($req['work_note'] ?: '-') ?>"
                                               data-photo="<?= esc($req['photo']) ?>"
                                               data-time="<?= date('d M Y H:i', strtotime($req['created_at'])) ?>"
                                               title="View Details">
                                                <i class="bi bi-eye me-1"></i>Detail
                                            </a>
                                            <a href="/request/print/<?= $req['id_technician_request'] ?>" target="_blank" class="btn btn-print-sm m-0" title="Print Document">
                                                <i class="bi bi-printer me-1"></i>Print
                                            </a>
                                            <?php if ((session()->get('role') === 'admin' || session()->get('role') === 'staff') && $status === 'Pending' && $req['id_warehouse'] == $userBranchId): ?>
                                                <a href="/request/approve/<?= $req['id_technician_request'] ?>" class="btn btn-approve-sm m-0" title="Approve Request" onclick="return confirm('Approve this request? A distribution record will be created.');">
                                                     <i class="bi bi-check-lg me-1"></i>Approve
                                                </a>
                                                <a href="/request/reject/<?= $req['id_technician_request'] ?>" class="btn btn-reject-sm m-0" title="Reject Request" onclick="return confirm('Reject this request?');">
                                                     <i class="bi bi-x-lg me-1"></i>Reject
                                                </a>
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

<!-- Detail Modal -->
<div class="modal fade" id="requestDetailModal" tabindex="-1" aria-labelledby="requestDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 px-4 pt-4 pb-0" style="background: #fff;">
                <h5 class="modal-title fw-bold" id="requestDetailModalLabel" style="font-size: 1.25rem; color: #1e293b;"><i class="bi bi-info-circle me-2 text-primary"></i>Detail Material Request</h5>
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
                        <div class="text-muted fw-bold mb-3" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Request Information</div>
                        <div class="row g-3" style="font-size: 0.88rem;">
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Ticket Number</div>
                                <div id="detailTicket" class="fw-bold text-dark" style="font-family: monospace;">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Request Date</div>
                                <div id="detailTime" class="fw-semibold text-dark">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Technician</div>
                                <div id="detailTech" class="fw-semibold text-dark">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Source Warehouse</div>
                                <div id="detailBranch" class="fw-semibold text-dark">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Destination Warehouse</div>
                                <div id="detailDestBranch" class="fw-semibold text-info">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Jenis Pekerjaan / Job Type</div>
                                <div id="detailWorkType" class="fw-semibold text-dark">-</div>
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
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">QR Code</div>
                                <div id="detailQR" class="fw-semibold text-dark" style="font-family: monospace;">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Measure (Length)</div>
                                <div id="detailLength" class="fw-bold text-dark">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Connection No. (Inet/Tel)</div>
                                <div id="detailInet" class="fw-bold text-dark" style="font-family: monospace;">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Priority / Status</div>
                                <div>
                                    <span id="detailPriority" class="badge bg-light text-dark border me-1">-</span>
                                    <span id="detailStatus" class="badge rounded-pill px-2 py-0.5">-</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Work Notes</div>
                                <div id="detailNote" class="p-2 bg-light rounded text-muted fw-semibold" style="font-size: 0.8rem; min-height: 50px; max-height: 100px; overflow-y: auto; white-space: pre-wrap;">-</div>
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

<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script>
$(document).ready(function() {
    const dt = $('#requestTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        dom: '<"d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"lf>rt<"d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3"ip>',
        buttons: [{ extend:'csv', text:'<i class="bi bi-download me-1"></i> Export CSV', className:'btn-outline-action', filename:'material_requests_list' }],
        language: { 
            search: '', 
            searchPlaceholder: 'Search...', 
            lengthMenu: 'Show _MENU_ entries', 
            info: 'Showing _START_–_END_ of _TOTAL_', 
            paginate: { previous: '‹', next: '›' } 
        },
        columnDefs: [{ 
            orderable: false, 
            targets: [10] 
        }]
    });
    dt.buttons().container().appendTo('#exportBtns');

    // Job Type dynamic column filtering
    $('#filterWorkType').on('change', function() {
        const val = $(this).val();
        dt.column(5).search(val).draw();
    });

    // Handle detail trigger click
    $(document).on('click', '.btn-detail-trigger', function(e) {
        e.preventDefault();
        const btn = $(this);
        
        // Load fields
        $('#detailTicket').text(btn.data('ticket'));
        $('#detailTime').text(btn.data('time'));
        $('#detailTech').text(btn.data('tech'));
        $('#detailBranch').text(btn.data('branch'));
        $('#detailDestBranch').text(btn.data('destbranch') || '-');
        $('#detailWorkType').text(btn.data('worktype') || 'Rutin');
        $('#detailMaterial').text(btn.data('material'));
        $('#detailType').text(btn.data('type'));
        $('#detailQR').text(btn.data('qr'));
        $('#detailLength').text(btn.data('length') + ' ' + btn.data('unit'));
        $('#detailInet').text(btn.data('inet'));
        $('#detailNote').text(btn.data('note'));
        
        // Priority Badge
        const priority = btn.data('priority');
        $('#detailPriority').text(priority).removeClass().addClass('badge me-1');
        if (priority === 'High') $('#detailPriority').addClass('bg-danger text-white');
        else if (priority === 'Medium') $('#detailPriority').addClass('bg-warning text-dark');
        else $('#detailPriority').addClass('bg-success text-white');
        
        // Status Badge
        const status = btn.data('status');
        $('#detailStatus').text(status).removeClass().addClass('badge rounded-pill');
        if (status === 'Approved') $('#detailStatus').addClass('bg-success text-white');
        else if (status === 'Rejected') $('#detailStatus').addClass('bg-danger text-white');
        else $('#detailStatus').addClass('bg-warning text-dark');
        
        // Load Photo
        const photo = btn.data('photo');
        if (photo && photo !== 'null' && photo !== 'undefined' && photo.trim() !== '') {
            $('#detailMaterialPhoto').attr('src', '/uploads/' + photo).show();
            $('#detailMaterialNoPhoto').hide();
        } else {
            $('#detailMaterialPhoto').hide().attr('src', '');
            $('#detailMaterialNoPhoto').show();
        }
        
        // Open Modal
        const myModal = new bootstrap.Modal(document.getElementById('requestDetailModal'));
        myModal.show();
    });
});
</script>

<?= $this->endSection() ?>
