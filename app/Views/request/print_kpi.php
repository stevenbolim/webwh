<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penilaian KPI & Kinerja Teknisi - VISTA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #333;
            background: #fff;
            margin: 0;
            padding: 0;
            font-size: 11px;
            line-height: 1.4;
        }
        .print-container {
            width: 210mm; /* A4 Portrait width */
            max-width: 100%;
            margin: 0 auto;
            padding: 15mm 15mm;
            box-sizing: border-box;
        }
        
        /* Kop Surat */
        .kop-surat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px double #d32f2f;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .kop-logo img {
            height: 40px;
            object-fit: contain;
        }
        .kop-info {
            text-align: right;
        }
        .kop-info h1 {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
            color: #d32f2f;
            letter-spacing: 0.5px;
        }
        .kop-info p {
            margin: 2px 0 0 0;
            font-size: 9px;
            color: #666;
            line-height: 1.2;
        }

        /* Document Title */
        .doc-title-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .doc-title {
            font-size: 15px;
            font-weight: 700;
            color: #111;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 4px 0;
        }
        .doc-number {
            font-family: monospace;
            font-size: 10px;
            color: #555;
            background: #f5f6f8;
            padding: 3px 8px;
            border-radius: 4px;
            display: inline-block;
        }

        /* Metadata Details */
        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
            background: #fafbfc;
            border: 1px solid #eef1f5;
            border-radius: 6px;
            padding: 10px 12px;
        }
        .meta-group {
            display: flex;
            margin-bottom: 5px;
        }
        .meta-group:last-child {
            margin-bottom: 0;
        }
        .meta-label {
            width: 130px;
            font-weight: 500;
            color: #666;
        }
        .meta-value {
            flex-grow: 1;
            color: #111;
            font-weight: 600;
        }

        /* Table */
        .print-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .print-table th {
            background: #f1f3f7;
            color: #333;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 9px;
            letter-spacing: 0.3px;
            padding: 8px 10px;
            border: 1px solid #dcdfe6;
            text-align: left;
        }
        .print-table td {
            padding: 8px 10px;
            border: 1px solid #dcdfe6;
            vertical-align: middle;
            color: #222;
        }
        .print-table tr:nth-child(even) {
            background-color: #fafbfc;
        }
        
        .score-box {
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            display: inline-block;
        }
        .score-good {
            background: #e8f5e9;
            color: #2e7d32;
        }
        .score-average {
            background: #fff8e1;
            color: #f57f17;
        }
        .score-poor {
            background: #ffebee;
            color: #c62828;
        }

        /* Signatures */
        .sig-container {
            margin-top: 35px;
            page-break-inside: avoid;
        }
        .sig-header-text {
            text-align: right;
            margin-bottom: 25px;
            font-weight: 500;
            color: #555;
        }
        .sig-grid {
            display: flex;
            justify-content: space-between;
        }
        .sig-box {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 110px;
            text-align: center;
        }
        .sig-role {
            font-weight: 600;
            color: #444;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .sig-name {
            font-weight: 700;
            color: #111;
            text-decoration: underline;
        }
        .sig-nip {
            font-size: 10px;
            color: #666;
            margin-top: 1px;
        }

        /* Print Specific CSS */
        @media print {
            body {
                background: #fff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .print-container {
                width: 100%;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }

        /* Float Print Button */
        .no-print-bar {
            background: #333;
            padding: 8px 0;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 9999;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .btn-print {
            background: #d32f2f;
            color: #fff;
            border: none;
            padding: 6px 18px;
            font-weight: 600;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }
        .btn-print:hover {
            background: #b71c1c;
        }
    </style>
</head>
<body>

    <div class="no-print-bar no-print">
        <button class="btn-print" onclick="window.print()">
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: middle;">
                <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
            </svg>
            Cetak Laporan
        </button>
    </div>

    <div class="print-container">
        
        <!-- Kop Surat -->
        <div class="kop-surat">
            <div class="kop-logo">
                <img src="/img/logo.png" alt="Telkom Akses">
            </div>
            <div class="kop-info">
                <h1>PT. TELKOM AKSES</h1>
                <p>Logistics & Inventory Control Department</p>
                <p>Multi-Warehouse Asset System (VISTA)</p>
            </div>
        </div>

        <!-- Document Header -->
        <div class="doc-title-container">
            <h2 class="doc-title">Laporan Penilaian KPI &amp; Kinerja Teknisi</h2>
            <span class="doc-number">NO. DOK: TA-KPI-REP-05.<?= date('m') ?> / REV. 01</span>
        </div>

        <!-- Details Grid -->
        <div class="meta-grid">
            <div>
                <div class="meta-group">
                    <div class="meta-label">Tanggal Laporan</div>
                    <div class="meta-value">: <?= date('d F Y') ?></div>
                </div>
                <div class="meta-group">
                    <div class="meta-label">Periode Evaluasi</div>
                    <div class="meta-value">: Bulan Berjalan (<?= date('F Y') ?>)</div>
                </div>
            </div>
            <div>
                <div class="meta-group">
                    <div class="meta-label">Sistem Pengolah Data</div>
                    <div class="meta-value">: VISTA Multi-Warehouse</div>
                </div>
                <div class="meta-group">
                    <div class="meta-label">Otoritas Pengakses</div>
                    <div class="meta-value">: <?= esc(session()->get('username') ?: 'Administrator') ?> (<?= esc(session()->get('role')) ?>)</div>
                </div>
            </div>
        </div>

        <!-- Material Specification Table -->
        <table class="print-table">
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Nama Teknisi</th>
                    <th style="width: 15%">Gudang Asal</th>
                    <th style="width: 15%; text-align: center;">Total Requests</th>
                    <th style="width: 12%; text-align: center;">Approved</th>
                    <th style="width: 12%; text-align: center;">Rejected</th>
                    <th style="width: 18%; text-align: center;">Success Rate</th>
                    <th style="width: 13%; text-align: center;">KPI Score</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $rank = 1;
                foreach ($technicians as $tech): 
                ?>
                    <tr>
                        <td style="text-align: center; font-weight: 700;"><?= $rank ?></td>
                        <td>
                            <strong><?= esc($tech['username']) ?></strong>
                            <div style="font-size: 8px; color: #666; margin-top: 1px;"><?= esc($tech['email']) ?></div>
                        </td>
                        <td><?= esc($tech['warehouse'] === 'AREA' ? 'RC/HQ' : $tech['warehouse']) ?></td>
                        <td style="text-align: center;"><?= $tech['total_requests'] ?></td>
                        <td style="text-align: center; font-weight: 600; color: #2e7d32;"><?= $tech['approved_requests'] ?></td>
                        <td style="text-align: center; font-weight: 600; color: #c62828;"><?= $tech['rejected_requests'] ?></td>
                        <td style="text-align: center; font-weight: 700;"><?= $tech['success_rate'] ?>%</td>
                        <td style="text-align: center;">
                            <?php
                            $sc = $tech['overall_score'];
                            $cls = $sc >= 80 ? 'score-good' : ($sc >= 50 ? 'score-average' : 'score-poor');
                            ?>
                            <span class="score-box <?= $cls ?>">
                                <?= $sc ?> / 100
                            </span>
                        </td>
                    </tr>
                <?php 
                $rank++;
                endforeach; 
                ?>
            </tbody>
        </table>

        <!-- Signatures Grid -->
        <div class="sig-container">
            <div class="sig-header-text">Jakarta, <?= date('d M Y') ?></div>
            <div class="sig-grid">
                
                <!-- Kiri: Pembuat Laporan -->
                <div class="sig-box" style="width: 220px;">
                    <span class="sig-role">Pembuat Dokumen</span>
                    <div>
                        <div class="sig-name"><?= esc(session()->get('username') ?: 'Petugas Logistik') ?></div>
                        <div class="sig-nip">Jabatan: <?= esc(session()->get('role')) ?></div>
                    </div>
                </div>

                <!-- Kanan: Mengetahui / Manager -->
                <div class="sig-box" style="width: 220px;">
                    <span class="sig-role">Mengetahui, Manager Logistik</span>
                    <div>
                        <div class="sig-name">_______________________</div>
                        <div class="sig-nip">PT. Telkom Akses</div>
                    </div>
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
