<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login — VISTA</title>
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
    @keyframes float1 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(-20px,20px) scale(1.05);} }
    @keyframes float2 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(20px,-15px) scale(1.08);} }

    .login-card {
        background: rgba(255,255,255,0.97);
        border-radius: 24px;
        box-shadow: 0 24px 64px rgba(0,0,0,0.35);
        width: 100%; max-width: 430px;
        overflow: hidden; position: relative; z-index: 1;
        animation: slideUp 0.5s cubic-bezier(.4,0,.2,1);
    }
    @keyframes slideUp { from{opacity:0;transform:translateY(30px);} to{opacity:1;transform:translateY(0);} }

    .card-top {
        background: linear-gradient(135deg, #1565c0, #0288d1);
        padding: 36px 36px 30px; text-align: center; position: relative; overflow: hidden;
    }
    .card-top::before {
        content: ''; position: absolute; top: -40px; right: -40px;
        width: 140px; height: 140px; border-radius: 50%; background: rgba(255,255,255,0.1);
    }
    .brand-icon {
        width: 64px; height: 64px; border-radius: 18px;
        background: rgba(255,255,255,0.2); border: 2px solid rgba(255,255,255,0.4);
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 28px; color: #fff; margin-bottom: 14px;
        position: relative; z-index: 1; backdrop-filter: blur(4px);
    }
    .card-top h2 { color:#fff; font-weight:800; font-size:1.5rem; margin:0 0 4px; position:relative; z-index:1; }
    .card-top p  { color:rgba(255,255,255,.75); font-size:.88rem; margin:0; position:relative; z-index:1; }
    .card-body-custom { padding: 30px 36px 34px; }

    .form-label { font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#666; margin-bottom:6px; }
    .form-control {
        border-radius: 12px !important; border: 2px solid #e8edf5;
        padding: 11px 16px; font-size:.95rem;
        transition: border-color .2s, box-shadow .2s; background: #f9fafc;
    }
    .form-control:focus { border-color:#1565c0; box-shadow:0 0 0 3px rgba(21,101,192,.12); background:#fff; }
    .input-group .form-control { border-right: none !important; }
    .input-group .btn-pw-toggle {
        border: 2px solid #e8edf5; border-left: none !important;
        border-radius: 0 12px 12px 0 !important; background:#f9fafc; color:#888; padding:0 14px; transition:all .2s;
    }
    .input-group .btn-pw-toggle:hover { background:#eaf1ff; color:#1565c0; border-color:#1565c0; }
    .input-group:focus-within .btn-pw-toggle { border-color:#1565c0; }

    .btn-login {
        background: linear-gradient(135deg, #1565c0, #0288d1);
        border: none; border-radius: 14px; padding: 13px;
        font-weight: 700; font-size: 1rem; color: #fff; width: 100%;
        transition: opacity .2s, transform .15s, box-shadow .2s;
        box-shadow: 0 4px 16px rgba(21,101,192,.3);
    }
    .btn-login:hover { opacity:.9; color:#fff; transform:translateY(-1px); box-shadow:0 6px 20px rgba(21,101,192,.4); }
    .btn-login:active { transform: translateY(0); }

    .divider { display:flex; align-items:center; gap:12px; color:#ccc; font-size:.82rem; margin:16px 0; }
    .divider::before, .divider::after { content:''; flex:1; height:1px; background:#eee; }
    .link-sm { color:#1565c0; text-decoration:none; font-size:.88rem; font-weight:600; transition:color .15s; }
    .link-sm:hover { color:#0288d1; text-decoration:underline; }

    /* ── CAPTCHA ── */
    .captcha-label { font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#666; margin-bottom:6px; display:block; }
    .captcha-row { display:flex; align-items:center; gap:10px; margin-bottom:8px; }
    .captcha-canvas {
        border: 2px solid #e0e7ff; border-radius: 12px;
        background: #f0f4ff; cursor: pointer; flex-shrink: 0;
        display: block;
        /* Prevent any selection or drag */
        user-select: none; -webkit-user-select: none;
        -webkit-user-drag: none; pointer-events: auto;
    }
    .captcha-canvas:hover { border-color: #1565c0; }
    .captcha-refresh-btn {
        background: none; border: 2px solid #e0e7ff; border-radius: 10px;
        color: #888; cursor: pointer; padding: 8px 11px; font-size: 16px;
        transition: all .25s; flex-shrink: 0;
    }
    .captcha-refresh-btn:hover { background: #eaf1ff; color: #1565c0; border-color: #1565c0; transform: rotate(180deg); }
    .captcha-input {
        letter-spacing: 5px; font-weight: 800; font-size: 1.1rem;
        text-align: center; text-transform: uppercase;
        border-radius: 12px !important; border: 2px solid #e8edf5;
        padding: 11px 16px; background: #f9fafc;
        transition: border-color .2s, box-shadow .2s;
    }
    .captcha-input:focus { border-color:#1565c0; box-shadow:0 0 0 3px rgba(21,101,192,.12); background:#fff; outline:none; }
    .captcha-hint { font-size:.73rem; color:#aaa; margin-top:2px; }
    </style>
</head>
<body>
    <div class="login-card shadow-lg">
        <div class="card-top">
            <div class="brand-icon"><i class="bi bi-boxes"></i></div>
            <h2>VISTA</h2>
            <p>Visual Information for Tracking Assets</p>
        </div>

        <div class="card-body-custom">
            <?php if (!empty($public_alerts)): ?>
                <div class="alert alert-warning border-0 rounded-3 mb-3 p-2" style="font-size:0.83rem; background: #fff3e0; color: #e65100; border-left: 4px solid #ef6c00 !important;">
                    <div class="d-flex align-items-center gap-2 mb-1 fw-bold">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>SYSTEM WARNING:</span>
                    </div>
                    <marquee scrollamount="3" class="fw-semibold">
                        <?= implode(' &nbsp;•&nbsp; ', $public_alerts) ?>
                    </marquee>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger rounded-3 mb-3 py-2 px-3" style="font-size:.88rem;">
                    <i class="bi bi-exclamation-circle me-1"></i><?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success rounded-3 mb-3 py-2 px-3" style="font-size:.88rem;">
                    <i class="bi bi-check-circle me-1"></i><?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <form action="/login" method="post" novalidate id="loginForm">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="username" class="form-label">Username or Email</label>
                    <input type="text" name="username" id="username" class="form-control"
                        value="<?= old('username') ?>" placeholder="Enter username or email"
                        required autocomplete="username" />
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Enter password" required autocomplete="current-password" />
                        <button class="btn btn-pw-toggle" type="button" id="togglePw">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- CAPTCHA -->
                <div class="mb-4">
                    <span class="captcha-label">Security Code</span>
                    <div class="captcha-row">
                        <canvas id="captchaCanvas" class="captcha-canvas" width="160" height="52"
                            title="Click to refresh" tabindex="-1"
                            oncontextmenu="return false;"
                            ondragstart="return false;"
                            onselectstart="return false;"></canvas>
                        <button type="button" class="captcha-refresh-btn" id="refreshBtn" title="New code">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                    </div>
                    <input type="text" name="captcha" id="captchaField" class="captcha-input form-control"
                        placeholder="Type code above" maxlength="5"
                        autocomplete="off" spellcheck="false" required
                        onpaste="return false;" oncopy="return false;"
                        oncut="return false;" />
                    <p class="captcha-hint"><i class="bi bi-info-circle me-1"></i>Click the image or the <i class="bi bi-arrow-clockwise"></i> icon for a new code. Case-insensitive.</p>
                </div>

                <button type="submit" class="btn btn-login mb-2">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>
            </form>

            <div class="text-center mt-2">
                <a href="/forgot-password" class="link-sm">
                    <i class="bi bi-key me-1"></i>Forgot password?
                </a>
            </div>
            <div class="divider">or</div>
            <div class="text-center" style="font-size:.88rem; color:#888;">
                Don't have an account?
                <a href="/register" class="link-sm ms-1">Register here</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // ── Password toggle ──────────────────────────────
    document.getElementById('togglePw').addEventListener('click', function() {
        const inp = document.getElementById('password');
        const isPass = inp.type === 'password';
        inp.type = isPass ? 'text' : 'password';
        this.innerHTML = isPass ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });

    // ── Canvas CAPTCHA ───────────────────────────────
    const canvas  = document.getElementById('captchaCanvas');
    const ctx     = canvas.getContext('2d');
    const field   = document.getElementById('captchaField');

    // Force uppercase typing only
    field.addEventListener('input', () => { field.value = field.value.toUpperCase(); });

    function drawCaptcha(code) {
        const W = canvas.width, H = canvas.height;
        ctx.clearRect(0, 0, W, H);

        // ── Background ──
        const grad = ctx.createLinearGradient(0, 0, W, H);
        grad.addColorStop(0, '#eef3ff');
        grad.addColorStop(1, '#e0eaff');
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, W, H);

        // ── Noise grid ──
        ctx.strokeStyle = 'rgba(150,170,220,0.18)';
        ctx.lineWidth = 1;
        for (let x = 0; x < W; x += 14) {
            ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, H); ctx.stroke();
        }
        for (let y = 0; y < H; y += 14) {
            ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(W, y); ctx.stroke();
        }

        // ── Random noise lines ──
        for (let i = 0; i < 6; i++) {
            ctx.beginPath();
            ctx.moveTo(rnd(0, W), rnd(0, H));
            ctx.lineTo(rnd(0, W), rnd(0, H));
            ctx.strokeStyle = `hsla(${rnd(200,240)},60%,60%,${(rnd(15,35)/100).toFixed(2)})`;
            ctx.lineWidth = rnd(1, 2);
            ctx.stroke();
        }

        // ── Draw each character individually with rotation & color variation ──
        const charW = (W - 20) / code.length;
        for (let i = 0; i < code.length; i++) {
            ctx.save();
            const cx = 14 + i * charW + charW / 2;
            const cy = H / 2 + 2;
            ctx.translate(cx, cy);
            ctx.rotate((rnd(-22, 22)) * Math.PI / 180);

            // Shadow for depth
            ctx.shadowColor = 'rgba(21,101,192,0.15)';
            ctx.shadowBlur = 3;
            ctx.shadowOffsetY = 2;

            const size = rnd(22, 28);
            ctx.font = `900 ${size}px 'Arial Black', Arial, sans-serif`;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            // Alternate hues: blue/indigo palette
            const hue = i % 2 === 0 ? rnd(210, 240) : rnd(180, 210);
            ctx.fillStyle = `hsl(${hue}, ${rnd(55, 75)}%, ${rnd(25, 40)}%)`;

            ctx.fillText(code[i], 0, 0);
            ctx.restore();
        }

        // ── Dots (noise) ──
        for (let i = 0; i < 40; i++) {
            ctx.beginPath();
            ctx.arc(rnd(0, W), rnd(0, H), rnd(1, 2), 0, 2 * Math.PI);
            ctx.fillStyle = `rgba(100,130,200,${(rnd(10, 30) / 100).toFixed(2)})`;
            ctx.fill();
        }
    }

    function rnd(min, max) {
        return Math.floor(Math.random() * (max - min + 1)) + min;
    }

    function loadCaptcha() {
        field.value = '';
        fetch('/captcha?' + Date.now())
            .then(r => r.json())
            .then(data => {
                drawCaptcha(data.code);
            })
            .catch(() => {
                // Fallback: draw placeholder
                ctx.fillStyle = '#eee';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = '#999';
                ctx.font = '14px Arial';
                ctx.textAlign = 'center';
                ctx.fillText('Click to refresh', canvas.width / 2, canvas.height / 2);
            });
    }

    // Load on page ready
    loadCaptcha();

    // Refresh triggers
    document.getElementById('refreshBtn').addEventListener('click', loadCaptcha);
    canvas.addEventListener('click', loadCaptcha);

    // ── Prevent canvas content selection/screenshot tricks ──
    canvas.addEventListener('mousedown', e => e.preventDefault());

    // ── Auto-uppercase captcha field ──
    field.addEventListener('keyup', () => { field.value = field.value.toUpperCase(); });
    </script>
</body>
</html>
