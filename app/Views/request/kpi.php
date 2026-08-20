<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<style>
.page-hero {
    background: linear-gradient(135deg, #1565c0 0%, #1e88e5 55%, #00b0ff 100%);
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
    top: -50px;
    right: -50px;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .07);
}
.page-hero::after {
    content: '';
    position: absolute;
    bottom: -35px;
    left: -35px;
    width: 130px;
    height: 130px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .05);
}
.page-hero h2 {
    font-weight: 800;
    margin: 0;
    font-size: 1.55rem;
    position: relative;
    z-index: 1;
}
.page-hero p {
    margin: 4px 0 0;
    opacity: .8;
    font-size: .9rem;
    position: relative;
    z-index: 1;
}
.hero-actions {
    position: relative;
    z-index: 1;
}
.btn-hero {
    background: rgba(255, 255, 255, .18);
    border: 2px solid rgba(255, 255, 255, .5);
    color: #fff;
    border-radius: 10px;
    padding: 9px 20px;
    font-weight: 700;
    font-size: .88rem;
    backdrop-filter: blur(4px);
    transition: background .2s, transform .15s;
    text-decoration: none;
}
.btn-hero:hover {
    background: rgba(255, 255, 255, .3);
    color: #fff;
    transform: translateY(-1px);
}

.kpi-card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    background: #fff;
}
.kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
}
.kpi-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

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
    padding: 14px;
    white-space: nowrap;
}
.table-card table tbody td {
    padding: 12px 14px;
    vertical-align: middle;
    border-color: #f0f3f8;
    font-size: .9rem;
}
.table-card table tbody tr:hover {
    background: #f0f4ff;
}

.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input {
    border-radius: 10px!important;
    border: 2px solid #e8edf5!important;
    padding: 7px 12px;
    font-size: .9rem;
    background: #f8faff;
}
.dataTables_wrapper .dataTables_filter input:focus,
.dataTables_wrapper .dataTables_length select:focus {
    border-color: #1565c0!important;
    outline: none;
    background: #fff;
}
.dataTables_wrapper .dataTables_length label,
.dataTables_wrapper .dataTables_filter label {
    font-size: .88rem;
    color: #666;
    font-weight: 600;
}
.dataTables_wrapper .dataTables_info {
    font-size: .83rem;
    color: #888;
}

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

.score-badge {
    font-weight: 700;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.82rem;
    display: inline-block;
}
.score-high {
    background-color: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
}
.score-mid {
    background-color: #fff8e1;
    color: #f57f17;
    border: 1px solid #ffe082;
}
.score-low {
    background-color: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
}
</style>

<div class="container-fluid">

    <!-- Page Hero Header -->
    <div class="page-hero d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2><i class="bi bi-award me-2"></i>Technician KPI</h2>
            <p>Real-time analytics of key performance indicators and material consumption for field technicians.</p>
        </div>
        <div class="hero-actions d-flex align-items-center gap-2">
            <a href="/request/print-kpi" target="_blank" class="btn btn-hero">
                <i class="bi bi-printer-fill me-1"></i> Print A4 Report
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="row mb-4">
        
        <!-- Total Active Techs -->
        <div class="col-xl-3 col-md-6 mb-4 mb-xl-0">
            <div class="card kpi-card p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Total Technicians</span>
                        <h3 class="mb-0 fw-bold mt-1 text-dark"><?= count($technicians) ?></h3>
                    </div>
                    <div class="kpi-icon bg-light text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
                <div class="mt-3 text-muted small">
                    <span class="text-success fw-bold"><i class="bi bi-check-circle-fill me-1"></i>Active</span> Registered Employees
                </div>
            </div>
        </div>

        <!-- Best Performer -->
        <div class="col-xl-3 col-md-6 mb-4 mb-xl-0">
            <div class="card kpi-card p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Best Performer</span>
                        <h3 class="mb-0 fw-bold mt-1 text-success" style="font-size: 1.25rem;">
                            <?= !empty($technicians) ? esc($technicians[0]['username']) : '-' ?>
                        </h3>
                    </div>
                    <div class="kpi-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                </div>
                <div class="mt-3 text-muted small">
                    Score: <strong class="text-dark"><?= !empty($technicians) ? esc($technicians[0]['overall_score']) : '0' ?>/100</strong> (Rank 1)
                </div>
            </div>
        </div>

        <!-- Total Tickets Approved -->
        <div class="col-xl-3 col-md-6 mb-4 mb-md-0">
            <div class="card kpi-card p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Tickets Approved</span>
                        <?php
                        $totalApprovedTickets = 0;
                        foreach($technicians as $t) {
                            $totalApprovedTickets += $t['approved_requests'];
                        }
                        ?>
                        <h3 class="mb-0 fw-bold mt-1 text-dark"><?= $totalApprovedTickets ?> <span class="small font-normal">Tickets</span></h3>
                    </div>
                    <div class="kpi-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-activity"></i>
                    </div>
                </div>
                <div class="mt-3 text-muted small">
                    Accumulated Approved Material Requests
                </div>
            </div>
        </div>

        <!-- Overall Average Success Rate -->
        <div class="col-xl-3 col-md-6">
            <div class="card kpi-card p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Avg Success Rate</span>
                        <?php
                        $sumRate = 0.0;
                        $count = count($technicians);
                        foreach($technicians as $t) {
                            $sumRate += $t['success_rate'];
                        }
                        $avgRate = $count > 0 ? round($sumRate / $count, 1) : 0.0;
                        ?>
                        <h3 class="mb-0 fw-bold mt-1 text-dark"><?= $avgRate ?>%</h3>
                    </div>
                    <div class="kpi-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-pie-chart-fill"></i>
                    </div>
                </div>
                <div class="mt-3 text-muted small">
                    Material Request Approval Ratio
                </div>
            </div>
        </div>

    </div>

    <!-- Main Table Card -->
    <div class="table-card p-3 mb-4">
        <div class="table-responsive">
            <table class="table align-middle" id="kpiTable" style="width:100%">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Technician</th>
                        <th>Branch</th>
                        <th class="text-center">Total Requests</th>
                        <th class="text-center">Approved</th>
                        <th class="text-center">Pending</th>
                        <th class="text-center">Routine / Incidental</th>
                        <th class="text-center">Success Rate</th>
                        <th class="text-center">Overall Score</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($technicians)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">No technicians records found.</td>
                        </tr>
                    <?php else: ?>
                        <?php 
                        $rank = 1;
                        foreach ($technicians as $tech): 
                        ?>
                            <tr>
                                <td>
                                    <?php if ($rank === 1): ?>
                                        <span class="badge bg-warning text-dark fw-bold rounded-pill shadow-sm" style="font-size: 0.8rem; padding: 5px 10px;">🥇 1st</span>
                                    <?php elseif ($rank === 2): ?>
                                        <span class="badge bg-secondary text-white fw-bold rounded-pill shadow-sm" style="font-size: 0.78rem; padding: 4px 8px;">🥈 2nd</span>
                                    <?php elseif ($rank === 3): ?>
                                        <span class="badge bg-danger bg-opacity-75 text-white fw-bold rounded-pill shadow-sm" style="font-size: 0.78rem; padding: 4px 8px;">🥉 3rd</span>
                                    <?php else: ?>
                                        <span class="text-muted fw-bold ms-2">#<?= $rank ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm rounded-circle bg-light border border-slate-200 text-center fw-bold me-3 d-flex" style="width:36px; height:36px; line-height:34px; justify-content:center; align-items:center; color:#1e293b; font-size:13px; font-weight:800;">
                                            <?= strtoupper(substr($tech['username'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <strong class="text-dark text-slate-800 d-block"><?= esc($tech['username']) ?></strong>
                                            <span class="text-muted small d-block" style="font-size: 11px;"><?= esc($tech['email']) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge border text-dark bg-light px-2.5 py-1 rounded" style="font-weight: 700;"><?= esc(strtoupper($tech['warehouse']) === 'AREA' ? 'RC' : $tech['warehouse']) ?></span>
                                </td>
                                <td class="text-center font-semibold text-dark"><?= $tech['total_requests'] ?></td>
                                <td class="text-center text-success fw-bold"><?= $tech['approved_requests'] ?></td>
                                <td class="text-center text-warning fw-bold"><?= $tech['pending_requests'] ?></td>
                                <td class="text-center">
                                    <div class="small text-muted" style="font-size: 11px;">
                                        Routine: <strong><?= $tech['rutin_requests'] ?></strong> | Incid: <strong><?= $tech['insidental_requests'] ?></strong>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <div class="progress w-50" style="height: 5px; border-radius:10px;">
                                            <div class="progress-bar <?= $tech['success_rate'] >= 80 ? 'bg-success' : ($tech['success_rate'] >= 50 ? 'bg-warning' : 'bg-danger') ?>" style="width: <?= $tech['success_rate'] ?>%"></div>
                                        </div>
                                        <span class="fw-bold small"><?= $tech['success_rate'] ?>%</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $sc = $tech['overall_score'];
                                    $cls = $sc >= 80 ? 'score-high' : ($sc >= 50 ? 'score-mid' : 'score-low');
                                    ?>
                                    <span class="score-badge <?= $cls ?>">
                                        <?= $sc ?> / 100
                                    </span>
                                </td>
                            </tr>
                        <?php 
                        $rank++;
                        endforeach; 
                        ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        if ($('#kpiTable').find('tbody tr').length > 1) {
            $('#kpiTable').DataTable({
                pageLength: 10,
                order: [],
                dom: '<"d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"lf>rt<"d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3"ip>',
                language: {
                    search: "",
                    searchPlaceholder: "Search Technician...",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_–_END_ of _TOTAL_",
                    paginate: {
                        previous: "‹",
                        next: "›"
                    }
                }
            });
        }
    });
</script>

<?= $this->endSection() ?>
