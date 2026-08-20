<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= $title ?? 'Warehouse System' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <!-- jQuery loaded in head so it is ready for inline views -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    // Automatically wrap all tables in a responsive scroll container before DataTables initializes
    $(document).ready(function() {
        $('table.table').each(function() {
            if (!$(this).parent().hasClass('table-responsive')) {
                $(this).wrap('<div class="table-responsive" style="overflow-x: auto !important; -webkit-overflow-scrolling: touch !important; width: 100% !important;"></div>');
            }
        });
    });
    </script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

    /* ===== GLOBAL DATA TABLES PAGINATION STYLE ===== */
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

    /* ===== SIDEBAR ===== */
    .sidebar {
        position: fixed;
        top: 0; left: 0;
        height: 100vh;
        z-index: 1000;
        padding: 0;
        background: linear-gradient(180deg, #0f1c2e 0%, #162032 60%, #1a2840 100%);
        transition: all 0.3s cubic-bezier(.4,0,.2,1);
        width: 250px;
        box-shadow: 4px 0 20px rgba(0,0,0,0.25);
    }

    .sidebar-header {
        padding: 0 15px;
        height: 64px;
        background: linear-gradient(135deg, #1565c0, #0288d1);
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .sidebar-header h5 {
        font-weight: 800;
        font-size: 1.15rem;
        letter-spacing: 0.12em;
        margin: 0;
        background: linear-gradient(90deg, #fff, #90caf9);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .toggle-btn {
        background: rgba(255,255,255,0.12);
        border: none;
        color: white;
        width: 34px; height: 34px;
        border-radius: 8px;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: all 0.2s;
        flex-shrink: 0;
    }
    .toggle-btn:hover { background: rgba(255,255,255,0.22); transform: scale(1.05); }
    .toggle-btn i { font-size: 1.2rem; transition: transform 0.3s; }

    .sidebar.collapsed { width: 64px; }
    .sidebar.collapsed .nav-link span { display: none; }
    .sidebar.collapsed .nav-link { padding: 14px 0; justify-content: center; }
    .sidebar.collapsed .nav-link i { margin: 0; font-size: 1.3rem; }
    .sidebar.collapsed .sidebar-header h5 { display: none; }

    .main-content { margin-left: 250px; transition: all 0.3s cubic-bezier(.4,0,.2,1); min-height: 100vh; background: #f5f7fb; }
    .main-content.expanded { margin-left: 64px; }

    /* Nav links */
    .sidebar .nav-link {
        color: rgba(255,255,255,0.65);
        padding: 13px 22px;
        display: flex; align-items: center; gap: 12px;
        transition: all 0.22s;
        border-left: 3px solid transparent;
        font-size: 0.92rem;
        font-weight: 500;
    }
    .sidebar .nav-link i { font-size: 1.1rem; width: 20px; text-align: center; }
    .sidebar .nav-link:hover {
        background: rgba(255,255,255,0.07);
        color: #fff;
        border-left: 3px solid rgba(33,150,243,0.7);
        padding-left: 26px;
    }
    .sidebar .nav-link.active {
        background: linear-gradient(90deg, rgba(21,101,192,0.35), rgba(2,136,209,0.15));
        color: #fff;
        border-left: 3px solid #42a5f5;
        font-weight: 700;
    }
    .sidebar .nav-link.active i { color: #64b5f6; }

    /* Nav section separator */
    .nav-section {
        padding: 16px 22px 6px;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.3);
    }

    /* ===== TOP NAVBAR ===== */
    .top-navbar {
        height: 64px;
        background: #fff;
        border-bottom: 1px solid #eaecf0;
        box-shadow: 0 1px 8px rgba(0,0,0,0.06);
        display: flex;
        align-items: center;
        padding: 0 28px;
        position: sticky;
        top: 0;
        z-index: 900;
    }
    .top-navbar .welcome-text { font-size: 0.9rem; color: #777; }
    .top-navbar .welcome-text strong { color: #222; font-weight: 700; }
    .top-navbar .profile-btn {
        background: #f5f7fb;
        border: 1.5px solid #e4e8f0;
        border-radius: 10px;
        padding: 7px 14px;
        display: flex; align-items: center; gap: 8px;
        font-weight: 600;
        font-size: 0.88rem;
        color: #333;
        cursor: pointer;
        transition: background 0.15s, border-color 0.15s;
    }
    .top-navbar .profile-btn:hover { background: #eaf1ff; border-color: #1565c0; color: #1565c0; }
    .nav-avatar {
        width: 30px; height: 30px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e0e7ff;
    }
    .nav-avatar-placeholder {
        width: 30px; height: 30px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1565c0, #0288d1);
        display: inline-flex; align-items: center; justify-content: center;
        color: #fff; font-size: 13px; font-weight: 700;
    }
    .dropdown-menu {
        border: none;
        border-radius: 14px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.15);
        padding: 8px;
        min-width: 190px;
    }
    .dropdown-item {
        border-radius: 8px;
        padding: 9px 14px;
        font-size: 0.9rem;
        font-weight: 500;
        transition: background 0.15s;
    }
    .dropdown-item:hover { background: #f0f4ff; }
    .dropdown-divider { margin: 6px 0; }

    /* Notification Items */
    .notification-item {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        gap: 12px;
        align-items: flex-start;
        text-decoration: none;
        color: #334155;
        transition: background 0.15s;
    }
    .notification-item:hover {
        background: #f8fafc;
    }
    .notification-item:last-child {
        border-bottom: none;
    }
    .notification-icon-wrap {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .btn-delete-notif {
        background: none;
        border: none;
        color: #94a3b8;
        padding: 2px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s, color 0.15s;
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 10;
    }
    .btn-delete-notif:hover {
        background: #fee2e2;
        color: #ef4444;
    }
    #notificationDropdown:hover .bi-bell {
        color: #1565c0 !important;
        transform: rotate(15deg);
    }
    #notificationDropdown:hover .bi-bell-fill {
        transform: rotate(15deg);
    }
    #notificationDropdown i {
        display: inline-block;
        transition: transform 0.2s, color 0.2s;
    }

    /* ===== PAGE CONTENT ===== */
    .page-content { padding: 24px 28px; }

    @media (max-width: 768px) {
        .sidebar { width: 220px; }
        .main-content { margin-left: 220px; }
        .sidebar.collapsed { width: 0; overflow: hidden; }
        .main-content.expanded { margin-left: 0; }
        
        /* Auto Swipeable and Scrollable Tables on Mobile Screen */
        .table-card, .tab-pane, .card-body, .p-3, .table-responsive {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
        }
        table.table {
            min-width: 900px !important;
            display: table !important;
        }
        table.table th, table.table td {
            white-space: nowrap !important;
        }
    }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <button class="toggle-btn" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            <h5 class="mb-0">VISTA</h5>
        </div>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= uri_string() === 'dashboard' ? 'active' : '' ?>" href="/dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <?php
            $db = \Config\Database::connect();
            
            // Resolve user's id_warehouse based on warehouse name
            $userWHName = session()->get('warehouse');
            $userBranchId = null;
            if ($userWHName) {
                $bhName = ($userWHName === 'AREA') ? 'RC' : $userWHName;
                $bh = $db->table('warehouses')->where('warehouse_name', $bhName)->get()->getRowArray();
                $userBranchId = $bh ? (int)$bh['id_warehouse'] : null;
            }

            $pendingUserCount = 0;
            if (session()->get('role') === 'admin' || session()->get('role') === 'manager') {
                $pendingUserCount = $db->table('users')->where('is_approved', 0)->countAllResults();
            }

            $inwhPendingCount = 0;
            if (session()->get('role') !== 'teknisi' && session()->get('warehouse') !== 'AREA') {
                $inwhBuilder = $db->table('inwh')
                    ->join('materials', 'materials.id_material = inwh.id_material', 'left')
                    ->where('materials.status', 'PENDING');
                if ($userBranchId !== null) {
                    $inwhBuilder->where('materials.id_warehouse', $userBranchId);
                }
                $inwhPendingCount = $inwhBuilder->countAllResults();
            }

            $matPendingCount = 0;
            if (session()->get('role') !== 'teknisi') {
                $matQuery = $db->table('material_requests')->where('status', 'Pending');
                if (session()->get('role') === 'staff' && $userBranchId !== null) {
                    $matQuery->where('id_target_warehouse', $userBranchId);
                }
                $matPendingCount = $matQuery->countAllResults();
            }

            $techPendingCount = 0;
            if (in_array(session()->get('role'), ['admin', 'staff', 'manager'])) {
                $techQuery = $db->table('technician_requests')->where('status', 'Pending');
                if (session()->get('role') === 'staff' && $userBranchId !== null) {
                    $techQuery->where('id_warehouse', $userBranchId);
                }
                $techPendingCount = $techQuery->countAllResults();
            }

            $distPendingCount = 0;
            if (session()->get('role') !== 'teknisi' && session()->get('warehouse') !== 'AREA' && $userBranchId !== null) {
                $distPendingCount = $db->table('distribution')
                    ->where('id_warehouse', $userBranchId)
                    ->whereIn('status', ['Approved', 'approved', 'Disetujui', 'disetujui'])
                    ->countAllResults();
            }
            ?>

            <?php if (session()->get('role') === 'admin' || session()->get('role') === 'manager'): ?>
            <li class="nav-item">
                <a class="nav-link <?= uri_string() === 'users/pending' ? 'active' : '' ?>" href="/users/pending">
                    <i class="bi bi-person-check"></i>
                    <span>New Approvals</span>
                    <?php if ($pendingUserCount > 0): ?>
                        <span class="badge rounded-pill bg-danger ms-auto" style="font-size: 0.72rem; padding: 0.25em 0.5em;"><?= $pendingUserCount ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= uri_string() === 'users' ? 'active' : '' ?>" href="/users">
                    <i class="bi bi-people"></i>
                    <span>Users</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (uri_string() === 'catalog' || strpos(uri_string(), 'catalog/') === 0) ? 'active' : '' ?>" href="/catalog">
                    <i class="bi bi-journal-bookmark"></i>
                    <span>Material Catalog</span>
                </a>
            </li>
            <?php endif; ?>
            
            <?php if (session()->get('role') !== 'teknisi'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() === 'inwh' ? 'active' : '' ?>" href="/inwh">
                        <i class="bi bi-inboxes"></i>
                        <span>Inwarehouse</span>
                        <?php if ($inwhPendingCount > 0): ?>
                            <span class="badge rounded-pill bg-danger ms-auto" style="font-size: 0.72rem; padding: 0.25em 0.5em;"><?= $inwhPendingCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() === 'inwh/log' ? 'active' : '' ?>" href="/inwh/log">
                        <i class="bi bi-clock-history"></i>
                        <span>Inwarehouse Log</span>
                    </a>
                </li>
            <?php endif; ?>
            
            <li class="nav-item">
                <a class="nav-link <?= uri_string() === 'materials' ? 'active' : '' ?>" href="/materials">
                    <i class="bi bi-box"></i>
                    <span>Materials</span>
                    <?php if ($matPendingCount > 0): ?>
                        <span class="badge rounded-pill bg-danger ms-auto" style="font-size: 0.72rem; padding: 0.25em 0.5em;"><?= $matPendingCount ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <?php if (session()->get('role') !== 'teknisi'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() === 'distribution' ? 'active' : '' ?>" href="/distribution">
                        <i class="bi bi-truck"></i>
                        <span>Distribution</span>
                        <?php if ($distPendingCount > 0): ?>
                            <span class="badge rounded-pill bg-danger ms-auto" style="font-size: 0.72rem; padding: 0.25em 0.5em;"><?= $distPendingCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() === 'warehouses' ? 'active' : '' ?>" href="/warehouses">
                        <i class="bi bi-building"></i>
                        <span>Warehouse</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() === 'prediction' ? 'active' : '' ?>" href="/prediction">
                        <i class="bi bi-graph-up"></i>
                        <span>Prediction</span>
                    </a>
                </li>
            <?php endif; ?>

            <li class="nav-item">
                <a class="nav-link <?= strpos(uri_string(), 'request') === 0 && uri_string() !== 'request/kpi' ? 'active' : '' ?>" href="/request">
                    <i class="bi bi-chat-left-text"></i>
                    <span>Requests</span>
                    <?php if ($techPendingCount > 0): ?>
                        <span class="badge rounded-pill bg-danger ms-auto" style="font-size: 0.72rem; padding: 0.25em 0.5em;"><?= $techPendingCount ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= uri_string() === 'request/kpi' ? 'active' : '' ?>" href="/request/kpi">
                    <i class="bi bi-award"></i>
                    <span>Technician KPI</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= uri_string() === 'chat' ? 'active' : '' ?>" href="/chat">
                    <i class="bi bi-chat-dots-fill position-relative"></i>
                    <span>VISTA Chat</span>
                    <span class="badge rounded-pill bg-danger ms-auto" id="sidebarChatBadge" style="display: none; font-size: 0.72rem; padding: 0.25em 0.5em;">0</span>
                </a>
            </li>
        </ul>

    </nav>

    <!-- Main Content -->
    <main class="main-content" id="content">
        <!-- Top Navbar -->
        <div class="top-navbar d-flex justify-content-between align-items-center">
            <span class="welcome-text">Welcome back, <strong><?= esc(session()->get('username') ?? 'Guest') ?></strong></span>
            
            <div class="d-flex align-items-center gap-3">
                <!-- Chat Quick Link -->
                <a href="/chat" class="btn btn-link position-relative p-1 text-muted me-1" id="navbarChatLink" style="text-decoration: none;" title="VISTA Chat">
                    <i class="bi bi-chat-dots fs-5" id="navbarChatIcon" style="transition: all 0.15s; display: inline-block;"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="navbarChatBadge" style="display: none; font-size: 0.65rem; padding: 0.25em 0.5em;">0</span>
                </a>

                <!-- Notification Dropdown -->
                <div class="dropdown" id="notificationDropdownContainer">
                    <button class="btn btn-link position-relative p-1 text-muted" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration: none;">
                        <i class="bi bi-bell fs-5" style="transition: color 0.15s;"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notificationBadge" style="display: none; font-size: 0.65rem; padding: 0.25em 0.5em;">0</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-0 shadow-lg border-0" aria-labelledby="notificationDropdown" style="width: 320px; border-radius: 16px; overflow: hidden; background: #fff;">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #1565c0, #0288d1); color: #fff;">
                            <h6 class="mb-0 fw-bold" style="font-size: 0.92rem;"><i class="bi bi-bell-fill me-2"></i>Notifications</h6>
                            <span class="badge bg-white text-primary rounded-pill fw-bold" style="font-size: 0.72rem;" id="notificationHeaderCount">0 New</span>
                        </div>
                        <div style="max-height: 350px; overflow-y: auto;" id="notificationList">
                            <!-- Loading Indicator -->
                            <div class="p-4 text-center text-muted">
                                <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                                <div style="font-size: 0.82rem;">Loading notifications...</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <?php $userPhoto = session()->get('photo'); $uname = session()->get('username') ?? 'U'; ?>
                    <button class="profile-btn dropdown-toggle" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php if (!empty($userPhoto)): ?>
                            <img src="/uploads/<?= esc($userPhoto) ?>" alt="Profile" class="nav-avatar">
                        <?php else: ?>
                            <div class="nav-avatar-placeholder"><?= strtoupper(substr($uname, 0, 1)) ?></div>
                        <?php endif; ?>
                        <?php
                        $roleVal = session()->get('role');
                        $roleDisplay = '-';
                        if ($roleVal === 'admin') $roleDisplay = 'Area Staff';
                        elseif ($roleVal === 'staff') $roleDisplay = 'Branch Staff';
                        elseif ($roleVal === 'manager') $roleDisplay = 'Manager';
                        elseif ($roleVal === 'teknisi') $roleDisplay = 'Technician';
                        else $roleDisplay = esc($roleVal ?? '-');
                        ?>
                        <span><?= $roleDisplay ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <li>
                            <a class="dropdown-item" href="/profile">
                                <i class="bi bi-person-circle me-2 text-primary"></i>My Profile
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="/logout">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="page-content">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // Sidebar toggle functionality
    document.getElementById('sidebarToggle').addEventListener('click', function() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('content');
        const toggleBtn = this.querySelector('i');

        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('expanded');

        // Animate icon
        toggleBtn.classList.toggle('bi-list');
        toggleBtn.classList.toggle('bi-x');
    });

    // Table search functionality
    function tableSearch(inputId, tableId) {
        const searchInput = document.getElementById(inputId);
        const table = document.getElementById(tableId);
        const rows = table.getElementsByTagName('tr');

        searchInput.addEventListener('keyup', function() {
            const search = searchInput.value.toLowerCase();

            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                let found = false;

                for (let j = 0; j < cells.length; j++) {
                    const cell = cells[j];
                    if (cell.textContent.toLowerCase().includes(search)) {
                        found = true;
                        break;
                    }
                }

                row.style.display = found ? '' : 'none';
            }
        });
    }

    // Export to CSV functionality
    function exportTableToCSV(tableId, filename) {
        const table = document.getElementById(tableId);
        let csv = [];

        // Get headers
        const headers = [];
        const headerCells = table.querySelectorAll('thead th');
        headerCells.forEach(cell => headers.push(cell.textContent.trim()));
        csv.push(headers.join(','));

        // Get rows
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const rowData = [];
            const cells = row.querySelectorAll('td');
            cells.forEach(cell => {
                // Skip image cells and action buttons
                if (!cell.querySelector('img') && !cell.querySelector('button') && !cell.querySelector(
                        'a')) {
                    rowData.push('"' + cell.textContent.trim() + '"');
                }
            });
            csv.push(rowData.join(','));
        });

        // Download CSV
        const csvFile = new Blob([csv.join('\n')], {
            type: "text/csv"
        });
        const downloadLink = document.createElement("a");
        downloadLink.download = filename;
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.style.display = "none";
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
    }

    function loadNotifications() {
        fetch('/api/notifications')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const badge = document.getElementById('notificationBadge');
                    const headerCount = document.getElementById('notificationHeaderCount');
                    const list = document.getElementById('notificationList');
                    const bellIcon = document.querySelector('#notificationDropdown i');
                    
                    let activeCount = 0;
                    let renderedCount = 0;
                    
                    // Populate List
                    if (data.items.length > 0) {
                        let html = '';
                        data.items.forEach(item => {
                            // Check if this notification has been deleted
                            const isDeleted = localStorage.getItem('deleted_notif_' + item.key) === 'true';
                            if (isDeleted) {
                                return;
                            }

                            // Check read status in local storage
                            const isRead = localStorage.getItem('read_notif_' + item.key) === 'true';
                            
                            // If read, check if it was read more than 1 day (24 hours) ago
                            if (isRead) {
                                const readTimeStr = localStorage.getItem('read_notif_time_' + item.key);
                                if (readTimeStr) {
                                    const readTime = parseInt(readTimeStr);
                                    const oneDayMs = 24 * 60 * 60 * 1000;
                                    if (Date.now() - readTime > oneDayMs) {
                                        // Auto-delete!
                                        localStorage.setItem('deleted_notif_' + item.key, 'true');
                                        return;
                                    }
                                }
                            }

                            // Count all unread notifications on the bell badge
                            if (!isRead) {
                                activeCount++;
                            }

                            renderedCount++;

                            let bgClass = 'bg-light';
                            if (item.color.includes('warning')) bgClass = 'bg-warning-subtle';
                            else if (item.color.includes('success')) bgClass = 'bg-success-subtle';
                            else if (item.color.includes('danger')) bgClass = 'bg-danger-subtle';
                            else if (item.color.includes('primary')) bgClass = 'bg-primary-subtle';
                            else if (item.color.includes('info')) bgClass = 'bg-info-subtle';

                            // If already read, reduce opacity slightly for premium look
                            const readStyle = isRead ? 'opacity: 0.6;' : '';
                            const unreadDot = !isRead ? '<span class="position-absolute top-50 end-0 translate-middle-y me-5 badge rounded-pill bg-primary" style="width: 8px; height: 8px; padding: 0;">&nbsp;</span>' : '';

                            const deleteBtn = `
                                <button type="button" class="btn-delete-notif" data-key="${item.key}" title="Delete Notification">
                                    <i class="bi bi-x fs-5"></i>
                                </button>
                            `;

                            html += `
                                <a href="${item.url}" class="notification-item position-relative pe-5" data-key="${item.key}" style="${readStyle}">
                                    <div class="notification-icon-wrap ${bgClass}">
                                        <i class="${item.icon} ${item.color} fs-5"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div style="font-size: 0.84rem; font-weight: 700; color: #1e293b;">${item.title}</div>
                                        <div style="font-size: 0.78rem; color: #64748b; margin-top: 2px; line-height: 1.35;">${item.text}</div>
                                        <div style="font-size: 0.68rem; color: #94a3b8; margin-top: 4px; font-weight: 600;">
                                            <i class="bi bi-clock me-1"></i>${item.time_formatted}
                                        </div>
                                    </div>
                                    ${unreadDot}
                                    ${deleteBtn}
                                </a>
                            `;
                        });

                        if (renderedCount > 0) {
                            list.innerHTML = html;

                            // Click event to mark notifications as read
                            $('.notification-item').off('click').on('click', function(e) {
                                const key = $(this).data('key');
                                if (key) {
                                    localStorage.setItem('read_notif_' + key, 'true');
                                    localStorage.setItem('read_notif_time_' + key, Date.now().toString());
                                }
                            });

                            // Click event for delete button
                            $('.btn-delete-notif').off('click').on('click', function(e) {
                                e.preventDefault();
                                e.stopPropagation();
                                const key = $(this).data('key');
                                if (key) {
                                    localStorage.setItem('deleted_notif_' + key, 'true');
                                    loadNotifications();
                                }
                            });
                        } else {
                            list.innerHTML = `
                                <div class="p-5 text-center text-muted">
                                    <i class="bi bi-bell-slash fs-1 text-slate-300 mb-2 d-block opacity-40"></i>
                                    <div style="font-size: 0.85rem; font-weight: 600;">No new notifications</div>
                                    <div style="font-size: 0.75rem; opacity: 0.8; margin-top: 2px;">All your tasks are completed!</div>
                                </div>
                            `;
                        }
                    } else {
                        list.innerHTML = `
                            <div class="p-5 text-center text-muted">
                                <i class="bi bi-bell-slash fs-1 text-slate-300 mb-2 d-block opacity-40"></i>
                                <div style="font-size: 0.85rem; font-weight: 600;">No new notifications</div>
                                <div style="font-size: 0.75rem; opacity: 0.8; margin-top: 2px;">All your tasks are completed!</div>
                            </div>
                        `;
                    }

                    // Update Badge and Header Count
                    if (activeCount > 0) {
                        badge.textContent = activeCount;
                        badge.style.display = 'inline-block';
                        headerCount.textContent = activeCount + ' New';
                        
                        bellIcon.classList.add('bi-bell-fill', 'text-primary');
                        bellIcon.classList.remove('bi-bell');
                    } else {
                        badge.style.display = 'none';
                        headerCount.textContent = '0 New';
                        bellIcon.classList.add('bi-bell');
                        bellIcon.classList.remove('bi-bell-fill', 'text-primary');
                    }
                }
            })
            .catch(err => {
                console.error('Failed to load notifications:', err);
            });
    }

    // Custom DataTables Pagination: "3 Numbers ... 3 Numbers" Layout
    // We execute this immediately so it is applied before any page-level $(document).ready() initializes a table.
    if (typeof jQuery !== 'undefined' && $.fn.dataTable) {
        $.fn.dataTable.ext.pager.simple_numbers = function (page, pages) {
            if (pages <= 7) {
                var allPages = [];
                for (var i = 0; i < pages; i++) {
                    allPages.push(i);
                }
                return [ 'previous', allPages, 'next' ];
            }
            
            var buttons = [];
            // Left boundary: active page in first 3
            if (page < 3) {
                buttons = [0, 1, 2, 'ellipsis', pages - 3, pages - 2, pages - 1];
            }
            // Right boundary: active page in last 3
            else if (page >= pages - 3) {
                buttons = [0, 1, 2, 'ellipsis', pages - 3, pages - 2, pages - 1];
            }
            // Middle pages for pages >= 8
            else {
                if (page === 3) {
                    buttons = [0, 1, 2, 3, 4, 'ellipsis', pages - 3, pages - 2, pages - 1];
                }
                else if (page === pages - 4) {
                    buttons = [0, 1, 2, 'ellipsis', pages - 5, pages - 4, pages - 3, pages - 2, pages - 1];
                }
                else {
                    buttons = [0, 1, 2, 'ellipsis', page - 1, page, page + 1, 'ellipsis', pages - 3, pages - 2, pages - 1];
                }
            }

            // Squeeze out any ellipses that have consecutive pages next to them
            var cleanButtons = [];
            for (var i = 0; i < buttons.length; i++) {
                if (buttons[i] === 'ellipsis') {
                    if (i > 0 && i < buttons.length - 1 && typeof buttons[i-1] === 'number' && typeof buttons[i+1] === 'number') {
                        if (buttons[i-1] + 1 === buttons[i+1]) {
                            continue;
                        }
                    }
                }
                cleanButtons.push(buttons[i]);
            }
            return [ 'previous', cleanButtons, 'next' ];
        };
    }

    function updateChatUnreadCount() {
        fetch('/chat/unreadCount')
            .then(res => res.json())
            .then(data => {
                const sidebarBadge = document.getElementById('sidebarChatBadge');
                const navbarBadge = document.getElementById('navbarChatBadge');
                const navbarIcon = document.getElementById('navbarChatIcon');
                
                if (data.unread_count > 0) {
                    if (sidebarBadge) {
                        sidebarBadge.textContent = data.unread_count;
                        sidebarBadge.style.display = 'inline-block';
                    }
                    if (navbarBadge) {
                        navbarBadge.textContent = data.unread_count;
                        navbarBadge.style.display = 'inline-block';
                    }
                    if (navbarIcon) {
                        navbarIcon.className = 'bi bi-chat-dots-fill fs-5 text-primary';
                    }
                } else {
                    if (sidebarBadge) sidebarBadge.style.display = 'none';
                    if (navbarBadge) navbarBadge.style.display = 'none';
                    if (navbarIcon) {
                        navbarIcon.className = 'bi bi-chat-dots fs-5';
                    }
                }
            })
            .catch(err => console.error('Failed to get chat count:', err));
    }

    // Load notifications on DOM Ready
    $(document).ready(function() {
        loadNotifications();
        updateChatUnreadCount();
        // Poll every 30 seconds for live updates!
        setInterval(loadNotifications, 30000);
        // Poll chat unread count every 5 seconds for live messaging badge
        setInterval(updateChatUnreadCount, 5000);
    });
    </script>
</body>

</html>
