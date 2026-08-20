<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sticker Label - <?= esc($material['qr_code']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background: #fff;
            color: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .label-sticker {
            width: 80mm;
            height: 40mm;
            border: 2px dashed #000;
            padding: 2.5mm 3mm;
            display: flex;
            align-items: center;
            gap: 3.5mm;
            position: relative;
            background: #fff;
            overflow: hidden;
        }
        .qr-section {
            width: 32mm;
            height: 32mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid #000;
            padding: 1mm;
        }
        .qr-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .info-section {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            padding: 0.5mm 0;
        }
        .header-logo {
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            border-bottom: 1.5px solid #000;
            padding-bottom: 1px;
            margin-bottom: 2px;
            display: flex;
            justify-content: space-between;
        }
        .header-logo span.prop {
            background: #000;
            color: #fff;
            padding: 0 4px;
            font-weight: 700;
            border-radius: 2px;
            font-size: 7px;
        }
        .mat-name {
            font-size: 9.5px;
            font-weight: 700;
            margin: 2px 0;
            line-height: 1.2;
            word-break: break-word;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .mat-meta {
            font-family: 'Courier Prime', monospace;
            font-size: 8.5px;
            margin: 2px 0;
            line-height: 1.3;
        }
        .mat-meta div {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .footer-tag {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #000;
            padding-top: 2px;
            margin-top: 1px;
        }
        .qr-text {
            font-family: 'Courier Prime', monospace;
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }
        .wh-tag {
            font-size: 7.5px;
            font-weight: 800;
            text-transform: uppercase;
            background: #000;
            color: #fff;
            padding: 1px 5px;
            border-radius: 3px;
        }
        
        /* Print layout settings */
        @page {
            size: 80mm 40mm;
            margin: 0;
        }
        @media print {
            body {
                height: auto;
            }
            .label-sticker {
                border: none; /* No dashed border when printing officially */
                width: 80mm;
                height: 40mm;
            }
            .no-print-btn {
                display: none !important;
            }
        }

        /* Float Print Button */
        .no-print-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            background: #000;
            color: #fff;
            border: 2px solid #000;
            padding: 8px 16px;
            font-weight: 700;
            font-size: 12px;
            cursor: pointer;
            border-radius: 6px;
            font-family: sans-serif;
            transition: all 0.2s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .no-print-btn:hover {
            background: #fff;
            color: #000;
        }
    </style>
</head>
<body>

    <button class="no-print-btn" onclick="window.print()">PRINT LABEL</button>

    <div class="label-sticker">
        
        <!-- Left: QR Code Section -->
        <div class="qr-section">
            <img class="qr-img" src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($material['qr_code']) ?>" alt="QR Code">
        </div>
        
        <!-- Right: Information Section -->
        <div class="info-section">
            
            <div>
                <div class="header-logo">
                    TELKOM AKSES
                    <span class="prop"><?= esc($material['category']) ?></span>
                </div>
                
                <div class="mat-name"><?= esc($material['material_name']) ?></div>
            </div>
            
            <!-- Standalone Middle Section to center the QR code text perfectly -->
            <div style="font-family: 'Courier Prime', monospace; font-size: 13.5px; font-weight: 800; text-align: center; background: #000; color: #fff; padding: 2.5px; border-radius: 3.5px; letter-spacing: 1.5px; border: 1px solid #000; box-shadow: 0 1px 3px rgba(0,0,0,0.1); width: 100%;">
                <?= esc($material['qr_code']) ?>
            </div>
            
            <div>
                <div class="mat-meta">
                    <div>TYPE: <?= esc($material['material_type']) ?> | UNIT: <?= esc($material['unit']) ?></div>
                    <div>MEASURE: <?= (float)$material['length'] ?> <?= esc($material['unit']) ?></div>
                    <div>YEAR: <?= $material['year_of_manufacture'] ?> | CORE: <?= $material['core_capacity'] ?> CORE</div>
                </div>
                
                <div class="footer-tag">
                    <span class="wh-tag" style="font-size: 8px;"><?= esc($material['warehouse_name'] ?? 'RC/AREA') ?></span>
                    <span style="font-size: 7.5px; font-weight: 700; color: #555; font-family: 'Courier Prime', monospace; letter-spacing: 0.5px;">VISTA</span>
                </div>
            </div>
            
        </div>
        
    </div>

    <!-- Auto Print Trigger -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                window.print();
            }, 600);
        });
    </script>
</body>
</html>
