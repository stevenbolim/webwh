<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Pemeriksaan Barang - <?= esc($material['qr_code']) ?></title>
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

        /* Narrative intro */
        .narrative {
            margin-bottom: 20px;
            line-height: 1.6;
            color: #444;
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
            grid-template-columns: 1fr 1fr;
            gap: 40px;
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
            background: #fdfdfd;
            border: 1px solid #eef1f5;
            padding: 12px 15px;
            border-radius: 6px;
            font-size: 11px;
            color: #555;
            page-break-inside: avoid;
        }
        .notes-section h4 {
            margin: 0 0 5px 0;
            color: #111;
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
            <h2 class="doc-title">Berita Acara Pemeriksaan Barang</h2>
            <span class="doc-number">NO. FORM: TA-FR-025-02 / REV. 02</span>
        </div>

        <!-- Narrative -->
        <div class="narrative">
            Telah dilakukan pemeriksaan fisik dan teknis terhadap material logistik infrastruktur telekomunikasi yang terdaftar pada sistem <strong>PT. Telkom Akses</strong> dengan rincian spesifikasi dan hasil audit pemeriksaan sebagai berikut:
        </div>

        <!-- Details Grid -->
        <div class="meta-grid">
            <div>
                <div class="meta-group">
                    <div class="meta-label">Nama Gudang</div>
                    <div class="meta-value">: <?= esc($material['warehouse_name'] ?? 'Area HQ / RC') ?></div>
                </div>
                <div class="meta-group">
                    <div class="meta-label">ID Gudang/Area</div>
                    <div class="meta-value">: G-<?= esc($material['id_warehouse']) ?></div>
                </div>
                <div class="meta-group">
                    <div class="meta-label">Tanggal Pemeriksaan</div>
                    <div class="meta-value">: <?= date('d F Y') ?></div>
                </div>
            </div>
            <div>
                <div class="meta-group">
                    <div class="meta-label">Kode QR Material</div>
                    <div class="meta-value">: <code><?= esc($material['qr_code']) ?></code></div>
                </div>
                <div class="meta-group">
                    <div class="meta-label">Kategori Inventaris</div>
                    <div class="meta-value">: <?= esc($material['category']) ?></div>
                </div>
                <div class="meta-group">
                    <div class="meta-label">Metode Audit</div>
                    <div class="meta-value">: Pemeriksaan Fisik & Visual</div>
                </div>
            </div>
        </div>

        <!-- Material Specification Table -->
        <table class="print-table">
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Nama & Deskripsi Material</th>
                    <th style="width: 15%">Tipe</th>
                    <th style="width: 12%">Tahun</th>
                    <th style="width: 12%">Satuan</th>
                    <th style="width: 15%">Volume</th>
                    <th style="width: 20%">Hasil Audit</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align: center;">1</td>
                    <td>
                        <strong style="font-size: 14px; color: #111;"><?= esc($material['material_name']) ?></strong>
                        <div style="font-size: 11px; color: #666; margin-top: 3px;">Kapasitas Core: <?= esc($material['core_capacity'] ?? '-') ?></div>
                    </td>
                    <td><?= esc($material['material_type']) ?></td>
                    <td style="text-align: center;"><?= (empty($material['year_of_manufacture']) || $material['year_of_manufacture'] == '0' || $material['year_of_manufacture'] == '0000') ? '-' : esc($material['year_of_manufacture']) ?></td>
                    <td style="text-align: center;"><?= esc($material['unit']) ?></td>
                    <td style="text-align: center; font-weight: 700; color: #111;"><?= (float)$material['length'] ?></td>
                    <td>
                        <span class="badge-cond <?= $material['category'] === 'INSTOK' ? 'badge-baik' : 'badge-scrap' ?>">
                            <?= $material['category'] === 'INSTOK' ? 'PASSED (LAYAK)' : 'REJECTED (RUSAK)' ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <td colspan="7" style="background: #fafbfc; padding: 12px;">
                        <span style="font-weight: 600; color: #666; font-size: 11px; text-transform: uppercase;">Catatan Evaluasi / Rekomendasi:</span>
                        <p style="margin: 4px 0 0 0; color: #444; font-size: 12px; line-height: 1.4;">
                            <?php if ($material['category'] === 'INSTOK'): ?>
                                Material dalam kondisi sangat baik, terawat, dan layak didistribusikan penuh untuk pembangunan infrastruktur jaringan kabel fiber optik.
                            <?php else: ?>
                                Material dikategorikan sebagai Rejected/Rusak. Direkomendasikan untuk segera dipindahkan ke area penampungan limbah produksi untuk menunggu jadwal disposal resmi.
                            <?php endif; ?>
                        </p>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Signatures Grid -->
        <div class="sig-container">
            <div class="sig-header-text">Jakarta, <?= date('d M Y') ?></div>
            <div class="sig-grid" style="display: flex; justify-content: flex-end;">
                
                <!-- Pemeriksa -->
                <div class="sig-box" style="width: 260px;">
                    <span class="sig-role">Penerima / Petugas Gudang</span>
                    <div>
                        <div class="sig-name"><?= esc(session()->get('username') ?: 'Petugas Gudang') ?></div>
                        <div class="sig-nip">NIK/MITRA: __________________</div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Footnotes -->
        <div class="notes-section">
            <h4>Keterangan Pengisian Form Audit:</h4>
            <ul>
                <li><strong>Passed (Layak):</strong> Menunjukkan barang lolos uji visual dan siap dipasang di lapangan.</li>
                <li><strong>Rejected (Rusak):</strong> Menunjukkan barang tidak memenuhi standar kapasitas transmisi atau telah aus.</li>
                <li>Seluruh berkas ini diarsipkan secara digital di sistem multi-warehouse Telkom Akses.</li>
            </ul>
        </div>

    </div>

    <!-- Auto Print Trigger -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>
