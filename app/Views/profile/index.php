<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
.profile-hero {
    background: linear-gradient(135deg, #1a237e 0%, #1565c0 60%, #0288d1 100%);
    border-radius: 18px 18px 0 0;
    padding: 40px 30px 60px;
    position: relative;
    overflow: hidden;
}
.profile-hero::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 220px; height: 220px;
    border-radius: 50%;
    background: rgba(255,255,255,0.07);
}
.profile-hero::after {
    content: '';
    position: absolute;
    bottom: -40px; left: -40px;
    width: 160px; height: 160px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
}
.photo-wrapper {
    position: relative;
    display: inline-block;
    cursor: pointer;
}
.photo-circle {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #fff;
    box-shadow: 0 8px 30px rgba(0,0,0,0.25);
    display: block;
    transition: filter 0.2s;
}
.photo-placeholder {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
    border: 4px solid #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 60px;
    color: #fff;
    box-shadow: 0 8px 30px rgba(0,0,0,0.25);
    transition: background 0.2s;
}
.photo-overlay {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: rgba(0,0,0,0.45);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    color: #fff;
    opacity: 0;
    transition: opacity 0.22s;
    font-size: 13px;
    font-weight: 600;
    gap: 4px;
}
.photo-overlay i { font-size: 26px; }
.photo-wrapper:hover .photo-overlay { opacity: 1; }
.photo-wrapper:hover .photo-circle { filter: brightness(0.7); }
.photo-wrapper:hover .photo-placeholder { background: rgba(255,255,255,0.05); }
.profile-body {
    background: #fff;
    border-radius: 0 0 18px 18px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.10);
    padding: 30px;
}
.info-row {
    display: flex;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #f0f0f0;
}
.info-row:last-child { border-bottom: none; }
.info-label {
    width: 130px;
    font-weight: 600;
    color: #555;
    font-size: 0.88rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    flex-shrink: 0;
}
.info-value {
    color: #222;
    font-size: 0.97rem;
}
.badge-role {
    display: inline-block;
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}
.badge-admin { background: #e3f0ff; color: #1565c0; }
.badge-staff { background: #e8f5e9; color: #2e7d32; }
.badge-area  { display:inline-block; padding:3px 12px; border-radius:20px; font-size:0.8rem; font-weight:700; letter-spacing:.05em; text-transform:uppercase; background:#fff3e0; color:#e65100; border:1.5px solid #ffcc80; }
.badge-wh    { display:inline-block; padding:3px 12px; border-radius:20px; font-size:0.8rem; font-weight:700; letter-spacing:.05em; text-transform:uppercase; background:#e3f0ff; color:#1565c0; border:1.5px solid #90caf9; }
.section-title {
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #888;
    margin-bottom: 16px;
    padding-bottom: 6px;
    border-bottom: 2px solid #f0f0f0;
}
.pw-input { border-radius: 10px !important; }
</style>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Profile Card -->
            <div class="rounded-3 overflow-hidden shadow-lg mb-4">

                <!-- Hero / Photo Section -->
                <div class="profile-hero text-center">
                    <form id="photoForm" action="/profile/updatePhoto" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <label for="photoInput" class="photo-wrapper mb-3" title="Click to change photo">
                            <?php if (!empty($user['photo'])): ?>
                                <img id="photoPreview" src="/uploads/<?= esc($user['photo']) ?>" alt="Profile Photo" class="photo-circle">
                            <?php else: ?>
                                <div id="photoPlaceholder" class="photo-placeholder">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <img id="photoPreview" src="" alt="Profile Photo" class="photo-circle" style="display:none;">
                            <?php endif; ?>
                            <div class="photo-overlay">
                                <i class="bi bi-camera-fill"></i>
                                <span>Change Photo</span>
                            </div>
                        </label>
                        <input type="file" id="photoInput" name="photo" accept="image/*" style="display:none;">
                    </form>

                    <h4 class="text-white fw-bold mb-0 position-relative" style="z-index:1;">
                        <?= esc($user['username']) ?>
                    </h4>
                    <div class="text-white-50 small position-relative" style="z-index:1;">
                        <?= esc($user['email']) ?>
                    </div>
                </div>

                <!-- Info Section -->
                <div class="profile-body">
                    <div class="section-title">Account Details</div>

                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-person me-1"></i> Username</span>
                        <span class="info-value"><?= esc($user['username']) ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-envelope me-1"></i> Email</span>
                        <span class="info-value"><?= esc($user['email']) ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-telephone me-1"></i> Phone</span>
                        <span class="info-value"><?= esc($user['phone'] ?? '-') ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-shield me-1"></i> Role</span>
                        <span class="info-value">
                            <span class="badge-role <?= $user['role'] === 'admin' ? 'badge-admin' : 'badge-staff' ?>">
                                <?= ucfirst(esc($user['role'])) ?>
                            </span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="bi bi-building me-1"></i> Warehouse</span>
                        <span class="info-value">
                            <?php $wh = $user['warehouse'] ?? '-'; ?>
                            <span class="<?= strtoupper($wh) === 'AREA' ? 'badge-area' : 'badge-wh' ?>"><?= esc($wh) ?></span>
                        </span>
                    </div>
                    <div class="mt-4">
                        <a href="/profile/print-id-card" target="_blank" class="btn btn-danger w-100 fw-bold rounded-3" style="background: linear-gradient(135deg, #d32f2f 0%, #b71c1c 100%); border: none; box-shadow: 0 4px 15px rgba(211, 47, 47, 0.25); padding: 10px 0;">
                            <i class="bi bi-person-badge-fill me-2"></i>Cetak ID Card Karyawan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Change Password Card -->
            <div class="card border-0 shadow rounded-3">
                <div class="card-body p-4">
                    <div class="section-title">Change Password</div>
                    <form action="/profile/updatePassword" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="current_password" class="form-label small fw-semibold">Current Password</label>
                            <input type="password" class="form-control pw-input" id="current_password" name="current_password" required placeholder="Enter current password">
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label small fw-semibold">New Password</label>
                            <input type="password" class="form-control pw-input" id="new_password" name="new_password" required minlength="6" placeholder="Min. 6 characters">
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label small fw-semibold">Confirm New Password</label>
                            <input type="password" class="form-control pw-input" id="confirm_password" name="confirm_password" required minlength="6" placeholder="Repeat new password">
                        </div>
                        <button type="submit" class="btn btn-warning w-100 fw-bold rounded-3">
                            <i class="bi bi-lock-fill me-2"></i>Update Password
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-3 text-center">
                <a href="/dashboard" class="btn btn-outline-secondary btn-sm rounded-pill px-4">
                    <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('photoInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    // Show live preview
    const reader = new FileReader();
    reader.onload = function (e) {
        const preview = document.getElementById('photoPreview');
        const placeholder = document.getElementById('photoPlaceholder');
        preview.src = e.target.result;
        preview.style.display = 'block';
        if (placeholder) placeholder.style.display = 'none';
    };
    reader.readAsDataURL(file);

    // Auto-submit form after 300ms (short delay for preview)
    setTimeout(() => {
        document.getElementById('photoForm').submit();
    }, 350);
});
</script>

<?= $this->endSection() ?>
