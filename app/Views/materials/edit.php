<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<style>
.form-hero { background:linear-gradient(135deg,#1a237e 0%,#1565c0 60%,#0288d1 100%); border-radius:18px 18px 0 0; padding:32px 30px 44px; position:relative; overflow:hidden; text-align:center; }
.form-hero::before { content:''; position:absolute; top:-50px; right:-50px; width:180px; height:180px; border-radius:50%; background:rgba(255,255,255,.07); }
.form-hero::after  { content:''; position:absolute; bottom:-35px; left:-35px; width:130px; height:130px; border-radius:50%; background:rgba(255,255,255,.05); }
.form-hero-icon { width:72px; height:72px; border-radius:50%; background:rgba(255,255,255,.15); border:3px solid rgba(255,255,255,.5); display:inline-flex; align-items:center; justify-content:center; font-size:30px; color:#fff; margin-bottom:12px; position:relative; z-index:1; }
.form-hero h4 { color:#fff; font-weight:800; font-size:1.3rem; margin:0 0 4px; position:relative; z-index:1; }
.form-hero p  { color:rgba(255,255,255,.75); font-size:.88rem; margin:0; position:relative; z-index:1; }
.form-body { background:#fff; border-radius:0 0 18px 18px; padding:28px 30px 30px; }
.form-label { font-size:.79rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#666; margin-bottom:5px; }
.form-control, .form-select { border-radius:10px!important; border:2px solid #e0e0e0; font-size:.93rem; padding:9px 14px; transition:border-color .2s, box-shadow .2s; }
.form-control:focus, .form-select:focus { border-color:#1565c0; box-shadow:0 0 0 3px rgba(21,101,192,.12); }
.sec-title { font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:#999; margin-bottom:14px; padding-bottom:7px; border-bottom:2px solid #f3f3f3; }
.btn-save { background:linear-gradient(135deg,#1565c0,#0288d1); border:none; border-radius:11px; padding:11px 28px; font-weight:700; font-size:.95rem; color:#fff; transition:opacity .2s,transform .15s; }
.btn-save:hover { opacity:.88; transform:translateY(-1px); color:#fff; }
.btn-cancel2 { border-radius:11px; padding:11px 22px; font-weight:600; border:2px solid #e0e0e0; color:#666; }
.scan-btn { background:rgba(21,101,192,.1); border:2px solid rgba(21,101,192,.3); color:#1565c0; border-radius:10px; padding:8px 16px; font-weight:700; font-size:.88rem; transition:all .2s; }
.scan-btn:hover { background:#1565c0; color:#fff; }
.photo-preview-wrap { background:#f8faff; border:2px dashed #e0e0e0; border-radius:12px; padding:14px; text-align:center; cursor:pointer; transition:border-color .2s; }
.photo-preview-wrap:hover { border-color:#1565c0; }
</style>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            <?php if (isset($validation)): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $validation->listErrors() ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="shadow-lg rounded-3 overflow-hidden">
                <div class="form-hero">
                    <div class="form-hero-icon"><i class="bi bi-pencil-square"></i></div>
                    <h4>Edit Material</h4>
                    <p>Update material information — ID #<?= esc($material['id_material']) ?></p>
                </div>

                <div id="qrScanner" class="d-none px-4 py-3 text-center" style="background:#f8faff; border-bottom:2px solid #e8f0fe;">
                    <div id="reader" class="mx-auto" style="max-width:350px;"></div>
                    <div class="mt-3">
                        <label for="qrFileInput" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1-5">
                            <i class="bi bi-upload me-1"></i> Scan from Uploaded QR Image
                        </label>
                        <input type="file" id="qrFileInput" accept="image/*" class="d-none">
                    </div>
                </div>

                <div class="form-body">
                    <form action="/materials/update/<?= $material['id_material'] ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="sec-title">Material Identification</div>
                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label for="qr_code" class="form-label">QR Code</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="qr_code" name="qr_code"
                                        value="<?= old('qr_code', $material['qr_code']) ?>" placeholder="Scan or enter QR code" required>
                                    <button type="button" id="scanButton" class="scan-btn">
                                        <i class="bi bi-qr-code-scan me-1"></i>Scan QR
                                    </button>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="catalog_select" class="form-label">Material Catalog (Autocomplete)</label>
                                <select class="form-select" id="catalog_select" style="border: 2px solid #2e7d32; background-color: #f1f8e9;">
                                    <option value="">-- Select Catalog Code --</option>
                                    <?php if (isset($catalog) && !empty($catalog)): ?>
                                        <?php foreach ($catalog as $cat): ?>
                                            <option value="<?= esc($cat['catalog_code']) ?>">
                                                <?= esc($cat['catalog_code']) ?> - <?= esc($cat['material_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <small class="text-success fw-bold d-block mt-1"><i class="bi bi-info-circle-fill"></i> Selecting a catalog code will automatically fill the name, type, unit, and core capacity!</small>
                            </div>
                            <div class="col-12">
                                <label for="material_name" class="form-label">Material Name</label>
                                <input type="text" class="form-control" id="material_name" name="material_name"
                                    value="<?= old('material_name', $material['material_name']) ?>" required>
                            </div>
                        </div>

                        <div class="sec-title">Classification</div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="material_type" class="form-label">Material Type</label>
                                <select class="form-select" id="material_type" name="material_type" required>
                                    <option value="">Select Type</option>
                                    <?php foreach (['KU','KD','DC','ODP','ODC','Tiang','Closure'] as $type): ?>
                                        <option value="<?= $type ?>" <?= old('material_type', $material['material_type']) == $type ? 'selected' : '' ?>><?= $type ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="INSTOK" <?= old('category', $material['category']) == 'INSTOK' ? 'selected' : '' ?>>INSTOK</option>
                                    <option value="SCRAP"  <?= old('category', $material['category']) == 'SCRAP'  ? 'selected' : '' ?>>SCRAP</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="unit" class="form-label">Unit</label>
                                <input type="text" class="form-control" id="unit" name="unit"
                                    value="<?= old('unit', $material['unit']) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="year_of_manufacture" class="form-label">Year of Manufacture</label>
                                <input type="text" class="form-control" id="year_of_manufacture" name="year_of_manufacture"
                                    value="<?= set_value('year_of_manufacture', (empty($material['year_of_manufacture']) || $material['year_of_manufacture'] == '0' || $material['year_of_manufacture'] == '0000' || $material['year_of_manufacture'] == '-') ? '-' : esc($material['year_of_manufacture'])) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="length" class="form-label">Measure</label>
                                <input type="text" class="form-control" id="length" name="length"
                                    value="<?= set_value('length', (empty($material['length']) || $material['length'] == 0) ? '-' : (float)$material['length']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="core_capacity" class="form-label">Core Capacity</label>
                                <input type="text" class="form-control" id="core_capacity" name="core_capacity"
                                    value="<?= set_value('core_capacity', (empty($material['core_capacity']) || $material['core_capacity'] == '0' || $material['core_capacity'] == '-') ? '-' : esc($material['core_capacity'])) ?>" required>
                            </div>
                        </div>

                        <div class="sec-title">Photo</div>
                        <div class="mb-4">
                            <label for="photo" class="photo-preview-wrap d-block" id="photoDropzone">
                                <?php if (!empty($material['photo'])): ?>
                                    <img id="photoPreviewImg" src="/uploads/<?= $material['photo'] ?>" alt="Current Photo" style="max-height:180px; border-radius:8px;">
                                    <div id="photoPlaceholder" class="mt-2 text-muted" style="font-size:.82rem;">Click to change photo</div>
                                <?php else: ?>
                                    <div id="photoPlaceholder">
                                        <i class="bi bi-cloud-upload" style="font-size:2rem; color:#1565c0; display:block;"></i>
                                        <div class="mt-2 fw-semibold" style="color:#1565c0;">Click to upload photo</div>
                                        <div class="text-muted" style="font-size:.8rem; margin-top:4px;">JPG, PNG, GIF · Max 2MB</div>
                                    </div>
                                    <img id="photoPreviewImg" src="" alt="" style="display:none; max-height:180px; border-radius:8px;">
                                <?php endif; ?>
                            </label>
                            <input type="file" class="d-none" id="photo" name="photo" accept="image/*">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-check-circle me-2"></i>Update Material
                            </button>
                            <a href="/materials" class="btn btn-cancel2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
document.getElementById('photo').addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('photoPreviewImg').src = e.target.result;
        document.getElementById('photoPreviewImg').style.display = 'block';
    };
    reader.readAsDataURL(file);
});

let editQrScanner = null, editIsScanning = false;

async function startEditScanner() {
    const div = document.getElementById('qrScanner');
    div.classList.remove('d-none');
    if (editIsScanning) return;
    try {
        editQrScanner = new Html5Qrcode('reader');
        await editQrScanner.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: { width: 250, height: 250 } },
            (qrCode) => { stopEditScanner(); onEditScanSuccess(qrCode); },
            () => {}
        );
        editIsScanning = true;
    } catch (err) {
        try {
            if (editQrScanner) { try { await editQrScanner.stop(); } catch(e){} }
            editQrScanner = new Html5Qrcode('reader');
            await editQrScanner.start(
                { facingMode: 'user' },
                { fps: 10, qrbox: { width: 250, height: 250 } },
                (qrCode) => { stopEditScanner(); onEditScanSuccess(qrCode); },
                () => {}
            );
            editIsScanning = true;
        } catch (err2) {
            div.classList.add('d-none');
            alert('Camera not accessible. Please allow camera permission.');
        }
    }
}

async function stopEditScanner() {
    if (editQrScanner && editIsScanning) {
        try { await editQrScanner.stop(); editQrScanner.clear(); } catch(e) {}
        editIsScanning = false;
    }
    document.getElementById('qrScanner').classList.add('d-none');
}

document.addEventListener('DOMContentLoaded', function() {
    const scanBtn = document.getElementById('scanButton');
    if (scanBtn) {
        scanBtn.addEventListener('click', async function() {
            if (editIsScanning) { await stopEditScanner(); } else { await startEditScanner(); }
        });
    }

    const fileInput = document.getElementById('qrFileInput');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            const fileScanner = new Html5Qrcode('reader');
            fileScanner.scanFile(file, false)
                .then(decodedText => {
                    stopEditScanner();
                    onEditScanSuccess(decodedText);
                })
                .catch(err => {
                    alert('QR code not detected. Please upload a clear QR code image.');
                });
        });
    }
});

function onEditScanSuccess(qrCode) {
    document.getElementById('qr_code').value = qrCode;
    fetch(`/materials/getByQr/${qrCode}`)
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;
            const m = data.material;
            document.getElementById('material_name').value = m.material_name || '';
            document.getElementById('material_type').value = m.material_type || '';
            document.getElementById('unit').value = m.unit || '';
            document.getElementById('category').value = m.category || '';
            document.getElementById('year_of_manufacture').value = m.year_of_manufacture || '';
            document.getElementById('length').value = m.length || '';
            document.getElementById('core_capacity').value = m.core_capacity || '';
        }).catch(() => {});
}

// Catalog select autocomplete logic
document.getElementById('catalog_select').addEventListener('change', function() {
    const code = this.value;
    if (!code) return;
    
    fetch(`/catalog/get-detail/${code}`)
        .then(r => r.json())
        .then(response => {
            if (response.success) {
                const data = response.data;
                document.getElementById('material_name').value = data.material_name;
                document.getElementById('material_type').value = data.material_type;
                document.getElementById('unit').value = data.unit;
                document.getElementById('core_capacity').value = data.core_capacity;
            }
        })
        .catch(err => console.error('Error fetching catalog details:', err));
});
</script>
<?= $this->endSection() ?>
