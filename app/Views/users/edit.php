<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
.eu-hero {
    background: linear-gradient(135deg, #1a237e 0%, #1565c0 60%, #0288d1 100%);
    border-radius: 18px 18px 0 0;
    padding: 36px 30px 56px;
    position: relative;
    overflow: hidden;
}
.eu-hero::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 200px; height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,0.07);
}
.eu-hero::after {
    content: '';
    position: absolute;
    bottom: -40px; left: -40px;
    width: 150px; height: 150px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
}
.photo-wrapper {
    position: relative;
    display: inline-block;
    cursor: pointer;
}
.photo-circle {
    width: 120px; height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #fff;
    box-shadow: 0 8px 30px rgba(0,0,0,0.25);
    display: block;
    transition: filter 0.2s;
}
.photo-placeholder {
    width: 120px; height: 120px;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
    border: 4px solid #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 54px; color: #fff;
    box-shadow: 0 8px 30px rgba(0,0,0,0.25);
    transition: background 0.2s;
}
.photo-overlay {
    position: absolute; inset: 0;
    border-radius: 50%;
    background: rgba(0,0,0,0.45);
    display: flex; align-items: center; justify-content: center;
    flex-direction: column; color: #fff;
    opacity: 0; transition: opacity 0.2s;
    font-size: 12px; font-weight: 600; gap: 4px;
}
.photo-overlay i { font-size: 24px; }
.photo-wrapper:hover .photo-overlay { opacity: 1; }
.photo-wrapper:hover .photo-circle { filter: brightness(0.7); }
.photo-wrapper:hover .photo-placeholder { background: rgba(255,255,255,0.05); }
.eu-body {
    background: #fff;
    border-radius: 0 0 18px 18px;
    padding: 28px 30px 30px;
}
.form-label {
    font-size: 0.82rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #666;
    margin-bottom: 5px;
}
.form-control, .form-select {
    border-radius: 10px !important;
    border-color: #e0e0e0;
    font-size: 0.95rem;
    padding: 9px 14px;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.form-control:focus, .form-select:focus {
    border-color: #1565c0;
    box-shadow: 0 0 0 3px rgba(21,101,192,0.12);
}
.sec-title {
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #999;
    margin-bottom: 18px;
    padding-bottom: 8px;
    border-bottom: 2px solid #f3f3f3;
}
.btn-save {
    background: linear-gradient(135deg, #1565c0, #0288d1);
    border: none;
    border-radius: 12px;
    padding: 11px 0;
    font-weight: 700;
    font-size: 0.97rem;
    letter-spacing: 0.03em;
    color: #fff;
    width: 100%;
    transition: opacity 0.2s, transform 0.15s;
}
.btn-save:hover { opacity: 0.88; transform: translateY(-1px); color: #fff; }
.btn-cancel {
    border-radius: 12px;
    padding: 11px 0;
    width: 100%;
    font-weight: 600;
}
</style>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <?php if (isset($validation)) : ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $validation->listErrors() ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="/users/update/<?= $user['id_user'] ?>" method="post" enctype="multipart/form-data" novalidate id="editUserForm">
                <?= csrf_field() ?>

                <div class="shadow-lg rounded-3 overflow-hidden mb-4">
                    <!-- Hero / Photo -->
                    <div class="eu-hero text-center">
                        <label for="photoInput" class="photo-wrapper mb-3" title="Click to change photo">
                            <?php if (!empty($user['photo'])): ?>
                                <img id="photoPreview" src="/uploads/<?= esc($user['photo']) ?>" alt="Photo" class="photo-circle">
                            <?php else: ?>
                                <div id="photoPlaceholder" class="photo-placeholder">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <img id="photoPreview" src="" alt="Photo" class="photo-circle" style="display:none;">
                            <?php endif; ?>
                            <div class="photo-overlay">
                                <i class="bi bi-camera-fill"></i>
                                <span>Change Photo</span>
                            </div>
                        </label>
                        <input type="file" id="photoInput" name="photo" accept="image/*" style="display:none;">
                        <h5 class="text-white fw-bold mb-0 position-relative" style="z-index:1;"><?= esc($user['username']) ?></h5>
                        <div class="text-white-50 small position-relative" style="z-index:1;"><?= esc($user['email']) ?></div>
                    </div>

                    <!-- Form Body -->
                    <div class="eu-body">
                        <div class="sec-title">Edit User Details</div>

                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" name="username" id="username" class="form-control" required
                                    value="<?= set_value('username', $user['username']) ?>" />
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control" required
                                    value="<?= set_value('email', $user['email']) ?>" />
                            </div>
                            <div class="col-12">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" name="phone" id="phone" class="form-control" required
                                    value="<?= set_value('phone', $user['phone']) ?>" />
                            </div>
                            <div class="col-md-6">
                                <label for="role" class="form-label">Role</label>
                                <select name="role" id="role" class="form-select" required>
                                    <option value="">-- Select Role --</option>
                                    <option value="admin" <?= set_select('role', 'admin', $user['role'] == 'admin') ?>>Area Staff</option>
                                    <option value="staff" <?= set_select('role', 'staff', $user['role'] == 'staff') ?>>Branch Staff</option>
                                    <option value="manager" <?= set_select('role', 'manager', $user['role'] == 'manager') ?>>Manager</option>
                                    <option value="teknisi" <?= set_select('role', 'teknisi', $user['role'] == 'teknisi') ?>>Technician</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="warehouse" class="form-label">Warehouse</label>
                                <?php $currentWarehouse = isset($user['warehouse']) ? trim($user['warehouse']) : ''; ?>
                                <select name="warehouse" id="warehouse" class="form-select" required>
                                    <option value="">-- Select --</option>
                                    <?php
                                    $warehouses = ['AREA', 'JTN', 'RMG', 'PGG', 'PGB', 'KRG', 'PSR', 'CWA', 'KLD', 'PDK', 'GAN'];
                                    foreach ($warehouses as $wh):
                                        $selected = ($currentWarehouse === $wh) ? 'selected' : '';
                                    ?>
                                        <option value="<?= $wh ?>" <?= $selected ?>><?= $wh ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="password" class="form-label">Password (leave blank if unchanged)</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control"
                                        placeholder="Enter new password (optional)" style="border-top-right-radius: 0px !important; border-bottom-right-radius: 0px !important;" />
                                    <button class="btn btn-outline-secondary btn-pw-toggle" type="button" id="togglePasswordEdit" style="border-top-right-radius: 10px !important; border-bottom-right-radius: 10px !important; border-color: #e0e0e0; background: #f9fafc; color: #888;">
                                        <i class="bi bi-eye" id="togglePasswordIconEdit"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2 mt-2">
                            <div class="col-8">
                                <button type="submit" class="btn btn-save">
                                    <i class="bi bi-check-circle me-2"></i>Save Changes
                                </button>
                            </div>
                            <div class="col-4">
                                <a href="/users" class="btn btn-outline-secondary btn-cancel text-center d-block">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
document.getElementById('photoInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (e) {
        const preview = document.getElementById('photoPreview');
        const placeholder = document.getElementById('photoPlaceholder');
        preview.src = e.target.result;
        preview.style.display = 'block';
        if (placeholder) placeholder.style.display = 'none';
    };
    reader.readAsDataURL(file);
});

document.getElementById('togglePasswordEdit')?.addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const icon = document.getElementById('togglePasswordIconEdit');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
});
</script>

<?= $this->endSection() ?>
