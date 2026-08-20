<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VISTA - Employee Security Verification</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1e38 50%, #090d16 100%);
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .verify-card {
            background: rgba(30, 41, 59, 0.45);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 35px 30px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .verify-card::before {
            content: '';
            position: absolute;
            top: -40px;
            left: -40px;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.15);
            filter: blur(25px);
            pointer-events: none;
        }
        
        .brand-logo {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.15rem;
            color: #ef4444;
            letter-spacing: 2px;
            margin-bottom: 25px;
            text-transform: uppercase;
        }
        
        .check-container {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            background: rgba(16, 185, 129, 0.12);
            border: 3px solid #10b981;
            border-radius: 50%;
            color: #10b981;
            font-size: 38px;
            margin-bottom: 20px;
            animation: pulse-success 2s infinite ease-in-out;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.3);
        }
        
        @keyframes pulse-success {
            0% { transform: scale(1); box-shadow: 0 0 20px rgba(16, 185, 129, 0.3); }
            50% { transform: scale(1.06); box-shadow: 0 0 35px rgba(16, 185, 129, 0.55); }
            100% { transform: scale(1); box-shadow: 0 0 20px rgba(16, 185, 129, 0.3); }
        }
        
        .title {
            font-size: 1.45rem;
            font-weight: 800;
            margin: 0 0 6px 0;
            color: #fff;
        }
        
        .subtitle {
            font-size: 0.85rem;
            color: #10b981;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 0 0 28px 0;
        }
        
        /* Avatar display inside verification */
        .staff-avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 3px solid rgba(255, 255, 255, 0.15);
            background: #334155;
            object-fit: cover;
            margin: 0 auto 20px;
            display: block;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }
        .staff-avatar-fallback {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 3px solid rgba(255, 255, 255, 0.15);
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            font-weight: 800;
            color: #fff;
            margin: 0 auto 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }
        
        .info-group {
            background: rgba(15, 23, 42, 0.35);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.04);
            padding: 10px 5px;
            margin-bottom: 25px;
            text-align: left;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 11px 18px;
            border-bottom: 1.5px solid rgba(255, 255, 255, 0.04);
            font-size: 0.88rem;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #94a3b8;
        }
        .info-value {
            font-weight: 700;
            color: #f1f5f9;
        }
        
        .badge-status {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
            padding: 2px 10px;
            border-radius: 20px;
            border: 1.5px solid rgba(16, 185, 129, 0.35);
            font-size: 0.78rem;
            font-weight: 700;
        }
        
        .verify-footer {
            font-size: 0.73rem;
            color: #64748b;
            line-height: 1.4;
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 16px;
        }
        .verify-footer i {
            color: #ef4444;
            margin: 0 2px;
        }
    </style>
</head>
<body>

    <div class="verify-card">
        
        <div class="brand-logo">
            <i class="bi bi-shield-check me-1.5 text-danger"></i>PT TELKOM AKSES
        </div>
        
        <div class="check-container">
            <i class="bi bi-patch-check-fill"></i>
        </div>
        
        <h2 class="title">Staff Verified</h2>
        <div class="subtitle">Active Account</div>
        
        <!-- Avatar Section -->
        <?php if(!empty($user['photo'])): ?>
            <img class="staff-avatar" src="/uploads/<?= esc($user['photo']) ?>" alt="Verified Photo">
        <?php else: ?>
            <div class="staff-avatar-fallback">
                <?= strtoupper(substr($user['username'], 0, 1)) ?>
            </div>
        <?php endif; ?>
        
        <!-- Profile details -->
        <div class="info-group">
            <div class="info-row">
                <span class="info-label">Full Name</span>
                <span class="info-value"><?= esc($user['username']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Corporate Email</span>
                <span class="info-value"><?= esc($user['email']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Contact Number</span>
                <span class="info-value"><?= esc($user['phone'] ?: '-') ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">System Role</span>
                <span class="info-value" style="text-transform: uppercase; letter-spacing: 0.5px;">
                    <?php
                    $roleDisplay = esc($user['role']);
                    if ($user['role'] === 'admin') {
                        $roleDisplay = 'Staff Area';
                    } elseif ($user['role'] === 'staff') {
                        $roleDisplay = 'Staff Cabang';
                    } elseif ($user['role'] === 'manager') {
                        $roleDisplay = 'Manager';
                    } elseif ($user['role'] === 'teknisi') {
                        $roleDisplay = 'Teknisi';
                    }
                    echo $roleDisplay;
                    ?>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Warehouse Branch</span>
                <span class="info-value"><?= esc(strtoupper($user['warehouse']) === 'AREA' ? 'RC' : $user['warehouse']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Status</span>
                <span><span class="badge-status">VERIFIED ACTIVE</span></span>
            </div>
        </div>
        
        <div class="verify-footer">
            Generated securely by <strong>VISTA</strong> Multi-Warehouse Asset System.<br>
            © <?= date('Y') ?> PT Telkom Akses. All Rights Reserved.
        </div>
        
    </div>

</body>
</html>
