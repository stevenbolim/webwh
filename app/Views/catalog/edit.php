<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
.form-hero { background:linear-gradient(135deg,#1b5e20 0%,#2e7d32 55%,#388e3c 100%); border-radius:18px 18px 0 0; padding:32px 30px 44px; position:relative; overflow:hidden; text-align:center; }
.form-hero::before { content:''; position:absolute; top:-50px; right:-50px; width:180px; height:180px; border-radius:50%; background:rgba(255,255,255,.07); }
.form-hero::after  { content:''; position:absolute; bottom:-35px; left:-35px; width:130px; height:130px; border-radius:50%; background:rgba(255,255,255,.05); }
.form-hero-icon { width:72px; height:72px; border-radius:50%; background:rgba(255,255,255,.15); border:3px solid rgba(255,255,255,.5); display:inline-flex; align-items:center; justify-content:center; font-size:30px; color:#fff; margin-bottom:12px; position:relative; z-index:1; }
.form-hero h4 { color:#fff; font-weight:800; font-size:1.3rem; margin:0 0 4px; position:relative; z-index:1; }
.form-hero p  { color:rgba(255,255,255,.75); font-size:.88rem; margin:0; position:relative; z-index:1; }
.form-body { background:#fff; border-radius:0 0 18px 18px; padding:28px 30px 30px; }
.form-label { font-size:.79rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#666; margin-bottom:5px; }
.form-control, .form-select { border-radius:10px!important; border:2px solid #e0e0e0; font-size:.93rem; padding:9px 14px; transition:border-color .2s, box-shadow .2s; }
.form-control:focus, .form-select:focus { border-color:#2e7d32; box-shadow:0 0 0 3px rgba(46,125,50,.12); }
.sec-title { font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:#999; margin-bottom:14px; padding-bottom:7px; border-bottom:2px solid #f3f3f3; }
.btn-save { background:linear-gradient(135deg,#2e7d32,#43a047); border:none; border-radius:11px; padding:11px 28px; font-weight:700; font-size:.95rem; color:#fff; transition:opacity .2s,transform .15s; }
.btn-save:hover { opacity:.88; transform:translateY(-1px); color:#fff; }
.btn-cancel2 { border-radius:11px; padding:11px 22px; font-weight:600; border:2px solid #e0e0e0; color:#666; }
.btn-cancel2:hover { background:#f5f7fb; }
</style>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            <div class="shadow-lg rounded-3 overflow-hidden">
                <!-- Hero -->
                <div class="form-hero">
                    <div class="form-hero-icon"><i class="bi bi-pencil-square"></i></div>
                    <h4>Edit Material Catalog</h4>
                    <p>Update specifications for product master #<?= esc($item['catalog_code']) ?></p>
                </div>

                <!-- Form -->
                <div class="form-body">
                    <form action="/catalog/update/<?= $item['id_catalog'] ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="sec-title">Catalog Information</div>
                        
                        <!-- Catalog Code -->
                        <div class="mb-3">
                            <label for="catalog_code" class="form-label">Catalog Code / Material ID</label>
                            <input type="text" 
                                   id="catalog_code" 
                                   name="catalog_code" 
                                   class="form-control <?= isset($validation) && $validation->hasError('catalog_code') ? 'is-invalid' : '' ?>" 
                                   value="<?= set_value('catalog_code', $item['catalog_code']) ?>" 
                                   placeholder="e.g. AC-OF-SM-1B" 
                                   required>
                            <?php if (isset($validation) && $validation->hasError('catalog_code')): ?>
                                <div class="invalid-feedback"><?= $validation->getError('catalog_code') ?></div>
                            <?php endif; ?>
                            <small class="text-muted d-block mt-1">Catalog code must be unique and represent an official material specification.</small>
                        </div>

                        <!-- Material Name -->
                        <div class="mb-3">
                            <label for="material_name" class="form-label">Material Name / Description</label>
                            <input type="text" 
                                   id="material_name" 
                                   name="material_name" 
                                   class="form-control <?= isset($validation) && $validation->hasError('material_name') ? 'is-invalid' : '' ?>" 
                                   value="<?= set_value('material_name', $item['material_name']) ?>" 
                                   placeholder="e.g. DC FO 1 Core Single mode" 
                                   required>
                            <?php if (isset($validation) && $validation->hasError('material_name')): ?>
                                <div class="invalid-feedback"><?= $validation->getError('material_name') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="row g-3 mb-3">
                            <!-- Material Type -->
                            <div class="col-md-6">
                                <label for="material_type" class="form-label">Material Type</label>
                                <select id="material_type" 
                                        name="material_type" 
                                        class="form-select <?= isset($validation) && $validation->hasError('material_type') ? 'is-invalid' : '' ?>" 
                                        required>
                                    <option value="">-- Select Type --</option>
                                    <option value="KU" <?= set_value('material_type', $item['material_type']) === 'KU' ? 'selected' : '' ?>>KU</option>
                                    <option value="KD" <?= set_value('material_type', $item['material_type']) === 'KD' ? 'selected' : '' ?>>KD</option>
                                    <option value="DC" <?= set_value('material_type', $item['material_type']) === 'DC' ? 'selected' : '' ?>>DC</option>
                                    <option value="ODP" <?= set_value('material_type', $item['material_type']) === 'ODP' ? 'selected' : '' ?>>ODP</option>
                                    <option value="ODC" <?= set_value('material_type', $item['material_type']) === 'ODC' ? 'selected' : '' ?>>ODC</option>
                                    <option value="Tiang" <?= set_value('material_type', $item['material_type']) === 'Tiang' ? 'selected' : '' ?>>Tiang</option>
                                    <option value="Closure" <?= set_value('material_type', $item['material_type']) === 'Closure' ? 'selected' : '' ?>>Closure</option>
                                </select>
                                <?php if (isset($validation) && $validation->hasError('material_type')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('material_type') ?></div>
                                <?php endif; ?>
                            </div>

                            <!-- Unit -->
                            <div class="col-md-6">
                                <label for="unit" class="form-label">Unit</label>
                                <select id="unit" 
                                        name="unit" 
                                        class="form-select <?= isset($validation) && $validation->hasError('unit') ? 'is-invalid' : '' ?>" 
                                        required>
                                    <option value="">-- Select Unit --</option>
                                    <option value="METER" <?= set_value('unit', $item['unit']) === 'METER' ? 'selected' : '' ?>>METER</option>
                                    <option value="PCS" <?= set_value('unit', $item['unit']) === 'PCS' ? 'selected' : '' ?>>PCS</option>
                                    <option value="BATANG" <?= set_value('unit', $item['unit']) === 'BATANG' ? 'selected' : '' ?>>BATANG</option>
                                </select>
                                <?php if (isset($validation) && $validation->hasError('unit')): ?>
                                    <div class="invalid-feedback"><?= $validation->getError('unit') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Core Capacity -->
                        <div class="mb-4">
                            <label for="core_capacity" class="form-label">Core Capacity</label>
                            <input type="text" 
                                   id="core_capacity" 
                                   name="core_capacity" 
                                   class="form-control <?= isset($validation) && $validation->hasError('core_capacity') ? 'is-invalid' : '' ?>" 
                                   value="<?= set_value('core_capacity', $item['core_capacity']) ?>" 
                                   placeholder="e.g. 12 (Use 0 if it has no core capacity)" 
                                   required>
                            <?php if (isset($validation) && $validation->hasError('core_capacity')): ?>
                                <div class="invalid-feedback"><?= $validation->getError('core_capacity') ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-check-circle me-2"></i>Save Changes
                            </button>
                            <a href="/catalog" class="btn btn-cancel2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?= $this->endSection() ?>
