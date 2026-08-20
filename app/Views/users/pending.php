<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
.pending-header {
    background: linear-gradient(135deg, #1565c0 0%, #0d47a1 100%);
    border-radius: 16px;
    padding: 28px 32px;
    color: #fff;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(21, 101, 192, 0.15);
}
.pending-header::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
}
.pending-header h2 {
    font-weight: 800;
    font-size: 1.6rem;
    margin-bottom: 6px;
    position: relative;
    z-index: 1;
}
.pending-header p {
    color: rgba(255, 255, 255, 0.85);
    font-size: 0.93rem;
    margin-bottom: 0;
    position: relative;
    z-index: 1;
}
.approval-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #eaecf0;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    padding: 24px;
}
.user-avatar-circle {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, #e3f2fd, #bbdefb);
    color: #1565c0;
    font-weight: 700;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #e0e7ff;
}
.role-badge {
    padding: 5px 12px;
    border-radius: 10px;
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
}
.role-admin { background-color: #e3f2fd; color: #1565c0; }
.role-staff { background-color: #e8f5e9; color: #2e7d32; }
.role-manager { background-color: #fff3e0; color: #e65100; }
.role-teknisi { background-color: #f3e5f5; color: #7b1fa2; }
</style>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="pending-header d-flex justify-content-between align-items-center">
        <div>
            <h2>New User Approvals</h2>
            <p>Review and approve new registered user accounts for the VISTA system.</p>
        </div>
        <div class="fs-1 text-white opacity-25 d-none d-md-block" style="padding-right: 15px;">
            <i class="bi bi-person-check-fill"></i>
        </div>
    </div>

    <!-- Main Workspace -->
    <div class="approval-card">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4 rounded-3" role="alert" style="background-color: #e8f5e9; color: #2e7d32;">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4 rounded-3" role="alert" style="background-color: #ffeedd; color: #c62828;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($pendingUsers)): ?>
            <div class="text-center py-5">
                <div class="fs-1 text-muted opacity-50 mb-3"><i class="bi bi-people-fill"></i></div>
                <h5 class="fw-bold text-dark">No Pending Registrations</h5>
                <p class="text-muted" style="font-size: 0.9rem;">All registered user accounts have been successfully processed!</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle table-hover" style="border-color: #f1f3f9;">
                    <thead>
                        <tr class="text-muted" style="font-size: 0.78rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.05em; border-bottom: 2px solid #eaecf0;">
                            <th>User</th>
                            <th>Contact</th>
                            <th class="text-center">Requested Role</th>
                            <th class="text-center">Warehouse/Branch</th>
                            <th class="text-end" style="padding-right: 24px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingUsers as $user): ?>
                            <tr style="border-bottom: 1px solid #f1f3f9;">
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="user-avatar-circle">
                                            <?= strtoupper(substr($user['username'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark fs-6" style="margin-bottom: 2px;"><?= esc($user['username']) ?></div>
                                            <small class="text-muted" style="font-size: 0.8rem;">ID: #<?= $user['id_user'] ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <span class="text-dark" style="font-size: 0.88rem;"><i class="bi bi-envelope me-1.5 text-muted"></i><?= esc($user['email']) ?></span>
                                        <span class="text-muted" style="font-size: 0.83rem;"><i class="bi bi-phone me-1.5 text-muted"></i><?= esc($user['phone']) ?></span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $role = $user['role'];
                                    $roleClass = 'role-staff';
                                    $roleText = 'Branch Staff';
                                    if ($role === 'admin') {
                                        $roleClass = 'role-admin';
                                        $roleText = 'Area Staff';
                                    } elseif ($role === 'manager') {
                                        $roleClass = 'role-manager';
                                        $roleText = 'Manager';
                                    } elseif ($role === 'teknisi') {
                                        $roleClass = 'role-teknisi';
                                        $roleText = 'Technician';
                                    }
                                    ?>
                                    <span class="role-badge <?= $roleClass ?>"><?= $roleText ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark fw-bold border border-200" style="padding: 6px 12px; border-radius: 8px; font-size: 0.88rem;">
                                        <i class="bi bi-building me-1 text-primary"></i><?= esc($user['warehouse']) ?>
                                    </span>
                                </td>
                                <td class="text-end" style="padding-right: 24px;">
                                    <?php if (session()->get('role') === 'manager'): ?>
                                        <div class="d-inline-flex gap-2">
                                            <a href="/users/approve/<?= $user['id_user'] ?>" class="btn btn-success btn-sm rounded-pill px-3" onclick="return confirm('Are you sure you want to approve user <?= esc($user['username']) ?>?')">
                                                <i class="bi bi-check-lg me-1"></i> Approve
                                            </a>
                                            <a href="/users/reject/<?= $user['id_user'] ?>" class="btn btn-danger btn-sm rounded-pill px-3" onclick="return confirm('Are you sure you want to reject and delete user <?= esc($user['username']) ?>?')">
                                                <i class="bi bi-x-lg me-1"></i> Reject
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted fw-semibold" style="font-size: 0.85rem;"><i class="bi bi-lock-fill me-1 text-secondary"></i> View Only</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
