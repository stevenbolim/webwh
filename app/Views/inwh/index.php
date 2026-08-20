<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<style>
.page-hero { background:linear-gradient(135deg,#1b5e20 0%,#2e7d32 55%,#388e3c 100%); border-radius:16px; padding:28px 30px; margin-bottom:24px; position:relative; overflow:hidden; color:#fff; }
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
/* Custom Bootstrap Pagination Overrides to match blue theme */
.pagination .page-item .page-link {
    color: #1565c0;
    border-color: #e8edf5;
    font-weight: 600;
    transition: background-color .15s, color .15s;
}
.pagination .page-item .page-link:hover {
    color: #0d47a1;
    background-color: #eaf1ff;
    border-color: #d0e0ff;
}
.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #1565c0, #0288d1) !important;
    border-color: #1565c0 !important;
    color: #fff !important;
}
.pagination .page-item.disabled .page-link {
    color: #aaa;
    border-color: #e8edf5;
    background-color: #f8f9fa;
    cursor: not-allowed;
    pointer-events: none;
}
.pagination .page-link:focus {
    box-shadow: 0 0 0 0.25rem rgba(21, 101, 192, 0.25);
    outline: none;
}
.table-card { background:#fff; border-radius:16px; box-shadow:0 4px 24px rgba(0,0,0,.08); overflow:hidden; }
.table-card table thead th { background:#f4f6fb; color:#555; font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; border:none; padding:14px; white-space:nowrap; }
.table-card table tbody td { padding:11px 14px; vertical-align:middle; border-color:#f0f3f8; font-size:.9rem; }
.table-card table tbody tr:hover { background:#f1f8e9; }
.mat-photo { width:70px; height:70px; border-radius:12px; object-fit:cover; border:2px solid #c8e6c9; transition:transform 0.2s, box-shadow 0.2s; cursor:pointer; }
.mat-photo:hover { transform:scale(1.15); box-shadow:0 4px 12px rgba(0,0,0,0.15); position:relative; z-index:10; }
.badge-cat { display:inline-block; padding:3px 10px; border-radius:20px; font-size:.73rem; font-weight:700; text-transform:uppercase; }
.badge-instok { background:#e3f0ff; color:#1565c0; }
.badge-scrap { background:#fff3e0; color:#e65100; }
.btn-view-sm, .btn-edit-sm, .btn-del-sm, .btn-print-sm, .btn-shift-sm {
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
.btn-shift-sm { background:#e8f5e9; color:#2e7d32; border:1.5px solid #a5d6a7; }
.btn-shift-all { background: linear-gradient(135deg, #2e7d32, #1b5e20); color:#fff; border:none; border-radius:10px; padding:9px 20px; font-weight:700; font-size:.88rem; transition:background .2s,transform .15s; box-shadow: 0 4px 12px rgba(27, 94, 32, 0.3); }
.btn-shift-all:hover { background: linear-gradient(135deg, #276a2b, #154c19); color:#fff; transform:translateY(-1px); }
</style>

<div class="container-fluid">

    <div class="page-hero d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2><i class="bi bi-inboxes me-2"></i>Inwarehouse</h2>
            <p>Incoming material records before classification</p>
        </div>
        <div class="hero-actions d-flex align-items-center gap-2">
            <?php if (session()->get('role') !== 'manager'): ?>
                <?php if (!empty($materials)): ?>
                    <form action="/inwh/shiftAll" method="post" class="d-inline"
                        onsubmit="return confirm('Are you sure you want to move ALL of this inwarehouse material to the main inventory?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-shift-all">
                            <i class="bi bi-arrow-right-circle me-1"></i> Shift All (<?= count($materials) ?>)
                        </button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>

            <div id="exportBtns" class="dt-buttons"></div>

            <?php if (session()->get('role') !== 'manager'): ?>
                <a href="/inwh/create" class="btn btn-hero">
                    <i class="bi bi-plus-lg me-1"></i> Add INWH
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

    <div class="table-card p-3">
        <div class="table-responsive">
        <table id="inwhTable" class="table" style="width:100%">
            <thead>
                <tr>
                    <th>Ticket No.</th>
                    <th>QR Code</th>
                    <th>Created At</th>
                    <th>Photo</th>
                    <th>Material Name</th>
                    <th>Type</th>
                    <th>Unit</th>
                    <th>Year</th>
                    <th>Measure</th>
                    <th>Core Capacity</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($materials) && is_array($materials)): ?>
                    <?php foreach ($materials as $material): ?>
                        <tr>
                            <td><span class="fw-semibold"><?= esc($material['ticket_number']) ?></span></td>
                            <td><code style="font-size:.77rem;background:#f4f6fb;padding:2px 7px;border-radius:6px;"><?= esc($material['qr_code']) ?></code></td>
                            <td class="text-muted" style="font-size:0.83rem; white-space: nowrap;"><?= !empty($material['created_at']) ? date('d M Y', strtotime($material['created_at'])) : '-' ?></td>
                            <td>
                                <?php if (!empty($material['photo'])): ?>
                                    <a href="/uploads/<?= esc($material['photo']) ?>" target="_blank" title="Click to view full size">
                                        <img src="/uploads/<?= esc($material['photo']) ?>" class="mat-photo" alt="">
                                    </a>
                                <?php else: ?>
                                    <div style="width:40px;height:40px;border-radius:8px;background:#f0f3f8;display:flex;align-items:center;justify-content:center;"><i class="bi bi-image text-muted"></i></div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold"><?= esc($material['material_name']) ?></td>
                            <td><?= esc($material['material_type']) ?></td>
                            <td><?= esc($material['unit']) ?></td>
                            <td><?= (empty($material['year_of_manufacture']) || $material['year_of_manufacture'] == '0' || $material['year_of_manufacture'] == '0000') ? '-' : esc($material['year_of_manufacture']) ?></td>
                            <td><?= (float)$material['length'] ?></td>
                            <td><?= $material['core_capacity'] === '0' ? '-' : esc($material['core_capacity']) ?></td>
                            <td>
                                <span class="badge-cat <?= strtolower($material['category']) === 'instok' ? 'badge-instok' : 'badge-scrap' ?>">
                                    <?= esc($material['category']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1 flex-nowrap">
                                    <a href="#" class="btn btn-view-sm btn-detail-trigger" title="Detail"
                                       data-ticket="<?= esc($material['ticket_number']) ?>"
                                       data-qr="<?= esc($material['qr_code']) ?>"
                                       data-time="<?= !empty($material['created_at']) ? date('d M Y', strtotime($material['created_at'])) : '-' ?>"
                                       data-photo="<?= esc($material['photo']) ?>"
                                       data-name="<?= esc($material['material_name']) ?>"
                                       data-type="<?= esc($material['material_type']) ?>"
                                       data-unit="<?= esc($material['unit']) ?>"
                                       data-year="<?= (empty($material['year_of_manufacture']) || $material['year_of_manufacture'] == '0' || $material['year_of_manufacture'] == '0000') ? '-' : esc($material['year_of_manufacture']) ?>"
                                       data-length="<?= (float)$material['length'] ?> <?= esc($material['unit']) ?>"
                                       data-core="<?= $material['core_capacity'] === '0' ? '-' : esc($material['core_capacity']) ?>"
                                       data-category="<?= esc($material['category']) ?>"
                                       data-asal="<?= esc($material['warehouse_asal_name'] ?? '-') ?>"
                                       data-klevel="<?= esc($material['kendala_level'] ?? '0') ?>"
                                       data-ktext="<?= esc($material['kendala_text'] ?? '') ?>">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </a>
                                    <?php if (session()->get('role') !== 'manager'): ?>
                                        <a href="/inwh/edit/<?= $material['id_inwh'] ?>" class="btn btn-edit-sm" title="Edit"><i class="bi bi-pencil me-1"></i>Edit</a>
                                    <?php endif; ?>
                                    <?php if (session()->get('role') !== 'manager'): ?>
                                        <form action="/inwh/shift/<?= $material['id_inwh'] ?>" method="post" class="d-inline"
                                            onsubmit="return confirm('Shift this material to Materials inventory (stock will be accumulated)?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-shift-sm" title="Shift to Materials"><i class="bi bi-arrow-right-circle me-1"></i>Shift</button>
                                        </form>
                                    <?php endif; ?>
                                    <a href="/inwh/print/<?= $material['id_inwh'] ?>" target="_blank" class="btn btn-print-sm" title="Print Document"><i class="bi bi-printer me-1"></i>Print</a>
                                    <?php if (session()->get('role') !== 'manager'): ?>
                                        <form action="/inwh/delete/<?= $material['id_inwh'] ?>" method="post" class="d-inline"
                                            onsubmit="return confirm('Delete this entry?');">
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

<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script>
$(document).ready(function() {
    const dt = $('#inwhTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10,25,50,100,-1],[10,25,50,100,'All']],
        dom: '<"d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"lf>rt<"d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3"ip>',
        buttons: [{ extend:'csv', text:'<i class="bi bi-download me-1"></i> Export CSV', className:'dt-button', filename:'inwh_list' }],
        language: { search:'', searchPlaceholder:'Search...', lengthMenu:'Show _MENU_ entries', info:'Showing _START_–_END_ of _TOTAL_', paginate:{previous:'‹',next:'›'} },
        columnDefs: [{ orderable:false, targets:[3,11] }]
    });
    dt.buttons().container().appendTo('#exportBtns');

    // Create dynamic select filter exactly to the left of the search bar
    const filterSelect = $('<select id="typeFilter" class="form-select d-inline-block me-2" style="width: 170px; border-radius: 10px; border: 2px solid #e8edf5; padding: 6px 12px; font-size: 0.88rem; font-weight: 600; color: #444; background: #f8faff; transition: border-color 0.2s, box-shadow 0.2s; outline: none;"><option value="">All Types</option></select>');
    
    // Teal focus state
    filterSelect.on('focus', function() {
        $(this).css({ 'border-color': '#00897b', 'box-shadow': '0 0 0 3px rgba(0,137,123,0.12)', 'background': '#fff' });
    }).on('blur', function() {
        $(this).css({ 'border-color': '#e8edf5', 'box-shadow': 'none', 'background': '#f8faff' });
    });

    $('.dataTables_filter').prepend(filterSelect);

    // Extract unique material types dynamically (Column Index 5)
    const uniqueTypes = [];
    dt.column(5).data().each(function(val) {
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
        dt.column(5).search(val ? '^' + $.fn.dataTable.util.escapeRegex(val) + '$' : '', true, false).draw();
    });

    // Handle detail trigger click
    $(document).on('click', '.btn-detail-trigger', function(e) {
        e.preventDefault();
        const btn = $(this);
        
        // Load fields
        $('#inwhDetailModal #detailTicket').text(btn.data('ticket'));
        $('#inwhDetailModal #detailTime').text(btn.data('time'));
        $('#inwhDetailModal #detailAsal').text(btn.data('asal') || '-');
        $('#inwhDetailModal #detailMaterial').text(btn.data('name'));
        $('#inwhDetailModal #detailType').text(btn.data('type'));
        $('#inwhDetailModal #detailQR').text(btn.data('qr'));
        $('#inwhDetailModal #detailLength').text(btn.data('length'));
        $('#inwhDetailModal #detailCore').text(btn.data('core'));
        $('#inwhDetailModal #detailYear').text(btn.data('year'));
        
        // Category Badge
        const cat = btn.data('category');
        $('#inwhDetailModal #detailCategory').text(cat).removeClass().addClass('badge');
        if (cat === 'INSTOK') {
            $('#inwhDetailModal #detailCategory').addClass('bg-primary text-white');
        } else {
            $('#inwhDetailModal #detailCategory').addClass('bg-warning text-dark');
        }
        
        // Kendala Section
        const klevel = parseInt(btn.data('klevel')) || 0;
        const ktext = btn.data('ktext') || '';
        if (klevel > 0 || ktext.trim() !== '') {
            $('#inwhDetailModal #detailKLevel').text(klevel);
            $('#inwhDetailModal #detailKLevelBar').css('width', (klevel * 10) + '%');
            $('#inwhDetailModal #detailKText').text(ktext || 'Tidak ada deskripsi kendala.');
            $('#inwhDetailModal #detailKendalaSection').show();
        } else {
            $('#inwhDetailModal #detailKendalaSection').hide();
        }
        
        // Load Photo
        const photo = btn.data('photo');
        if (photo && photo !== 'null' && photo !== 'undefined' && photo.trim() !== '') {
            $('#inwhDetailModal #detailMaterialPhoto').attr('src', '/uploads/' + photo).show();
            $('#inwhDetailModal #detailMaterialNoPhoto').hide();
        } else {
            $('#inwhDetailModal #detailMaterialPhoto').hide().attr('src', '');
            $('#inwhDetailModal #detailMaterialNoPhoto').show();
        }
        
        // Open Modal
        const myModal = new bootstrap.Modal(document.getElementById('inwhDetailModal'));
        myModal.show();
    });
});
</script>

<!-- Detail Modal -->
<div class="modal fade" id="inwhDetailModal" tabindex="-1" aria-labelledby="inwhDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 px-4 pt-4 pb-0" style="background: #fff;">
                <h5 class="modal-title fw-bold" id="inwhDetailModalLabel" style="font-size: 1.25rem; color: #1e293b;"><i class="bi bi-info-circle me-2 text-success"></i>Detail Inwarehouse Material</h5>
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
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Ticket Number</div>
                                <div id="detailTicket" class="fw-bold text-dark" style="font-family: monospace;">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Created At</div>
                                <div id="detailTime" class="fw-semibold text-dark">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Warehouse Asal</div>
                                <div id="detailAsal" class="fw-semibold text-dark">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Category</div>
                                <div>
                                    <span id="detailCategory" class="badge bg-light text-dark border">-</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <hr class="my-2" style="border-color: #f1f5f9;">
                            </div>
                            <div class="col-12">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Material Name</div>
                                <div id="detailMaterial" class="fw-bold text-success" style="font-size: 0.95rem;">-</div>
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
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Core Capacity / Year</div>
                                <div class="fw-semibold text-dark"><span id="detailCore">-</span> Core / <span id="detailYear">-</span></div>
                            </div>
                            
                            <!-- Kendala Container inside Modal -->
                            <div class="col-12" id="detailKendalaSection" style="display: none;">
                                <div class="text-muted" style="font-size: 0.75rem; font-weight: 600;">Kendala Information</div>
                                <div class="p-2.5 rounded border border-danger border-opacity-10 bg-danger bg-opacity-10 mt-1">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-danger fw-bold" style="font-size: 0.75rem;">Kendala Level</span>
                                        <span class="text-danger fw-bold" style="font-size: 0.75rem;"><span id="detailKLevel">-</span>/10</span>
                                    </div>
                                    <div class="progress mb-2" style="height: 6px;">
                                        <div id="detailKLevelBar" class="progress-bar bg-danger" role="progressbar" style="width: 0%;"></div>
                                    </div>
                                    <div id="detailKText" class="text-dark small fw-semibold" style="white-space: pre-wrap;">-</div>
                                </div>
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
