    <?= $this->extend('layouts/main') ?>
    <?= $this->section('content') ?>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

    <style>
    .page-hero { background:linear-gradient(135deg,#bf360c 0%,#e64a19 55%,#ff5722 100%); border-radius:16px; padding:28px 30px; margin-bottom:24px; position:relative; overflow:hidden; color:#fff; }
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
    .dataTables_wrapper .dataTables_length select:focus { border-color:#e64a19!important; outline:none; }
    .dataTables_wrapper .dataTables_length label,
    .dataTables_wrapper .dataTables_filter label { font-size:.88rem; color:#666; font-weight:600; }
    .dataTables_wrapper .dataTables_info { font-size:.83rem; color:#888; }
    .dataTables_wrapper .dataTables_paginate .paginate_button { border-radius:8px!important; padding:5px 12px!important; font-size:.85rem!important; font-weight:600; }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current { background:linear-gradient(135deg,#e64a19,#ff5722)!important; border-color:#e64a19!important; color:#fff!important; }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover { background:#fbe9e7!important; color:#bf360c!important; border-color:#ffccbc!important; }
    .table-card { background:#fff; border-radius:16px; box-shadow:0 4px 24px rgba(0,0,0,.08); overflow:hidden; }
    .table-card table thead th { background:#f4f6fb; color:#555; font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; border:none; padding:14px; }
    .table-card table tbody td { padding:12px 14px; vertical-align:middle; border-color:#f0f3f8; font-size:.9rem; }
    .table-card table tbody tr:hover { background:#fff8f6; }
    .btn-edit-sm { border-radius:8px; padding:4px 12px; font-size:.8rem; font-weight:600; background:#fff8e1; color:#f57f17; border:1.5px solid #ffe082; transition:background .15s; }
    .btn-edit-sm:hover { background:#ffe082; color:#e65100; }
    .btn-del-sm  { border-radius:8px; padding:4px 12px; font-size:.8rem; font-weight:600; background:#fce4e4; color:#c62828; border:1.5px solid #ef9a9a; transition:background .15s; }
    .btn-del-sm:hover { background:#ef9a9a; color:#b71c1c; }
    .btn-map-sm  { border-radius:8px; padding:4px 12px; font-size:.8rem; font-weight:600; background:#e0f2f1; color:#00695c; border:1.5px solid #b2dfdb; transition:background .15s; }
    .btn-map-sm:hover { background:#b2dfdb; color:#004d40; }
    .wh-badge { display:inline-block; padding:4px 12px; border-radius:20px; font-size:.76rem; font-weight:700; background:#fbe9e7; color:#bf360c; }
    </style>

    <div class="container-fluid">

        <div class="page-hero d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2><i class="bi bi-building me-2"></i>Warehouses</h2>
                <p>Manage all warehouse branches and physical locations</p>
            </div>
            <div class="hero-actions d-flex align-items-center gap-2">
                <div id="exportBtns" class="dt-buttons"></div>
                <?php if (session()->get('role') !== 'manager'): ?>
                    <a href="/warehouses/create" class="btn btn-hero">
                        <i class="bi bi-plus-lg me-1"></i> Add Warehouse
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
            <table id="warehouseTable" class="table" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Warehouse Name</th>
                        <th>Address & Coordinates</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($warehouses) && is_array($warehouses)): ?>
                        <?php foreach ($warehouses as $warehouse): ?>
                            <tr>
                                <td class="text-muted"><?= esc($warehouse['id_warehouse']) ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:34px;height:34px;border-radius:9px;background:linear-gradient(135deg,#e64a19,#ff5722);display:flex;align-items:center;justify-content:center;">
                                            <i class="bi bi-building-fill text-white" style="font-size:.9rem;"></i>
                                        </div>
                                        <span class="fw-semibold"><?= esc($warehouse['warehouse_name']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($warehouse['address'])): ?>
                                        <div class="mb-1 text-dark fw-medium" style="font-size: 0.88rem;"><?= esc($warehouse['address']) ?></div>
                                    <?php else: ?>
                                        <div class="mb-1 text-muted italic" style="font-size: 0.84rem;">No physical address registered.</div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($warehouse['latitude']) && !empty($warehouse['longitude'])): ?>
                                        <div class="d-flex align-items-center gap-2" style="font-size: 0.78rem;">
                                            <span class="badge bg-light text-secondary border"><i class="bi bi-geo-fill text-danger me-1"></i>Lat: <?= esc($warehouse['latitude']) ?></span>
                                            <span class="badge bg-light text-secondary border"><i class="bi bi-geo-fill text-danger me-1"></i>Lng: <?= esc($warehouse['longitude']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted" style="font-size:.83rem;"><?= date('d M Y', strtotime($warehouse['created_at'])) ?></td>
                                <td>
                                    <div class="d-flex gap-1 flex-nowrap">
                                        <button class="btn btn-map-sm btn-view-map" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#warehouseMapModal" 
                                                data-name="<?= esc($warehouse['warehouse_name']) ?>"
                                                data-address="<?= esc($warehouse['address'] ?? '') ?>"
                                                data-lat="<?= esc($warehouse['latitude'] ?? '') ?>"
                                                data-lng="<?= esc($warehouse['longitude'] ?? '') ?>"
                                                data-link="<?= esc($warehouse['google_maps_link'] ?? '') ?>">
                                            <i class="bi bi-geo-alt-fill me-1"></i>View Map
                                        </button>
                                        
                                        <?php if (session()->get('role') !== 'manager'): ?>
                                            <a href="/warehouses/edit/<?= $warehouse['id_warehouse'] ?>" class="btn btn-edit-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
                                            <a href="/warehouses/delete/<?= $warehouse['id_warehouse'] ?>"
                                                onclick="return confirm('Delete this warehouse?')"
                                                class="btn btn-del-sm"><i class="bi bi-trash me-1"></i>Delete</a>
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

    <!-- Warehouse Map Modal -->
    <div class="modal fade" id="warehouseMapModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-0 bg-light py-3" style="border-radius: 16px 16px 0 0;">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Location Map: <span id="modalBranchName"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-3 text-muted" style="font-size: 0.93rem;"><i class="bi bi-map me-1"></i><strong>Address:</strong> <span id="modalBranchAddress"></span></p>
                    <div class="rounded-3 overflow-hidden border" style="height: 380px; position: relative; background-color: #f8f9fa;">
                        <iframe id="modalMapIframe" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light py-2" style="border-radius: 0 0 16px 16px;">
                    <a id="modalExternalLink" href="#" target="_blank" class="btn btn-primary btn-sm rounded-pill px-3" style="background:#e64a19; border-color:#e64a19;"><i class="bi bi-box-arrow-up-right me-1"></i>Open in Google Maps</a>
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script>
    $(document).ready(function() {
        const dt = $('#warehouseTable').DataTable({
            pageLength: 10,
            lengthMenu: [[10,25,50,100,-1],[10,25,50,100,'All']],
            dom: '<"d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"lf>rt<"d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3"ip>',
            buttons: [{ extend:'csv', text:'<i class="bi bi-download me-1"></i> Export CSV', className:'dt-button', filename:'warehouses_list' }],
            language: { search:'', searchPlaceholder:'Search...', lengthMenu:'Show _MENU_ entries', info:'Showing _START_–_END_ of _TOTAL_', paginate:{previous:'‹',next:'›'} },
            columnDefs: [{ orderable:false, targets:[4] }]
        });
        dt.buttons().container().appendTo('#exportBtns');

        // Handle view map modal binding dynamically
        $('.btn-view-map').on('click', function() {
            const name = $(this).attr('data-name');
            const address = $(this).attr('data-address') || 'Address not registered.';
            const lat = $(this).attr('data-lat');
            const lng = $(this).attr('data-lng');
            let mapsLink = $(this).attr('data-link');

            $('#modalBranchName').text(name);
            $('#modalBranchAddress').text(address);

            let embedUrl = '';
            if (lat && lng) {
                embedUrl = `https://maps.google.com/maps?q=${lat},${lng}&hl=en&z=15&t=&output=embed`;
                if (!mapsLink) {
                    mapsLink = `https://maps.google.com/maps?q=${lat},${lng}`;
                }
            } else {
                embedUrl = `https://maps.google.com/maps?q=${encodeURIComponent(address)}&hl=en&z=15&t=&output=embed`;
                if (!mapsLink) {
                    mapsLink = `https://maps.google.com/maps?q=${encodeURIComponent(address)}`;
                }
            }
            
            $('#modalMapIframe').attr('src', embedUrl);
            $('#modalExternalLink').attr('href', mapsLink);
        });

        // Clear iframe on modal hide to stop resource loading
        $('#warehouseMapModal').on('hidden.bs.modal', function () {
            $('#modalMapIframe').attr('src', '');
        });
    });
    </script>

    <?= $this->endSection() ?>
