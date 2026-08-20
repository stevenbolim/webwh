<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Pengembalian Barang - <?= esc($inwh['ticket_number']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #333;
            background: #fff;
            margin: 0;
            padding: 0;
            font-size: 13px;
            line-height: 1.5;
        }
        .print-container {
            width: 210mm; /* A4 Portrait width */
            max-width: 100%;
            margin: 0 auto;
            padding: 20mm 15mm;
            box-sizing: border-box;
        }
        
        /* Header Letterhead */
        .kop-surat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px double #d32f2f;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .kop-logo img {
            height: 48px;
            object-fit: contain;
        }
        .kop-info {
            text-align: right;
        }
        .kop-info h1 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #d32f2f;
            letter-spacing: 0.5px;
        }
        .kop-info p {
            margin: 3px 0 0 0;
            font-size: 10px;
            color: #666;
            line-height: 1.3;
        }

        /* Document Title */
        .doc-title-container {
            text-align: center;
            margin-bottom: 25px;
        }
        .doc-title {
            font-size: 18px;
            font-weight: 700;
            color: #111;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0 0 5px 0;
        }
        .doc-number {
            font-family: monospace;
            font-size: 11px;
            color: #555;
            background: #f5f6f8;
            padding: 4px 10px;
            border-radius: 4px;
            display: inline-block;
        }

        /* Metadata Details */
        .meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
            background: #fafbfc;
            border: 1px solid #eef1f5;
            border-radius: 8px;
            padding: 15px;
        }
        .meta-group {
            display: flex;
            margin-bottom: 8px;
        }
        .meta-group:last-child {
            margin-bottom: 0;
        }
        .meta-label {
            width: 140px;
            font-weight: 500;
            color: #666;
        }
        .meta-value {
            flex-grow: 1;
            color: #111;
            font-weight: 600;
        }

        /* Content Table */
        .print-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 35px;
        }
        .print-table th {
            background: #f1f3f7;
            color: #333;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            padding: 10px 12px;
            border: 1px solid #dcdfe6;
            text-align: left;
        }
        .print-table td {
            padding: 12px;
            border: 1px solid #dcdfe6;
            vertical-align: middle;
            color: #333;
        }
        .print-table tr:nth-child(even) {
            background-color: #fafbfc;
        }
        
        .badge-cond {
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 11px;
        }
        .badge-baik {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
        .badge-scrap {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        /* Signatures section */
        .sig-container {
            margin-top: 45px;
            page-break-inside: avoid;
        }
        .sig-header-text {
            text-align: right;
            margin-bottom: 25px;
            font-weight: 500;
            color: #555;
        }
        .sig-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            text-align: center;
        }
        .sig-box {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 140px;
        }
        .sig-role {
            font-weight: 600;
            color: #444;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .sig-name {
            font-weight: 700;
            color: #111;
            text-decoration: underline;
        }
        .sig-nip {
            font-size: 11px;
            color: #666;
            margin-top: 2px;
        }

        /* Note list */
        .notes-section {
            margin-top: 40px;
            background: #fff8f8;
            border-left: 3px solid #d32f2f;
            padding: 12px 15px;
            border-radius: 0 6px 6px 0;
            font-size: 11px;
            color: #555;
            page-break-inside: avoid;
        }
        .notes-section h4 {
            margin: 0 0 5px 0;
            color: #d32f2f;
            font-weight: 600;
        }
        .notes-section ol {
            margin: 0;
            padding-left: 15px;
        }
        .notes-section li {
            margin-bottom: 3px;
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

        /* Float Print Button (Non-printed) */
        .no-print-bar {
            background: #333;
            padding: 10px 0;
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
            padding: 8px 20px;
            font-weight: 600;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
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
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: middle;">
                <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
            </svg>
            Cetak Dokumen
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
                <p>Quality, Health, Safety & Environment (QHSE)</p>
                <p>Telkom Group - Indonesia</p>
            </div>
        </div>

        <!-- Document Type -->
        <div class="doc-title-container">
            <h2 class="doc-title">Berita Acara Pengembalian Barang</h2>
            <span class="doc-number">NO. FORM: TA-FR-025-07 / REV. 01</span>
        </div>

        <!-- Details Grid -->
        <div class="meta-grid">
            <div>
                <div class="meta-group">
                    <div class="meta-label">Nomor Tiket</div>
                    <div class="meta-value">: <?= esc($inwh['ticket_number']) ?></div>
                </div>
                <div class="meta-group">
                    <div class="meta-label">Tanggal Masuk</div>
                    <div class="meta-value">: <?= date('d F Y', strtotime($inwh['created_at'])) ?></div>
                </div>
                <div class="meta-group">
                    <div class="meta-label">Asal Gudang</div>
                    <div class="meta-value">: 
                        <?php 
                        $srcName = $inwh['warehouse_asal_name'] ?? 'Area Admin / HQ';
                        if (empty($srcName) || in_array(strtoupper(trim($srcName)), ['AREA ADMIN', 'HQ', 'RC', 'AREA', 'AREA ADMIN / HQ', 'AREA ADMIN / RC'])) {
                            echo 'AREA/RC';
                        } else {
                            echo esc($srcName);
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div>
                <div class="meta-group">
                    <div class="meta-label">Kode QR Material</div>
                    <div class="meta-value">: <code><?= esc($inwh['qr_code']) ?></code></div>
                </div>
                <div class="meta-group">
                    <div class="meta-label">Kondisi Fisik</div>
                    <div class="meta-value">: 
                        <span class="badge-cond <?= $inwh['category'] === 'INSTOK' ? 'badge-baik' : 'badge-scrap' ?>">
                            <?= $inwh['category'] === 'INSTOK' ? 'PASSED (LAYAK)' : 'REJECTED (RUSAK)' ?>
                        </span>
                    </div>
                </div>
                <div class="meta-group">
                    <div class="meta-label">Tingkat Kendala</div>
                    <div class="meta-value">: Level <?= esc($inwh['kendala_level'] ?? '0') ?></div>
                </div>
            </div>
        </div>

        <!-- Material Specification Table -->
        <table class="print-table">
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Nama Barang / Material</th>
                    <th style="width: 15%">Tipe</th>
                    <th style="width: 12%">Tahun</th>
                    <th style="width: 12%">Satuan</th>
                    <th style="width: 15%">Volume</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align: center;">1</td>
                    <td>
                        <strong style="font-size: 14px; color: #111;"><?= esc($inwh['material_name']) ?></strong>
                        <div style="font-size: 11px; color: #666; margin-top: 3px;">Kapasitas Inti: <?= esc($inwh['core_capacity'] ?? '-') ?></div>
                    </td>
                    <td><?= esc($inwh['material_type']) ?></td>
                    <td style="text-align: center;"><?= (empty($inwh['year_of_manufacture']) || $inwh['year_of_manufacture'] == '0' || $inwh['year_of_manufacture'] == '0000') ? '-' : esc($inwh['year_of_manufacture']) ?></td>
                    <td style="text-align: center;"><?= esc($inwh['unit']) ?></td>
                    <td style="text-align: center; font-weight: 700; color: #111;"><?= (float)$inwh['length'] ?></td>
                </tr>
                <tr>
                    <td colspan="6" style="background: #fafbfc; padding: 12px;">
                        <span style="font-weight: 600; color: #666; font-size: 11px; text-transform: uppercase;">Catatan/Keterangan Kendala:</span>
                        <p style="margin: 4px 0 0 0; color: #333; font-style: italic; font-size: 12px;">
                            "<?= esc($inwh['kendala_text'] ?: 'Tidak ada kendala / Pengembalian material normal.') ?>"
                        </p>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Signatures Grid -->
        <div class="sig-container">
            <div class="sig-header-text">Jakarta, <?= date('d M Y') ?></div>
            <div class="sig-grid">
                
                <!-- Pihak 1 -->
                <div class="sig-box">
                    <span class="sig-role">Penerima / Petugas Gudang</span>
                    <div>
                        <div class="sig-name"><?= esc(session()->get('username') ?: 'Petugas Gudang') ?></div>
                        <div class="sig-nip">NIK/MITRA: __________________</div>
                    </div>
                </div>

                <!-- Pihak 2 -->
                <div class="sig-box">
                    <span class="sig-role">Mengetahui / Manager Area</span>
                    <div>
                        <div class="sig-name">_______________________</div>
                        <div class="sig-nip">NIK/MITRA: __________________</div>
                    </div>
                </div>

                <!-- Pihak 3 -->
                <div class="sig-box">
                    <span class="sig-role">Yang Menyerahkan / Mitra</span>
                    <div>
                        <div class="sig-name">_______________________</div>
                        <div class="sig-nip">NIK/MITRA: __________________</div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Footnotes -->
        <div class="notes-section">
            <h4>Syarat & Ketentuan Pengembalian:</h4>
            <ol>
                <li>Dokumen ini merupakan bukti sah pengembalian material ke gudang Telkom Akses.</li>
                <li>Seluruh barang yang dikembalikan telah diinspeksi secara fisik dan tercatat kapasitas intinya.</li>
                <li>Barang berstatus Scrap akan ditampung di area scrap khusus untuk proses Disposal/Write-off resmi.</li>
            </ol>
        </div>

    </div>

    <!-- Auto Print Trigger -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // Open print window automatically after rendering
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>
