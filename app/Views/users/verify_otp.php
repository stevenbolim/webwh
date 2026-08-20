<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Verify OTP — VISTA</title>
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
    .login-card { background:rgba(255,255,255,.97); border-radius:24px; box-shadow:0 24px 64px rgba(0,0,0,.35); width:100%; max-width:440px; overflow:hidden; position:relative; z-index:1; animation:slideUp .5s cubic-bezier(.4,0,.2,1); }
    @keyframes slideUp { from{opacity:0;transform:translateY(30px);} to{opacity:1;transform:translateY(0);} }
    .card-top { background:linear-gradient(135deg,#1565c0,#0288d1); padding:36px 36px 30px; text-align:center; position:relative; overflow:hidden; }
    .card-top::before { content:''; position:absolute; top:-40px; right:-40px; width:140px; height:140px; border-radius:50%; background:rgba(255,255,255,.1); }
    .brand-icon { width:64px; height:64px; border-radius:18px; background:rgba(255,255,255,.2); border:2px solid rgba(255,255,255,.4); display:inline-flex; align-items:center; justify-content:center; font-size:28px; color:#fff; margin-bottom:14px; position:relative; z-index:1; backdrop-filter:blur(4px); }
    .card-top h2 { color:#fff; font-weight:800; font-size:1.5rem; margin:0 0 4px; position:relative; z-index:1; }
    .card-top p  { color:rgba(255,255,255,.75); font-size:.88rem; margin:0; position:relative; z-index:1; }
    .card-body-custom { padding: 32px 36px 36px; }
    .form-label { font-size:.8rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#666; margin-bottom:6px; }
    .btn-verify { background:linear-gradient(135deg,#1565c0,#0288d1); border:none; border-radius:12px; color:#fff; padding:12px; font-size:.95rem; font-weight:700; transition:all .2s; box-shadow:0 4px 12px rgba(21,101,192,.25); width:100%; }
    .btn-verify:hover { transform:translateY(-2px); box-shadow:0 6px 18px rgba(21,101,192,.4); color:#fff; }
    .link-sm { font-size:.88rem; color:#1565c0; text-decoration:none; font-weight:600; }
    .link-sm:hover { color:#0288d1; text-decoration:underline; }

    /* OTP digit inputs */
    .otp-wrap { display:flex; gap:10px; justify-content:center; margin:20px 0; }
    .otp-digit {
        width:52px; height:60px; text-align:center; font-size:1.6rem; font-weight:800;
        border:2px solid #e8edf5; border-radius:14px; background:#f8faff;
        transition:border-color .2s, box-shadow .2s; outline:none; color:#1565c0;
        caret-color: #1565c0;
    }
    .otp-digit:focus { border-color:#1565c0; box-shadow:0 0 0 4px rgba(21,101,192,.15); background:#fff; }
    .otp-digit.filled { border-color:#0288d1; background:#eef6ff; }

    /* Countdown */
    .countdown-wrap { text-align:center; margin-bottom:16px; }
    .countdown-badge {
        display:inline-flex; align-items:center; gap:6px;
        background:#fff8e1; border:1.5px solid #fbbf24; border-radius:20px;
        padding:5px 14px; font-size:.83rem; font-weight:600; color:#92400e;
    }
    .countdown-badge.expired { background:#fef2f2; border-color:#ef4444; color:#b91c1c; }
    .countdown-num { font-size:1rem; font-weight:800; font-variant-numeric:tabular-nums; min-width:32px; display:inline-block; text-align:center; }

    .step-indicator { display:flex; align-items:center; justify-content:center; gap:8px; margin-bottom:20px; }
    .step-dot { width:10px; height:10px; border-radius:50%; background:#e8edf5; transition:background .3s; }
    .step-dot.active { background:#1565c0; }
    .step-dot.done  { background:#0288d1; width:28px; border-radius:5px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="card-top">
            <div class="brand-icon"><i class="bi bi-shield-lock-fill"></i></div>
            <h2>Verify OTP</h2>
            <p>Enter the 6-digit code sent to your email</p>
        </div>

        <div class="card-body-custom">
            <div class="step-indicator mb-1">
                <div class="step-dot done"></div>
                <div class="step-dot active"></div>
                <div class="step-dot"></div>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 rounded-3 mb-3" style="font-size:.88rem;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div><?= session()->getFlashdata('error') ?></div>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success d-flex align-items-center gap-2 rounded-3 mb-3" style="font-size:.88rem;">
                    <i class="bi bi-check-circle-fill"></i>
                    <div><?= session()->getFlashdata('success') ?></div>
                </div>
            <?php endif; ?>

            <p style="font-size:.88rem; color:#666; text-align:center; margin-bottom:4px;">
                Code sent to: <strong style="color:#1565c0;"><?= esc($email ?? '') ?></strong>
            </p>

            <!-- Countdown -->
            <div class="countdown-wrap">
                <div class="countdown-badge" id="countdownBadge">
                    <i class="bi bi-clock-fill"></i>
                    Expires in: <span class="countdown-num" id="countdownNum">120</span> seconds
                </div>
            </div>

            <form action="/verify-otp" method="post" novalidate id="otpForm">
                <?= csrf_field() ?>

                <!-- 6 individual digit inputs (UX) combined into hidden field -->
                <div class="otp-wrap">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d0" autocomplete="off" autofocus>
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d1" autocomplete="off">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d2" autocomplete="off">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d3" autocomplete="off">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d4" autocomplete="off">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d5" autocomplete="off">
                </div>
                <input type="hidden" name="otp" id="otpHidden">

                <div class="d-grid mb-3" style="margin-top:4px;">
                    <button type="submit" class="btn btn-verify" id="submitBtn">
                        <i class="bi bi-check2-circle me-2"></i>Verify Code
                    </button>
                </div>
            </form>

            <div class="text-center" style="margin-top:12px;">
                <span class="text-muted" style="font-size:.88rem;">Didn't receive the code?</span>
                <a href="/forgot-password" class="link-sm ms-1">Resend</a>
            </div>
            <div class="text-center mt-2">
                <a href="/login" class="link-sm" style="color:#888; font-weight:500;">
                    <i class="bi bi-arrow-left me-1"></i>Back to Login
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // ── OTP digit box navigation ──────────────────────
    const digits = [0,1,2,3,4,5].map(i => document.getElementById('d' + i));

    digits.forEach((el, idx) => {
        el.addEventListener('input', function() {
            // Only allow digits
            this.value = this.value.replace(/[^0-9]/g, '').slice(-1);
            this.classList.toggle('filled', this.value !== '');
            if (this.value && idx < 5) digits[idx + 1].focus();
        });
        el.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && !this.value && idx > 0) {
                digits[idx - 1].value = '';
                digits[idx - 1].classList.remove('filled');
                digits[idx - 1].focus();
            }
        });
        el.addEventListener('paste', function(e) {
            e.preventDefault();
            const paste = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
            paste.split('').forEach((ch, i) => {
                if (digits[i]) {
                    digits[i].value = ch;
                    digits[i].classList.add('filled');
                }
            });
            if (paste.length < 6) digits[paste.length]?.focus();
            else digits[5].focus();
        });
    });

    // On form submit — combine digits into hidden field
    document.getElementById('otpForm').addEventListener('submit', function(e) {
        const code = digits.map(d => d.value).join('');
        document.getElementById('otpHidden').value = code;
        if (code.length !== 6) {
            e.preventDefault();
            alert('Please enter all 6 digits of the OTP code.');
        }
    });

    // ── Countdown timer (120 seconds) ────────────────
    let seconds = 120;
    const numEl    = document.getElementById('countdownNum');
    const badgeEl  = document.getElementById('countdownBadge');
    const submitBtn = document.getElementById('submitBtn');

    const timer = setInterval(() => {
        seconds--;
        numEl.textContent = seconds;
        if (seconds <= 10) numEl.style.color = '#b91c1c';
        if (seconds <= 0) {
            clearInterval(timer);
            numEl.textContent = '00';
            badgeEl.className = 'countdown-badge expired';
            badgeEl.innerHTML = '<i class="bi bi-x-circle-fill"></i> OTP code has expired';
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-x-circle me-2"></i>Code Expired - Resend';
        }
    }, 1000);
    </script>
</body>
</html>
