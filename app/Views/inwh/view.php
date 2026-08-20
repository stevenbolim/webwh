<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<style>
.detail-hero{background:linear-gradient(135deg,#1b5e20 0%,#2e7d32 55%,#388e3c 100%);border-radius:18px 18px 0 0;padding:30px 30px 44px;position:relative;overflow:hidden;text-align:center;}
.detail-hero::before{content:'';position:absolute;top:-50px;right:-50px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,.07);}
.detail-hero::after{content:'';position:absolute;bottom:-35px;left:-35px;width:130px;height:130px;border-radius:50%;background:rgba(255,255,255,.05);}
.detail-hero-icon{width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.15);border:3px solid rgba(255,255,255,.5);display:inline-flex;align-items:center;justify-content:center;font-size:34px;color:#fff;margin-bottom:14px;position:relative;z-index:1;}
.detail-hero h4{color:#fff;font-weight:800;font-size:1.3rem;margin:0 0 4px;position:relative;z-index:1;}
.detail-hero p{color:rgba(255,255,255,.75);font-size:.88rem;margin:0;position:relative;z-index:1;}
.detail-body{background:#fff;border-radius:0 0 18px 18px;padding:28px 30px;}
.sec-title{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#999;margin-bottom:14px;padding-bottom:7px;border-bottom:2px solid #f3f3f3;}
.detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;}
.detail-item{padding:13px 16px;border-bottom:1.5px solid #f0f3f8;}
.detail-item:nth-child(odd){border-right:1.5px solid #f0f3f8;}
.detail-label{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#aaa;margin-bottom:3px;}
.detail-value{font-size:.95rem;font-weight:600;color:#1a1a2e;}
.badge-cat{display:inline-block;padding:4px 14px;border-radius:20px;font-size:.78rem;font-weight:700;}
.badge-instok{background:#e3f0ff;color:#1565c0;}.badge-scrap{background:#fff3e0;color:#e65100;}
.kendala-bar-wrap{background:#eee;border-radius:20px;height:10px;overflow:hidden;margin-top:4px;}
.kendala-bar{height:100%;border-radius:20px;background:linear-gradient(90deg,#2e7d32,#66bb6a);}
.btn-edit-action{background:linear-gradient(135deg,#f57f17,#ff9800);border:none;border-radius:10px;padding:10px 22px;font-weight:700;color:#fff;}
.btn-back-action{border-radius:10px;padding:10px 22px;font-weight:600;border:2px solid #e0e0e0;color:#666;}
.btn-del-action{background:linear-gradient(135deg,#c62828,#e53935);border:none;border-radius:10px;padding:10px 22px;font-weight:700;color:#fff;}
.btn-shift-action{background:linear-gradient(135deg,#2e7d32,#43a047);border:none;border-radius:10px;padding:10px 22px;font-weight:700;color:#fff;}
.mat-photo { max-width:100%; max-height:550px; object-fit:contain; border-radius:12px; border:2px solid #c8e6c9; background-color:#fafbfc; box-shadow:0 8px 24px rgba(0,0,0,0.08); transition:transform 0.25s ease, box-shadow 0.25s ease; cursor:zoom-in; }
.mat-photo:hover { transform:scale(1.015); box-shadow:0 12px 30px rgba(0,0,0,0.12); }
</style>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="shadow-lg rounded-3 overflow-hidden">
                <div class="detail-hero">
                    <?php if (!empty($inwh['photo'])): ?>
                        <div class="detail-hero-icon" style="padding:0;">
                            <img src="/uploads/<?= esc($inwh['photo']) ?>" alt="" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,.7);">
                        </div>
                    <?php else: ?>
                        <div class="detail-hero-icon"><i class="bi bi-box-arrow-in-down"></i></div>
                    <?php endif; ?>
                    <h4><?= esc($inwh['material_name']) ?></h4>
                    <p>Ticket: <?= esc($inwh['ticket_number']) ?> · <?= esc($inwh['qr_code']) ?></p>
                </div>

                <div class="detail-body">
                    <div class="sec-title">Material Information</div>
                    <div class="detail-grid mb-4">
                        <div class="detail-item">
                            <div class="detail-label">Ticket Number</div>
                            <div class="detail-value"><?= esc($inwh['ticket_number']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">QR Code</div>
                            <div class="detail-value"><code style="font-size:.85rem;background:#f4f6fb;padding:3px 8px;border-radius:6px;"><?= esc($inwh['qr_code']) ?></code></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Material Name</div>
                            <div class="detail-value"><?= esc($inwh['material_name']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Material Type</div>
                            <div class="detail-value"><?= esc($inwh['material_type']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Category</div>
                            <div class="detail-value">
                                <span class="badge-cat <?= strtolower($inwh['category']) === 'instok' ? 'badge-instok' : 'badge-scrap' ?>"><?= esc($inwh['category']) ?></span>
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Unit</div>
                            <div class="detail-value"><?= esc($inwh['unit']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Year of Manufacture</div>
                            <div class="detail-value"><?= (empty($inwh['year_of_manufacture']) || $inwh['year_of_manufacture'] == '0' || $inwh['year_of_manufacture'] == '0000') ? '-' : esc($inwh['year_of_manufacture']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Measure</div>
                            <div class="detail-value"><?= (float)$inwh['length'] ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Core Capacity</div>
                            <div class="detail-value"><?= esc($inwh['core_capacity']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Warehouse Asal</div>
                            <div class="detail-value"><?= esc($inwh['warehouse_asal_name'] ?? '-') ?></div>
                        </div>
                    </div>

                    <?php if (!empty($inwh['kendala_level']) || !empty($inwh['kendala_text'])): ?>
                    <div class="sec-title">Kendala</div>
                    <div class="mb-4 p-3" style="background:#f1f8e9;border-radius:12px;border:1.5px solid #c8e6c9;">
                        <?php if (!empty($inwh['kendala_level'])): ?>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between mb-1">
                                <span style="font-size:.8rem;font-weight:700;color:#555;">Kendala Level</span>
                                <span style="font-size:.8rem;font-weight:800;color:#2e7d32;"><?= esc($inwh['kendala_level']) ?>/10</span>
                            </div>
                            <div class="kendala-bar-wrap"><div class="kendala-bar" style="width:<?= esc($inwh['kendala_level']) * 10 ?>%;"></div></div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($inwh['kendala_text'])): ?>
                        <div style="font-size:.9rem;color:#333;"><?= esc($inwh['kendala_text']) ?></div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($inwh['photo'])): ?>
                    <div class="sec-title">Photo</div>
                    <div class="mb-4 text-center">
                        <a href="/uploads/<?= esc($inwh['photo']) ?>" target="_blank" title="Click to view full size">
                            <img src="/uploads/<?= esc($inwh['photo']) ?>" class="mat-photo" alt="INWH Photo">
                        </a>
                        <div class="mt-2 text-center">
                            <a href="/uploads/<?= esc($inwh['photo']) ?>" target="_blank" class="btn btn-sm btn-light border fw-semibold px-3 py-1.5" style="border-radius: 8px; font-size: 0.82rem; color: #4b5563; background-color: #f9fafb;">
                                <i class="bi bi-fullscreen me-1.5"></i> Lihat Resolusi Penuh / View Full Size
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex gap-2 flex-wrap">
                        <?php if (session()->get('role') !== 'manager'): ?>
                            <form action="/inwh/shift/<?= $inwh['id_inwh'] ?>" method="post" class="d-inline"
                                onsubmit="return confirm('Shift this material to Materials inventory (stock will be accumulated)?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-shift-action">
                                    <i class="bi bi-arrow-right-circle me-2"></i>Shift to Materials
                                </button>
                            </form>
                            <a href="/inwh/edit/<?= $inwh['id_inwh'] ?>" class="btn btn-edit-action">
                                <i class="bi bi-pencil-fill me-2"></i>Edit
                            </a>
                        <?php endif; ?>
                        <a href="/inwh" class="btn btn-back-action">
                            <i class="bi bi-arrow-left me-2"></i>Back
                        </a>
                        <?php if (session()->get('role') !== 'manager'): ?>
                            <form action="/inwh/delete/<?= $inwh['id_inwh'] ?>" method="post" class="d-inline"
                                onsubmit="return confirm('Delete this INWH entry?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-del-action">
                                    <i class="bi bi-trash-fill me-2"></i>Delete
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
