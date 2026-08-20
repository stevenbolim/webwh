<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Reset Password — VISTA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
    * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
    body {
        min-height: 100vh;
        background: linear-gradient(135deg, #0f1c2e 0%, #1565c0 50%, #0288d1 100%);
        display: flex; align-items: center; justify-content: center;
        position: relative; overflow: hidden;
    }
    body::before { content:''; position:fixed; top:-120px; right:-120px; width:400px; height:400px; border-radius:50%; background:rgba(255,255,255,.05); animation:float1 8s ease-in-out infinite; }
    body::after  { content:''; position:fixed; bottom:-100px; left:-100px; width:320px; height:320px; border-radius:50%; background:rgba(255,255,255,.04); animation:float2 10s ease-in-out infinite; }
    @keyframes float1 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(-20px,20px) scale(1.05);} }
    @keyframes float2 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(20px,-15px) scale(1.08);} }
    .login-card { background:rgba(255,255,255,.97); border-radius:24px; box-shadow:0 24px 64px rgba(0,0,0,.35); width:100%; max-width:420px; overflow:hidden; position:relative; z-index:1; animation:slideUp .5s cubic-bezier(.4,0,.2,1); }
    @keyframes slideUp { from{opacity:0;transform:translateY(30px);} to{opacity:1;transform:translateY(0);} }
    .card-top { background:linear-gradient(135deg,#1565c0,#0288d1); padding:36px 36px 30px; text-align:center; position:relative; overflow:hidden; }
    .card-top::before { content:''; position:absolute; top:-40px; right:-40px; width:140px; height:140px; border-radius:50%; background:rgba(255,255,255,.1); }
    .brand-icon { width:64px; height:64px; border-radius:18px; background:rgba(255,255,255,.2); border:2px solid rgba(255,255,255,.4); display:inline-flex; align-items:center; justify-content:center; font-size:28px; color:#fff; margin-bottom:14px; position:relative; z-index:1; backdrop-filter:blur(4px); }
    .card-top h2 { color:#fff; font-weight:800; font-size:1.5rem; margin:0 0 4px; position:relative; z-index:1; }
    .card-top p  { color:rgba(255,255,255,.75); font-size:.88rem; margin:0; position:relative; z-index:1; }
    .card-body-custom { padding: 32px 36px 36px; }
    .form-label { font-size:.8rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#666; margin-bottom:6px; }
    .form-control { border-radius:12px !important; border:2px solid #e8edf5; padding:11px 16px; font-size:.92rem; font-weight:500; color:#333; background:#f8faff; transition:all .2s; }
    .form-control:focus { border-color:#1565c0 !important; background:#fff; box-shadow:0 0 0 4px rgba(21,101,192,.15) !important; outline:none; }
    .input-group .form-control { border-right: none !important; }
    .input-group .btn-pw-toggle {
        border: 2px solid #e8edf5; border-left: none !important;
        border-radius: 0 12px 12px 0 !important; background:#f9fafc; color:#888; padding:0 14px; transition:all .2s;
    }
    .input-group .btn-pw-toggle:hover { background:#eaf1ff; color:#1565c0; border-color:#1565c0; }
    .btn-submit { background:linear-gradient(135deg,#1565c0,#0288d1); border:none; border-radius:12px; color:#fff; padding:12px; font-size:.95rem; font-weight:700; transition:all .2s; box-shadow:0 4px 12px rgba(21,101,192,.25); width:100%; }
    .btn-submit:hover { transform:translateY(-2px); box-shadow:0 6px 18px rgba(21,101,192,.4); color:#fff; }
    .step-indicator { display:flex; align-items:center; justify-content:center; gap:8px; margin-bottom:20px; }
    .step-dot { width:10px; height:10px; border-radius:50%; background:#e8edf5; transition:background .3s; }
    .step-dot.done { background:#0288d1; }
    .step-dot.active { background:#1565c0; width:28px; border-radius:5px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="card-top">
            <div class="brand-icon"><i class="bi bi-shield-check"></i></div>
            <h2>New Password</h2>
            <p>Enter your new password below</p>
        </div>

        <div class="card-body-custom">
            <div class="step-indicator mb-4">
                <div class="step-dot done"></div>
                <div class="step-dot done"></div>
                <div class="step-dot active"></div>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 rounded-3 mb-4" style="font-size:.88rem;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div><?= session()->getFlashdata('error') ?></div>
                </div>
            <?php endif; ?>

            <form action="/reset-password" method="post" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= esc($token) ?>">

                <div class="mb-4">
                    <label for="password" class="form-label">New Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-2 border-end-0" style="border-color:#e8edf5; border-radius:12px 0 0 12px;">
                            <i class="bi bi-lock text-muted"></i>
                        </span>
                        <input type="password" name="password" id="password" class="form-control border-start-0"
                            placeholder="At least 6 characters" required autocomplete="new-password" />
                        <button class="btn btn-pw-toggle" type="button" id="togglePw">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-submit">
                        <i class="bi bi-check-circle me-2"></i>Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.getElementById('togglePw').addEventListener('click', function() {
        const inp = document.getElementById('password');
        const isPass = inp.type === 'password';
        inp.type = isPass ? 'text' : 'password';
        this.innerHTML = isPass ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
    </script>
</body>
</html>
