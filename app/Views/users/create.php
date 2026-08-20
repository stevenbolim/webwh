<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
.au-hero {
    background: linear-gradient(135deg, #1a237e 0%, #1565c0 60%, #0288d1 100%);
    border-radius: 18px 18px 0 0;
    padding: 34px 30px 50px;
    position: relative;
    overflow: hidden;
    text-align: center;
}
.au-hero::before {
    content: '';
    position: absolute;
    top: -50px; right: -50px;
    width: 180px; height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,0.07);
}
.au-hero::after {
    content: '';
    position: absolute;
    bottom: -35px; left: -35px;
    width: 130px; height: 130px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
}
.au-icon {
    width: 80px; height: 80px;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
    border: 4px solid rgba(255,255,255,0.7);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 38px; color: #fff;
    margin-bottom: 12px;
    position: relative; z-index: 1;
}
.au-body {
    background: #fff;
    border-radius: 0 0 18px 18px;
    padding: 28px 30px 30px;
}
.form-label {
    font-size: 0.81rem;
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

            <div class="shadow-lg rounded-3 overflow-hidden mb-4">
                <!-- Hero -->
                <div class="au-hero">
                    <div class="au-icon">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <h4 class="text-white fw-bold mb-1 position-relative" style="z-index:1;">Add New User</h4>
                    <p class="text-white-50 small mb-0 position-relative" style="z-index:1;">Fill in the details to create a new account</p>
                </div>

                <!-- Form Body -->
                <div class="au-body">
                    <form action="/users/store" method="post" novalidate>
                        <?= csrf_field() ?>

                        <div class="sec-title">Account Details</div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" name="username" id="username" class="form-control" required
                                    placeholder="Enter username"
                                    value="<?= set_value('username') ?>" />
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control" required
                                    placeholder="Enter email address"
                                    value="<?= set_value('email') ?>" />
                            </div>
                            <div class="col-12">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" name="phone" id="phone" class="form-control" required
                                    placeholder="e.g. 08123456789"
                                    value="<?= set_value('phone') ?>" />
                            </div>
                            <div class="col-12">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control" required
                                        placeholder="Min. 6 characters" style="border-top-right-radius: 0px !important; border-bottom-right-radius: 0px !important;" />
                                    <button class="btn btn-outline-secondary btn-pw-toggle" type="button" id="togglePasswordCreate" style="border-top-right-radius: 10px !important; border-bottom-right-radius: 10px !important; border-color: #e0e0e0; background: #f9fafc; color: #888;">
                                        <i class="bi bi-eye" id="togglePasswordIconCreate"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="role" class="form-label">Role</label>
                                <select name="role" id="role" class="form-select" required>
                                    <option value="">-- Select Role --</option>
                                    <option value="admin" <?= set_select('role', 'admin') ?>>Area Staff</option>
                                    <option value="staff" <?= set_select('role', 'staff') ?>>Branch Staff</option>
                                    <option value="manager" <?= set_select('role', 'manager') ?>>Manager</option>
                                    <option value="teknisi" <?= set_select('role', 'teknisi') ?>>Technician</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="warehouse" class="form-label">Warehouse</label>
                                <select name="warehouse" id="warehouse" class="form-select" required>
                                    <option value="">-- Select --</option>
                                    <?php
                                    $warehouses = ['AREA', 'JTN', 'RMG', 'PGG', 'PGB', 'KRG', 'PSR', 'CWA', 'KLD', 'PDK', 'GAN'];
                                    foreach ($warehouses as $wh) : ?>
                                        <option value="<?= $wh ?>" <?= set_select('warehouse', $wh) ?>><?= $wh ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row g-2 mt-3">
                            <div class="col-8">
                                <button type="submit" class="btn btn-save">
                                    <i class="bi bi-person-plus me-2"></i>Add User
                                </button>
                            </div>
                            <div class="col-4">
                                <a href="/users" class="btn btn-outline-secondary btn-cancel text-center d-block">
                                    Cancel
                                </a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.getElementById('togglePasswordCreate')?.addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const icon = document.getElementById('togglePasswordIconCreate');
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
