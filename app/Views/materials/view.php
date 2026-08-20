<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<style>
.detail-hero { background:linear-gradient(135deg,#1a237e 0%,#1565c0 60%,#0288d1 100%); border-radius:18px 18px 0 0; padding:30px 30px 44px; position:relative; overflow:hidden; text-align:center; }
.detail-hero::before { content:''; position:absolute; top:-50px; right:-50px; width:180px; height:180px; border-radius:50%; background:rgba(255,255,255,.07); }
.detail-hero::after  { content:''; position:absolute; bottom:-35px; left:-35px; width:130px; height:130px; border-radius:50%; background:rgba(255,255,255,.05); }
.detail-hero-icon { width:80px; height:80px; border-radius:50%; background:rgba(255,255,255,.15); border:3px solid rgba(255,255,255,.5); display:inline-flex; align-items:center; justify-content:center; font-size:34px; color:#fff; margin-bottom:14px; position:relative; z-index:1; }
.detail-hero h4 { color:#fff; font-weight:800; font-size:1.4rem; margin:0 0 4px; position:relative; z-index:1; }
.detail-hero p  { color:rgba(255,255,255,.75); font-size:.88rem; margin:0; position:relative; z-index:1; }
.detail-body { background:#fff; border-radius:0 0 18px 18px; padding:28px 30px; }
.sec-title { font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:#999; margin-bottom:14px; padding-bottom:7px; border-bottom:2px solid #f3f3f3; }
.detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:0; }
.detail-item { padding:13px 16px; border-bottom:1.5px solid #f0f3f8; }
.detail-item:nth-child(odd) { border-right:1.5px solid #f0f3f8; }
.detail-label { font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#aaa; margin-bottom:3px; }
.detail-value { font-size:.95rem; font-weight:600; color:#1a1a2e; }
.badge-cat { display:inline-block; padding:4px 14px; border-radius:20px; font-size:.78rem; font-weight:700; }
.badge-instok { background:#e3f0ff; color:#1565c0; }
.badge-scrap  { background:#fff3e0; color:#e65100; }
.badge-avail  { background:#e8f5e9; color:#2e7d32; }
.badge-used   { background:#fce4e4; color:#c62828; }
.badge-pend   { background:#fff8e1; color:#f57f17; }
.badge-obsolete { background:#eceff1; color:#37474f; }
.mat-photo-detail { max-width:100%; max-height:550px; object-fit:contain; border-radius:12px; border:2px solid #e0e7ff; background-color:#fafbfc; box-shadow:0 8px 24px rgba(0,0,0,0.08); transition:transform 0.25s ease, box-shadow 0.25s ease; cursor:zoom-in; }
.mat-photo-detail:hover { transform:scale(1.015); box-shadow:0 12px 30px rgba(0,0,0,0.12); }
.btn-edit-action { background:linear-gradient(135deg,#f57f17,#ff9800); border:none; border-radius:10px; padding:10px 22px; font-weight:700; color:#fff; }
.btn-back-action { border-radius:10px; padding:10px 22px; font-weight:600; border:2px solid #e0e0e0; color:#666; }
.btn-del-action  { background:linear-gradient(135deg,#c62828,#e53935); border:none; border-radius:10px; padding:10px 22px; font-weight:700; color:#fff; }
</style>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="shadow-lg rounded-3 overflow-hidden">

                <!-- Hero -->
                <div class="detail-hero">
                    <div class="detail-hero-icon">
                        <?php if (!empty($material['photo'])): ?>
                            <img src="/uploads/<?= esc($material['photo']) ?>" alt="" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,.7);">
                        <?php else: ?>
                            <i class="bi bi-box-seam-fill"></i>
                        <?php endif; ?>
                    </div>
                    <h4><?= esc($material['material_name']) ?></h4>
                    <p><?= esc($material['material_type']) ?> · <?= esc($material['qr_code']) ?></p>
                </div>

                <!-- Detail Body -->
                <div class="detail-body">

                    <div class="sec-title">Material Information</div>
                    <div class="detail-grid mb-4">
                        <div class="detail-item">
                            <div class="detail-label">QR Code</div>
                            <div class="detail-value"><code style="font-size:.87rem;background:#f4f6fb;padding:3px 8px;border-radius:6px;"><?= esc($material['qr_code']) ?></code></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Material Name</div>
                            <div class="detail-value"><?= esc($material['material_name']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Material Type</div>
                            <div class="detail-value"><?= esc($material['material_type']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Category</div>
                            <div class="detail-value">
                                <span class="badge-cat <?= strtolower($material['category']) === 'instok' ? 'badge-instok' : 'badge-scrap' ?>">
                                    <?= esc($material['category']) ?>
                                </span>
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Status</div>
                            <div class="detail-value">
                                <?php
                                $s = strtolower($material['status'] ?? '');
                                $cls = $s === 'available' ? 'badge-avail' : ($s === 'used' ? 'badge-used' : ($s === 'obsolete' ? 'badge-obsolete' : 'badge-pend'));
                                ?>
                                <span class="badge-cat <?= $cls ?>"><?= ucfirst(esc($material['status'])) ?></span>
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Unit</div>
                            <div class="detail-value"><?= esc($material['unit']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Year of Manufacture</div>
                            <div class="detail-value"><?= (empty($material['year_of_manufacture']) || $material['year_of_manufacture'] == '0' || $material['year_of_manufacture'] == '0000') ? '-' : esc($material['year_of_manufacture']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Measure (Length)</div>
                            <div class="detail-value"><?= (float)$material['length'] ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Core Capacity</div>
                            <div class="detail-value"><?= esc($material['core_capacity']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Branch / Warehouse</div>
                            <div class="detail-value"><?= esc($material['warehouse_name'] ?? esc($material['id_warehouse'] ?? '-')) ?></div>
                        </div>
                    </div>

                    <?php if (!empty($material['photo'])): ?>
                    <div class="sec-title">Photo</div>
                    <div class="mb-4 text-center">
                        <a href="/uploads/<?= esc($material['photo']) ?>" target="_blank" title="Click to view full size">
                            <img src="/uploads/<?= esc($material['photo']) ?>" class="mat-photo-detail" alt="Material Photo">
                        </a>
                        <div class="mt-2 text-center">
                            <a href="/uploads/<?= esc($material['photo']) ?>" target="_blank" class="btn btn-sm btn-light border fw-semibold px-3 py-1.5" style="border-radius: 8px; font-size: 0.82rem; color: #4b5563; background-color: #f9fafb;">
                                <i class="bi bi-fullscreen me-1.5"></i> Lihat Resolusi Penuh / View Full Size
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="/materials/edit/<?= $material['id_material'] ?>" class="btn btn-edit-action">
                            <i class="bi bi-pencil-fill me-2"></i>Edit
                        </a>
                        <a href="/materials" class="btn btn-back-action">
                            <i class="bi bi-arrow-left me-2"></i>Back to List
                        </a>
                        <form action="/materials/delete/<?= $material['id_material'] ?>" method="post" class="d-inline"
                            onsubmit="return confirm('Delete this material?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-del-action">
                                <i class="bi bi-trash-fill me-2"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
