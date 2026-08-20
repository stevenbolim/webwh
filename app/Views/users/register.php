<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register — VISTA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
    * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
    body {
        min-height: 100vh;
        background: linear-gradient(135deg, #0f1c2e 0%, #1565c0 50%, #0288d1 100%);
        display: flex; align-items: center; justify-content: center;
        position: relative; overflow: hidden; padding: 40px 15px;
    }
    body::before {
        content: ''; position: fixed; top: -120px; right: -120px;
        width: 400px; height: 400px; border-radius: 50%;
        background: rgba(255,255,255,0.05); animation: float1 8s ease-in-out infinite;
    }
    body::after {
        content: ''; position: fixed; bottom: -100px; left: -100px;
        width: 320px; height: 320px; border-radius: 50%;
        background: rgba(255,255,255,0.04); animation: float2 10s ease-in-out infinite;
    }
    @keyframes float1 { 0%, 100% { transform: translate(0,0) scale(1); } 50% { transform: translate(-20px, 20px) scale(1.05); } }
    @keyframes float2 { 0%, 100% { transform: translate(0,0) scale(1); } 50% { transform: translate(20px, -15px) scale(1.08); } }
    
    .login-card {
        background: rgba(255,255,255,0.97); border-radius: 24px;
        box-shadow: 0 24px 64px rgba(0,0,0,0.35);
        width: 100%; max-width: 500px; padding: 0; overflow: hidden;
        position: relative; z-index: 1; animation: slideUp 0.5s cubic-bezier(.4,0,.2,1);
    }
    @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    
    .card-top {
        background: linear-gradient(135deg, #1565c0, #0288d1);
        padding: 36px 36px 30px; text-align: center; position: relative; overflow: hidden;
    }
    .card-top::before {
        content: ''; position: absolute; top: -40px; right: -40px;
        width: 140px; height: 140px; border-radius: 50%; background: rgba(255,255,255,0.1);
    }
    .brand-icon {
        width: 64px; height: 64px; border-radius: 18px; background: rgba(255,255,255,0.2);
        border: 2px solid rgba(255,255,255,0.4); display: inline-flex; align-items: center; justify-content: center;
        font-size: 28px; color: #fff; margin-bottom: 14px; position: relative; z-index: 1; backdrop-filter: blur(4px);
    }
    .card-top h2 { color: #fff; font-weight: 800; font-size: 1.5rem; margin: 0 0 4px; position: relative; z-index: 1; }
    .card-top p { color: rgba(255,255,255,0.75); font-size: 0.88rem; margin: 0; position: relative; z-index: 1; }
    
    .card-body-custom { padding: 32px 36px 36px; }
    .form-label { font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #666; margin-bottom: 6px; }
    .form-control, .form-select {
        border-radius: 12px !important; border: 2px solid #e8edf5; padding: 11px 16px;
        font-size: 0.95rem; transition: border-color 0.2s, box-shadow 0.2s; background: #f9fafc;
    }
    .form-control:focus, .form-select:focus { border-color: #1565c0; box-shadow: 0 0 0 3px rgba(21,101,192,0.12); background: #fff; }
    .input-group .form-control { border-right: none !important; }
    .input-group .btn-pw-toggle {
        border: 2px solid #e8edf5; border-left: none !important; border-radius: 0 12px 12px 0 !important;
        background: #f9fafc; color: #888; padding: 0 14px; transition: all 0.2s;
    }
    .input-group .btn-pw-toggle:hover { background: #eaf1ff; color: #1565c0; border-color: #1565c0; }
    .input-group:focus-within .btn-pw-toggle { border-color: #1565c0; }
    
    .btn-login {
        background: linear-gradient(135deg, #1565c0, #0288d1); border: none; border-radius: 14px;
        padding: 13px; font-weight: 700; font-size: 1rem; color: #fff; width: 100%;
        transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s; box-shadow: 0 4px 16px rgba(21,101,192,0.3);
    }
    .btn-login:hover { opacity: 0.9; color: #fff; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(21,101,192,0.4); }
    .btn-login:active { transform: translateY(0); }
    
    .divider { display: flex; align-items: center; gap: 12px; color: #ccc; font-size: 0.82rem; margin: 18px 0; }
    .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #eee; }
    .link-sm { color: #1565c0; text-decoration: none; font-size: 0.88rem; font-weight: 600; transition: color 0.15s; }
    .link-sm:hover { color: #0288d1; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-card shadow-lg">
        <div class="card-top">
            <div class="brand-icon">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <h2>Create Account</h2>
            <p>Join VISTA to manage your assets efficiently</p>
        </div>

        <div class="card-body-custom">
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger rounded-3 mb-4 py-2 px-3" style="font-size:0.88rem;">
                    <ul class="mb-0 ps-3">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/register" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" id="username"
                            value="<?= old('username') ?>" placeholder="Username" required />
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone" id="phone"
                            value="<?= old('phone') ?>" placeholder="Phone number" required />
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" name="email" id="email"
                        value="<?= old('email') ?>" placeholder="steven@example.com" required />
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" name="password" id="password" placeholder="Create a password" required />
                        <button class="btn btn-pw-toggle" type="button" id="togglePasswordRegister">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="role" class="form-label">Role</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="">Select Role</option>
                            <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>Area Staff</option>
                            <option value="staff" <?= old('role') === 'staff' ? 'selected' : '' ?>>Branch Staff</option>
                            <option value="manager" <?= old('role') === 'manager' ? 'selected' : '' ?>>Manager</option>
                            <option value="teknisi" <?= old('role') === 'teknisi' ? 'selected' : '' ?>>Technician</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="warehouse" class="form-label">Warehouse</label>
                        <select name="warehouse" id="warehouse" class="form-select" required>
                            <option value="">Select Warehouse</option>
                            <?php
                            $warehouses = ['AREA', 'JTN', 'RMG', 'PGG', 'PGB', 'KRG', 'PSR', 'CWA', 'KLD', 'PDK', 'GAN'];
                            foreach ($warehouses as $wh): ?>
                                <option value="<?= $wh ?>" <?= old('warehouse') === $wh ? 'selected' : '' ?>><?= $wh ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-login mb-2">
                    <i class="bi bi-person-plus me-2"></i>Sign Up
                </button>
            </form>

            <div class="divider">or</div>

            <div class="text-center" style="font-size:0.88rem; color:#888;">
                Already have an account? <a href="/login" class="link-sm ms-1">Login here</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            const btn = document.getElementById('togglePasswordRegister');
            const input = document.getElementById('password');
            if (!btn || !input) return;
            btn.addEventListener('click', function() {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                btn.innerHTML = isPassword ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
            });
        })();
    </script>
</body>
</html>
