<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

<style>
.page-hero {
    background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 60%, #00c853 100%);
    border-radius: 16px;
    padding: 28px 30px;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
    color: #fff;
}
.page-hero::before { content:''; position:absolute; top:-50px; right:-50px; width:180px; height:180px; border-radius:50%; background:rgba(255,255,255,.07); }
.page-hero::after  { content:''; position:absolute; bottom:-35px; left:-35px; width:130px; height:130px; border-radius:50%; background:rgba(255,255,255,.05); }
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
.btn-hero:hover { background: rgba(255,255,255,.3); color:#fff; transform:translateY(-1px); }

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
    border-color: #2e7d32 !important;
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
    background: linear-gradient(135deg,#2e7d32,#00c853) !important;
    border-color: #2e7d32 !important;
    color: #fff !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: #e8f5e9 !important;
    color: #2e7d32 !important;
    border-color: #c8e6c9 !important;
}

/* Table Card */
.table-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 24px rgba(0,0,0,.08);
    overflow: hidden;
}
.table-card table thead th {
    background: #f4f6fb;
    color: #555;
    font-size: .78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    border: none;
    padding: 14px 14px;
}
.table-card table tbody td {
    padding: 14px 14px;
    border-bottom: 1px solid #f0f3f8;
    color: #444;
    font-size: .88rem;
}
.table-card table tbody tr:hover { background-color: #fafbfd; }

.badge-catalog {
    padding: 6px 12px;
    font-weight: 700;
    border-radius: 6px;
    font-size: .75rem;
}
.badge-blue { background: #e3f2fd; color: #0d47a1; }
.badge-green { background: #e8f5e9; color: #1b5e20; }
.badge-orange { background: #fff3e0; color: #e65100; }
.badge-purple { background: #f3e5f5; color: #4a148c; }
.badge-teal { background: #e0f2f1; color: #004d40; }

.btn-edit-sm, .btn-del-sm {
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
.btn-edit-sm { background:#fff8e1; color:#f57f17; border:1.5px solid #ffe082; }
.btn-edit-sm:hover { background:#ffe082; color:#e65100; }
.btn-del-sm  { background:#fce4e4; color:#c62828; border:1.5px solid #ef9a9a; }
.btn-del-sm:hover { background:#ef9a9a; color:#b71c1c; }
</style>

<div class="container-fluid">
    <!-- Hero Header -->
    <div class="page-hero d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2><i class="bi bi-journal-bookmark me-2"></i>Material Catalog</h2>
            <p>Manage official master product list, specifications, and centralized material types.</p>
        </div>
        <?php if (session()->get('role') === 'admin'): ?>
        <div class="hero-actions">
            <a href="/catalog/create" class="btn btn-hero">
                <i class="bi bi-plus-circle me-1"></i> Add New Catalog
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Alert Success / Error -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px; background-color: #e8f5e9; color: #2e7d32;">
            <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px; background-color: #ffebee; color: #c62828;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Catalog Table Card -->
    <div class="table-card p-4">
        <div class="table-responsive">
            <table class="table align-middle" id="catalogTable">
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 20%">Catalog Code</th>
                        <th style="width: 30%">Material Name</th>
                        <th style="width: 15%">Material Type</th>
                        <th style="width: 10%">Unit</th>
                        <th style="width: 10%">Core Capacity</th>
                        <?php if (session()->get('role') === 'admin'): ?>
                        <th style="width: 10%" class="text-center">Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($catalogItems as $i => $item): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong style="color: #1b5e20;"><?= esc($item['catalog_code']) ?></strong></td>
                            <td><?= esc($item['material_name']) ?></td>
                            <td>
                                <?php
                                $badgeClass = 'badge-blue';
                                if ($item['material_type'] === 'Tiang') $badgeClass = 'badge-orange';
                                if ($item['material_type'] === 'Closure') $badgeClass = 'badge-purple';
                                if ($item['material_type'] === 'ODP') $badgeClass = 'badge-green';
                                if ($item['material_type'] === 'ODC') $badgeClass = 'badge-teal';
                                ?>
                                <span class="badge-catalog <?= $badgeClass ?>"><?= esc($item['material_type']) ?></span>
                            </td>
                            <td><?= esc($item['unit']) ?></td>
                            <td>
                                <?php if ($item['core_capacity'] == '0' || empty($item['core_capacity'])): ?>
                                    <span class="text-muted">-</span>
                                <?php else: ?>
                                    <strong><?= esc($item['core_capacity']) ?></strong> Core
                                <?php endif; ?>
                            </td>
                            <?php if (session()->get('role') === 'admin'): ?>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="/catalog/edit/<?= $item['id_catalog'] ?>" class="btn-edit-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="/catalog/delete/<?= $item['id_catalog'] ?>" method="post" onsubmit="return confirm('Are you sure you want to delete this catalog item?');" class="d-inline">
                                        <button type="submit" class="btn-del-sm">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    const table = $('#catalogTable').DataTable({
        "order": [],
        "pageLength": 10,
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
        "dom": '<"dt-top d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"lf>rt<"dt-bot d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3"ip>',
        "language": {
            "search": "",
            "searchPlaceholder": "Search...",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_–_END_ of _TOTAL_ entries",
            "infoEmpty": "No records available",
            "zeroRecords": "No matching catalog entries found",
            "paginate": {
                "next": "›",
                "previous": "‹"
            }
        },
        "columnDefs": [
            <?php if (session()->get('role') === 'admin'): ?>
            { "orderable": false, "targets": [6] } // actions column
            <?php endif; ?>
        ]
    });

    // Create dynamic select filter exactly to the left of the search bar
    const filterSelect = $('<select id="typeFilter" class="form-select d-inline-block me-2" style="width: 170px; border-radius: 10px; border: 2px solid #e8edf5; padding: 6px 12px; font-size: 0.88rem; font-weight: 600; color: #444; background: #f8faff; transition: border-color 0.2s, box-shadow 0.2s; outline: none;"><option value="">All Types</option></select>');
    
    filterSelect.on('focus', function() {
        $(this).css({ 'border-color': '#2e7d32', 'box-shadow': '0 0 0 3px rgba(46,125,50,0.12)', 'background': '#fff' });
    }).on('blur', function() {
        $(this).css({ 'border-color': '#e8edf5', 'box-shadow': 'none', 'background': '#f8faff' });
    });

    $('.dataTables_filter').prepend(filterSelect);

    // Extract unique material types dynamically
    const uniqueTypes = [];
    table.column(3).data().each(function(val) {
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
        table.column(3).search(val ? '^' + $.fn.dataTable.util.escapeRegex(val) + '$' : '', true, false).draw();
    });
});
</script>

<?= $this->endSection() ?>
