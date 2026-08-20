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
    overflow: hidden;
    color: #fff;
}
.page-hero::before {
    content: '';
    position: absolute;
    top: -50px; right: -50px;
    width: 180px; height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,0.07);
}
.page-hero::after {
    content: '';
    position: absolute;
    bottom: -35px; left: -35px;
    width: 130px; height: 130px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
}
.page-hero h2 { font-weight: 800; margin: 0; font-size: 1.6rem; position: relative; z-index: 1; }
.page-hero p { margin: 4px 0 0; opacity: 0.8; font-size: 0.92rem; position: relative; z-index: 1; }
.hero-actions { position: relative; z-index: 1; }
.btn-add {
    background: rgba(255,255,255,0.18);
    border: 2px solid rgba(255,255,255,0.5);
    color: #fff;
    border-radius: 10px;
    padding: 9px 22px;
    font-weight: 700;
    font-size: 0.9rem;
    backdrop-filter: blur(4px);
    transition: background 0.2s, transform 0.15s;
}
.btn-add:hover { background: rgba(255,255,255,0.3); color: #fff; transform: translateY(-1px); }
.search-box {
    border-radius: 12px !important;
    border: 2px solid #e8edf5 !important;
    padding: 10px 16px !important;
    font-size: 0.93rem;
    background: #f8faff;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.search-box:focus {
    border-color: #1565c0 !important;
    box-shadow: 0 0 0 3px rgba(21,101,192,0.1) !important;
    background: #fff;
}
.users-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.08);
    padding: 24px;
}
.users-card .table { margin: 0; }
.users-card .table thead th {
    background: #f4f6fb;
    color: #555;
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    border: none;
    padding: 14px 16px;
}
.users-card .table tbody td {
    padding: 13px 16px;
    vertical-align: middle;
    border-color: #f0f3f8;
    font-size: 0.93rem;
}
.users-card .table tbody tr:hover { background: #f8fbff; }
.avatar-sm {
    width: 36px; height: 36px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e0e7ff;
}
.avatar-placeholder {
    width: 36px; height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1565c0, #0288d1);
    display: inline-flex; align-items: center; justify-content: center;
    color: #fff; font-size: 15px;
    font-weight: 700;
}
.badge-role {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.76rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}
.badge-admin { background: #e3f0ff; color: #1565c0; }
.badge-staff { background: #e8f5e9; color: #2e7d32; }
.badge-manager { background: #f3e5f5; color: #7b1fa2; }
.badge-technician { background: #fff3e0; color: #e65100; }
.badge-wh {
    background: #fff3e0;
    color: #e65100;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.76rem;
    font-weight: 700;
}
.btn-edit-sm {
    border-radius: 8px;
    padding: 5px 14px;
    font-size: 0.82rem;
    font-weight: 600;
    background: #fff8e1;
    color: #f57f17;
    border: 1.5px solid #ffe082;
    transition: background 0.15s;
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
}
.btn-del-sm:hover { background: #ef9a9a; color: #b71c1c; }
.dt-button.btn-add { background:rgba(255,255,255,.18)!important; border:2px solid rgba(255,255,255,.5)!important; color:#fff!important; border-radius:9px!important; padding:7px 16px!important; font-weight:700!important; font-size:.84rem!important; }
.dt-button.btn-add:hover { background:rgba(255,255,255,.3)!important; }
.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input { border-radius:10px!important; border:2px solid #e8edf5!important; padding:7px 12px; font-size:.9rem; background:#f8faff; }
.dataTables_wrapper .dataTables_filter input:focus,
.dataTables_wrapper .dataTables_length select:focus { border-color:#1565c0!important; outline:none; }
.dataTables_wrapper .dataTables_length label,
.dataTables_wrapper .dataTables_filter label { font-size:.88rem; color:#666; font-weight:600; }
.dataTables_wrapper .dataTables_info { font-size:.83rem; color:#888; }
.dataTables_wrapper .dataTables_paginate .paginate_button { border-radius:8px!important; padding:5px 12px!important; font-size:.85rem!important; font-weight:600; }
.dataTables_wrapper .dataTables_paginate .paginate_button.current { background:linear-gradient(135deg,#1565c0,#0288d1)!important; border-color:#1565c0!important; color:#fff!important; }
.dataTables_wrapper .dataTables_paginate .paginate_button:hover { background:#eaf1ff!important; color:#1565c0!important; border-color:#d0e0ff!important; }
</style>

<div class="container mt-4 mb-5">

    <!-- Hero -->
    <div class="page-hero d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2><i class="bi bi-people-fill me-2"></i>Users</h2>
            <p>Manage all system users and their access roles</p>
        </div>
        <div class="hero-actions d-flex align-items-center gap-2">
            <div id="exportBtns" class="dt-buttons"></div>
            <?php if (session()->get('role') === 'admin'): ?>
                <a href="/users/create" class="btn btn-add">
                    <i class="bi bi-plus-lg me-1"></i> Add User
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Table Card -->
    <div class="users-card">
        <div class="table-responsive">
            <table id="userTable" class="table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Warehouse</th>
                        <th>Created At</th>
                        <?php if (session()->get('role') === 'admin'): ?>
                            <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users) && is_array($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (!empty($user['photo'])): ?>
                                            <img src="/uploads/<?= esc($user['photo']) ?>" class="avatar-sm" alt="">
                                        <?php else: ?>
                                            <div class="avatar-placeholder">
                                                <?= strtoupper(substr($user['username'], 0, 1)) ?>
                                            </div>
                                        <?php endif; ?>
                                        <span class="fw-semibold"><?= esc($user['username']) ?></span>
                                    </div>
                                </td>
                                <td class="text-muted"><?= esc($user['email']) ?></td>
                                <td><?= esc($user['phone']) ?></td>
                                <td>
                                    <?php
                                    $roleVal = esc($user['role']);
                                    $roleDisplay = '-';
                                    $badgeClass = 'bg-secondary text-white';
                                    if ($roleVal === 'admin') {
                                        $roleDisplay = 'Area Staff';
                                        $badgeClass = 'badge-admin';
                                    } elseif ($roleVal === 'staff') {
                                        $roleDisplay = 'Branch Staff';
                                        $badgeClass = 'badge-staff';
                                    } elseif ($roleVal === 'manager') {
                                        $roleDisplay = 'Manager';
                                        $badgeClass = 'badge-manager';
                                    } elseif ($roleVal === 'teknisi') {
                                        $roleDisplay = 'Technician';
                                        $badgeClass = 'badge-technician';
                                    }
                                    ?>
                                    <span class="badge-role <?= $badgeClass ?>" style="padding: 4px 10px; border-radius: 12px; font-size: 0.76rem;">
                                        <?= $roleDisplay ?>
                                    </span>
                                </td>
                                <td><span class="badge-wh"><?= esc($user['warehouse'] === 'RC' ? 'AREA' : $user['warehouse']) ?></span></td>
                                <td class="text-muted" style="font-size:0.83rem;"><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                                <?php if (session()->get('role') === 'admin'): ?>
                                    <td>
                                        <a href="/users/edit/<?= $user['id_user'] ?>" class="btn btn-edit-sm me-1">
                                            <i class="bi bi-pencil me-1"></i>Edit
                                        </a>
                                        <form action="/users/delete/<?= $user['id_user'] ?>" method="post" style="display:inline;"
                                            onsubmit="return confirm('Delete this user?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-del-sm">
                                                <i class="bi bi-trash me-1"></i>Delete
                                            </button>
                                        </form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-people" style="font-size:2.5rem;display:block;margin-bottom:8px;opacity:.4;"></i>
                                No users found.
                            </td>
                        </tr>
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
    const dt = $('#userTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10,25,50,100,-1],[10,25,50,100,'All']],
        dom: '<"d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"lf>rt<"d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3"ip>',
        buttons: [{ extend:'csv', text:'<i class="bi bi-download me-1"></i> Export CSV', className:'dt-button btn-add', filename:'users_list' }],
        language: { search:'', searchPlaceholder:'Search users...', lengthMenu:'Show _MENU_ entries', info:'Showing _START_–_END_ of _TOTAL_', paginate:{previous:'‹',next:'›'} },
        columnDefs: [{ 
            orderable: false, 
            targets: [0<?= session()->get('role') === 'admin' ? ',6' : '' ?>] 
        }]
    });
    dt.buttons().container().appendTo('#exportBtns');
});
</script>

<?= $this->endSection() ?>
