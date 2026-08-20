<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<style>
.page-header { background:linear-gradient(135deg,#00838f 0%,#00acc1 100%); border-radius:16px; padding:28px 30px; margin-bottom:24px; color:#fff; display:flex; justify-content:space-between; align-items:center; box-shadow:0 8px 20px rgba(0,172,193,.15); }
.page-header h1 { font-size:1.6rem; font-weight:800; margin:0; }
.page-header p { color:rgba(255,255,255,.8); margin:4px 0 0; font-size:.9rem; }
.btn-light-action { background:rgba(255,255,255,.2); color:#fff; font-weight:700; border:2px solid rgba(255,255,255,.5); border-radius:10px; padding:8px 20px; transition:all .2s; }
.btn-light-action:hover { background:#fff; color:#00838f; }
.table-card { background:#fff; border-radius:16px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,.03); border:1px solid #f0f0f0; }
.custom-table { width:100%; border-collapse:separate; border-spacing:0; }
.custom-table th { background:#fafafa; font-weight:700; font-size:.8rem; text-transform:uppercase; letter-spacing:.05em; color:#777; padding:14px 16px; border-bottom:2px solid #eee; text-align:left; }
.custom-table td { padding:14px 16px; font-size:.9rem; color:#444; border-bottom:1px solid #f0f0f0; vertical-align:middle; }
.custom-table tr:hover td { background:#f4ffff; }
.custom-table tr:last-child td { border-bottom:none; }
.badge-type { background:#e0f7fa; color:#00838f; font-weight:700; padding:5px 12px; border-radius:20px; font-size:.8rem; display:inline-block; }
.amount-badge { background:#e8f5e9; color:#2e7d32; font-weight:800; padding:6px 14px; border-radius:8px; font-size:1rem; border:1px solid #c8e6c9; }
.metric-val { font-family:monospace; font-size:.95rem; background:#f5f5f5; padding:4px 8px; border-radius:6px; color:#555; }
</style>

<div class="container mt-4 mb-5">
    <div class="page-header">
        <div>
            <h1><i class="bi bi-lightbulb-fill me-2"></i>Distribution Recommendations</h1>
            <p>Smart recommendations based on historical demand and constraints</p>
        </div>
        <div>
            <a href="/prediction" class="btn btn-light-action"><i class="bi bi-arrow-left me-2"></i>Back to Predictions</a>
        </div>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th width="20%">Material Type</th>
                        <th width="25%">Warehouse</th>
                        <th width="20%" class="text-end">Recommended Amount</th>
                        <th width="15%" class="text-end">Avg Kendala</th>
                        <th width="20%" class="text-end">MAD Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($recommendations)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">No recommendations available at this time.</td></tr>
                    <?php else: ?>
                        <?php foreach (($recommendations ?? []) as $recommendation): ?>
                            <tr>
                                <td><span class="badge-type"><i class="bi bi-box-seam me-1"></i><?= esc($recommendation['material_type']) ?></span></td>
                                <td class="fw-semibold text-dark"><?= esc($recommendation['warehouse']) ?></td>
                                <td class="text-end">
                                    <span class="amount-badge"><?= esc($recommendation['recommended_amount']) ?></span>
                                </td>
                                <td class="text-end">
                                    <span class="metric-val"><?= isset($recommendation['avg_kendala']) ? number_format((float)$recommendation['avg_kendala'], 2) : '-' ?></span>
                                </td>
                                <td class="text-end">
                                    <span class="metric-val text-primary"><?= isset($recommendation['mad_value']) ? number_format((float)$recommendation['mad_value'], 2) : '-' ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
