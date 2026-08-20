<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee ID Card - <?= esc($user['username']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Courier+Prime:wght@700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
            background: #f4f6fb;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            gap: 20px;
        }
        .print-btn {
            background: #d32f2f;
            color: #fff;
            border: none;
            padding: 10px 24px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            border-radius: 30px;
            box-shadow: 0 4px 15px rgba(211, 47, 47, 0.3);
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .print-btn:hover {
            background: #b71c1c;
            transform: translateY(-1px);
        }
        
        .card-container {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        /* Official CR80 ID Card dimensions: 85.6mm x 54mm */
        .id-card {
            width: 54mm;
            height: 85.6mm;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border: 1px solid #e2e8f0;
            page-break-inside: avoid;
        }
        
        /* CARD FRONT STYLE */
        .card-front {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: #fff;
            text-align: center;
        }
        .card-front::before {
            content: '';
            position: absolute;
            top: -20px;
            right: -20px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(211, 47, 47, 0.2);
            filter: blur(10px);
        }
        
        .logo-bar {
            height: 18mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-bottom: 2px solid #d32f2f;
            padding-top: 2mm;
            position: relative;
            z-index: 2;
        }
        .logo-bar img {
            height: 18px;
            object-fit: contain;
        }
        .logo-bar .company-name {
            font-size: 7px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: #ef4444;
            margin-top: 3px;
        }
        
        .avatar-section {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3mm 0;
            position: relative;
            z-index: 2;
        }
        .avatar-frame {
            width: 26mm;
            height: 26mm;
            border-radius: 50%;
            border: 2.5px solid #d32f2f;
            background: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            margin-bottom: 2mm;
        }
        .avatar-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .avatar-frame i {
            font-size: 36px;
            color: #94a3b8;
        }
        
        .name-tag {
            font-size: 13px;
            font-weight: 800;
            color: #fff;
            margin: 0;
            padding: 0 4mm;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            width: 100%;
        }
        .role-tag {
            font-size: 9px;
            font-weight: 700;
            color: #ef4444;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-top: 1px;
        }
        
        .card-footer {
            height: 12mm;
            background: #d32f2f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #fff;
        }
        
        /* CARD BACK STYLE */
        .card-back {
            background: #fff;
            color: #000;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 5mm;
            text-align: center;
        }
        
        .back-header {
            font-size: 7px;
            font-weight: 800;
            color: #64748b;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
            width: 100%;
            padding-bottom: 2px;
            margin-bottom: 2mm;
        }
        
        .qr-area {
            width: 32mm;
            height: 32mm;
            padding: 1.5mm;
            border: 2px solid #000;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .qr-area img {
            width: 100%;
            height: 100%;
        }
        
        .scan-msg {
            font-size: 8px;
            font-weight: 700;
            color: #d32f2f;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 2mm;
        }
        
        .card-disclaimer {
            font-size: 5.5px;
            color: #64748b;
            line-height: 1.3;
            margin: 2mm 0;
            padding: 0 1mm;
        }
        
        .back-footer {
            font-size: 6px;
            font-weight: 700;
            color: #94a3b8;
            letter-spacing: 0.5px;
            border-top: 1px solid #e2e8f0;
            width: 100%;
            padding-top: 2px;
        }
        
        /* Print styling rules */
        @media print {
            body {
                background: #fff;
                padding: 0;
                margin: 0;
            }
            .no-print-bar {
                display: none !important;
            }
            .card-container {
                gap: 20mm;
            }
            .id-card {
                box-shadow: none;
                border: 1px solid #000;
            }
        }
    </style>
</head>
<body>

    <div class="no-print-bar">
        <button class="print-btn" onclick="window.print()">
            <svg width="15" height="15" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: middle; margin-right: 4px;">
                <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
            </svg>
            PRINT ID CARD
        </button>
    </div>

    <div class="card-container">
        
        <!-- CARD FRONT -->
        <div class="id-card card-front">
            
            <div class="logo-bar">
                <img src="/img/logo.png" alt="Telkom Akses" onerror="this.src='https://assets.telkom.co.id/brand-logo.png'">
                <div class="company-name">PT TELKOM AKSES</div>
            </div>
            
            <div class="avatar-section">
                <div class="avatar-frame">
                    <?php if(!empty($user['photo'])): ?>
                        <img src="/uploads/<?= esc($user['photo']) ?>" alt="Photo">
                    <?php else: ?>
                        <!-- Standard fallback visual icon -->
                        <span style="font-size: 34px; font-weight: bold; color: #fff;"><?= strtoupper(substr($user['username'], 0, 1)) ?></span>
                    <?php endif; ?>
                </div>
                
                <h3 class="name-tag"><?= esc($user['username']) ?></h3>
                <div class="role-tag">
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
                </div>
            </div>
            
            <div class="card-footer">
                <?= esc(strtoupper($user['warehouse']) === 'AREA' ? 'RC' : $user['warehouse']) ?>
            </div>
            
        </div>
        
        <!-- CARD BACK -->
        <div class="id-card card-back">
            
            <div class="back-header">
                SECURITY VERIFICATION CARD
            </div>
            
            <div>
                <div class="qr-area">
                    <!-- Point to the live public verify url! -->
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=<?= urlencode(base_url('/verify-staff/' . $user['username'])) ?>" alt="Verification QR">
                </div>
                
                <div class="scan-msg">
                    SCAN TO VERIFY
                </div>
            </div>
            
            <div class="card-disclaimer">
                This card remains the property of PT Telkom Akses. If found, please return to the nearest Telkom Akses Office. Security validation is generated digitally via VISTA system.
            </div>
            
            <div class="back-footer">
                VISTA MULTI-WAREHOUSE SYSTEM
            </div>
            
        </div>
        
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                window.print();
            }, 600);
        });
    </script>
</body>
</html>
