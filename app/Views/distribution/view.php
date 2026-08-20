<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<style>
.detail-hero{background:linear-gradient(135deg,#e65100 0%,#ff9800 55%,#ffb74d 100%);border-radius:18px 18px 0 0;padding:30px 30px 44px;position:relative;overflow:hidden;text-align:center;}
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
.badge-avail{background:#e8f5e9;color:#2e7d32;}.badge-used{background:#fce4e4;color:#c62828;}.badge-pend{background:#fff8e1;color:#f57f17;}
.btn-edit-action{background:linear-gradient(135deg,#f57f17,#ff9800);border:none;border-radius:10px;padding:10px 22px;font-weight:700;color:#fff;}
.btn-back-action{border-radius:10px;padding:10px 22px;font-weight:600;border:2px solid #e0e0e0;color:#666;}
.btn-del-action{background:linear-gradient(135deg,#c62828,#e53935);border:none;border-radius:10px;padding:10px 22px;font-weight:700;color:#fff;}
</style>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="shadow-lg rounded-3 overflow-hidden">
                <div class="detail-hero">
                    <div class="detail-hero-icon"><i class="bi bi-truck"></i></div>
                    <h4><?= esc($entry['ticket_number']) ?></h4>
                    <p><?= esc($entry['material_name']) ?> · <?= esc($entry['warehouse_name'] ?? '') ?></p>
                </div>

                <div class="detail-body">
                    <div class="sec-title">Distribution Details</div>
                    <div class="detail-grid mb-4">
                        <div class="detail-item">
                            <div class="detail-label">Ticket Number</div>
                            <div class="detail-value"><?= esc($entry['ticket_number']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">QR Code</div>
                            <div class="detail-value"><code style="font-size:.85rem;background:#f4f6fb;padding:3px 8px;border-radius:6px;"><?= esc($entry['qr_code']) ?></code></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Material Name</div>
                            <div class="detail-value"><?= esc($entry['material_name']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Branch Name</div>
                            <div class="detail-value"><?= esc($entry['warehouse_name'] ?? '') ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Created At</div>
                            <div class="detail-value"><?= esc($entry['created_at']) ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Status</div>
                            <div class="detail-value">
                                <?php
                                $s = ucfirst(strtolower($entry['status'] ?? 'Pending'));
                                if ($s === 'Disetujui') $s = 'Approved';
                                if ($s === 'Ditolak') $s = 'Rejected';
                                $cls = $s === 'Approved' ? 'badge-avail' : ($s === 'Rejected' ? 'badge-used' : 'badge-pend');
                                ?>
                                <span class="badge-cat <?= $cls ?>"><?= esc($s) ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="/distribution/edit/<?= $entry['id_distribution'] ?>" class="btn btn-edit-action">
                            <i class="bi bi-pencil-fill me-2"></i>Edit
                        </a>
                        <a href="/distribution" class="btn btn-back-action">
                            <i class="bi bi-arrow-left me-2"></i>Back to List
                        </a>
                        <form action="/distribution/delete/<?= $entry['id_distribution'] ?>" method="post" class="d-inline"
                            onsubmit="return confirm('Delete this distribution entry?');">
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
