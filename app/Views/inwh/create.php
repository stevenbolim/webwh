<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<style>
.form-hero {
    background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 55%, #388e3c 100%);
    border-radius: 18px 18px 0 0;
    padding: 32px 30px 44px;
    position: relative;
    overflow: hidden;
    text-align: center;
}

.form-hero::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .07);
}

.form-hero::after {
    content: '';
    position: absolute;
    bottom: -35px;
    left: -35px;
    width: 130px;
    height: 130px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .05);
}

.form-hero-icon {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .15);
    border: 3px solid rgba(255, 255, 255, .5);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    color: #fff;
    margin-bottom: 12px;
    position: relative;
    z-index: 1;
}

.form-hero h4 {
    color: #fff;
    font-weight: 800;
    font-size: 1.3rem;
    margin: 0 0 4px;
    position: relative;
    z-index: 1;
}

.form-hero p {
    color: rgba(255, 255, 255, .75);
    font-size: .88rem;
    margin: 0;
    position: relative;
    z-index: 1;
}

.form-body {
    background: #fff;
    border-radius: 0 0 18px 18px;
    padding: 28px 30px 30px;
}

.form-label {
    font-size: .79rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: #666;
    margin-bottom: 5px;
}

.form-control,
.form-select,
.form-control[readonly] {
    border-radius: 10px !important;
    border: 2px solid #e0e0e0;
    font-size: .93rem;
    padding: 9px 14px;
    transition: border-color .2s, box-shadow .2s;
}

.form-control:focus,
.form-select:focus {
    border-color: #2e7d32;
    box-shadow: 0 0 0 3px rgba(46, 125, 50, .12);
}

.sec-title {
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: #999;
    margin-bottom: 14px;
    padding-bottom: 7px;
    border-bottom: 2px solid #f3f3f3;
}

.btn-save {
    background: linear-gradient(135deg, #2e7d32, #43a047);
    border: none;
    border-radius: 11px;
    padding: 11px 28px;
    font-weight: 700;
    font-size: .95rem;
    color: #fff;
    transition: opacity .2s, transform .15s;
}

.btn-save:hover {
    opacity: .88;
    transform: translateY(-1px);
    color: #fff;
}

.btn-cancel2 {
    border-radius: 11px;
    padding: 11px 22px;
    font-weight: 600;
    border: 2px solid #e0e0e0;
    color: #666;
}

.scan-btn {
    background: rgba(46, 125, 50, .1);
    border: 2px solid rgba(46, 125, 50, .3);
    color: #2e7d32;
    border-radius: 10px;
    padding: 8px 16px;
    font-weight: 700;
    font-size: .88rem;
    transition: all .2s;
}

.scan-btn:hover {
    background: #2e7d32;
    color: #fff;
}

.preview-card {
    background: #f1f8e9;
    border: 1.5px solid #c8e6c9;
    border-radius: 12px;
    padding: 14px 16px;
    margin-top: 10px;
}

.preview-row {
    display: flex;
    gap: 8px;
    align-items: baseline;
    padding: 4px 0;
    border-bottom: 1px solid #dcedc8;
}

.preview-row:last-child {
    border-bottom: none;
}

.preview-label {
    font-size: .76rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #7cb87e;
    min-width: 120px;
}

.preview-val {
    font-size: .9rem;
    font-weight: 600;
    color: #1b5e20;
}

.photo-drop {
    background: #f8fdf8;
    border: 2px dashed #c8e6c9;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: border-color .2s;
}

.photo-drop:hover {
    border-color: #2e7d32;
}

.kendala-range {
    -webkit-appearance: none;
    appearance: none;
    height: 6px;
    background: linear-gradient(90deg, #2e7d32 var(--val, 50%), #e0e0e0 var(--val, 50%));
    border-radius: 6px;
}

.kendala-range::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #2e7d32;
    cursor: pointer;
    border: 3px solid #fff;
    box-shadow: 0 2px 6px rgba(0, 0, 0, .2);
}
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
                <!-- Hero -->
                <div class="form-hero">
                    <div class="form-hero-icon"><i class="bi bi-box-arrow-in-down"></i></div>
                    <h4>Add INWH Entry</h4>
                    <p>Record incoming warehouse material via QR scan or manual input</p>
                </div>

                <!-- QR Scanner -->
                <div id="inwhQrScanner" class="d-none px-4 py-3 text-center"
                    style="background:#f1f8e9;border-bottom:2px solid #c8e6c9;">
                    <div id="inwhReader" class="mx-auto" style="max-width:350px;"></div>
                    <div class="mt-3">
                        <label for="qrFileInput" class="btn btn-outline-success btn-sm rounded-pill px-3 py-1-5">
                            <i class="bi bi-upload me-1"></i> Scan from Uploaded QR Image
                        </label>
                        <input type="file" id="qrFileInput" accept="image/*" class="d-none">
                    </div>
                </div>

                <!-- Material Preview -->
                <div id="inwhMaterialPreview" class="d-none px-4 py-3"
                    style="background:#f1f8e9;border-bottom:2px solid #c8e6c9;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span style="font-weight:700;color:#2e7d32;">Material Found</span>
                    </div>
                    <div class="preview-card">
                        <div class="preview-row"><span class="preview-label">QR Code</span><span class="preview-val"
                                id="inwhPreview_qr_code"></span></div>
                        <div class="preview-row"><span class="preview-label">Name</span><span class="preview-val"
                                id="inwhPreview_material_name"></span></div>
                        <div class="preview-row"><span class="preview-label">Type</span><span class="preview-val"
                                id="inwhPreview_material_type"></span></div>
                        <div class="preview-row"><span class="preview-label">Category</span><span class="preview-val"
                                id="inwhPreview_category"></span></div>
                        <div class="preview-row"><span class="preview-label">Unit</span><span class="preview-val"
                                id="inwhPreview_unit"></span></div>
                    </div>
                </div>

                <div class="form-body">
                    <form action="/inwh/store" method="post" enctype="multipart/form-data" novalidate>
                        <?= csrf_field() ?>

                        <div class="sec-title">Ticket &amp; QR</div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-5">
                                <label for="ticket_number" class="form-label">Ticket Number</label>
                                <input type="text" name="ticket_number" id="ticket_number" class="form-control" required
                                    value="<?= set_value('ticket_number') ?>" placeholder="e.g. INC34790261">
                            </div>
                            <div class="col-md-7">
                                <label for="qr_code" class="form-label">QR Code</label>
                                <div class="input-group">
                                    <input type="text" name="qr_code" id="qr_code" class="form-control" required
                                        placeholder="Scan or type QR code" value="<?= set_value('qr_code') ?>">
                                    <button type="button" id="inwhScanButton" class="scan-btn">
                                        <i class="bi bi-qr-code-scan me-1"></i>Scan
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="sec-title">Material Details</div>
                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label for="catalog_select" class="form-label">Material Catalog (Autocomplete)</label>
                                <select class="form-select" id="catalog_select"
                                    style="border: 2px solid #2e7d32; background-color: #f1f8e9;">
                                    <option value="">-- Select Catalog Code --</option>
                                    <?php if (isset($catalog) && !empty($catalog)): ?>
                                    <?php foreach ($catalog as $cat): ?>
                                    <option value="<?= esc($cat['catalog_code']) ?>">
                                        <?= esc($cat['catalog_code']) ?> - <?= esc($cat['material_name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <small class="text-success fw-bold d-block mt-1"><i class="bi bi-info-circle-fill"></i>
                                    Selecting a catalog code will automatically fill the name, type, unit, and core
                                    capacity!</small>
                            </div>
                            <div class="col-12">
                                <label for="material_name" class="form-label">Material Name</label>
                                <input type="text" name="material_name" id="material_name" class="form-control" required
                                    value="<?= set_value('material_name') ?>" placeholder="Auto-filled from QR">
                            </div>
                            <div class="col-md-6">
                                <label for="material_type" class="form-label">Material Type</label>
                                <select name="material_type" id="material_type" class="form-select" required>
                                    <option value="">-- Select Type --</option>
                                    <?php foreach (['KU','KD','DC','ODP','ODC','Tiang','Closure'] as $t): ?>
                                    <option value="<?= $t ?>" <?= set_select('material_type',$t) ?>><?= $t ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="category" class="form-label">Category</label>
                                <select name="category" id="category" class="form-select" required>
                                    <option value="">-- Select Category --</option>
                                    <option value="INSTOK" <?= set_select('category','INSTOK') ?>>INSTOK</option>
                                    <option value="SCRAP" <?= set_select('category','SCRAP')  ?>>SCRAP</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="unit" class="form-label">Unit</label>
                                <input type="text" name="unit" id="unit" class="form-control" required
                                    value="<?= set_value('unit') ?>" placeholder="e.g. Meter">
                            </div>
                            <div class="col-md-4">
                                <label for="year_of_manufacture" class="form-label">Year of Manufacture</label>
                                <input type="text" class="form-control" id="year_of_manufacture"
                                    name="year_of_manufacture" value="<?= old('year_of_manufacture') ?>" required
                                    placeholder="e.g. 2023">
                            </div>
                            <div class="col-md-4">
                                <label for="length" class="form-label">Measure</label>
                                <input type="text" class="form-control" id="length" name="length"
                                    value="<?= old('length') ?>" required placeholder="e.g. 500">
                            </div>
                            <div class="col-md-6">
                                <label for="core_capacity" class="form-label">Core Capacity</label>
                                <input type="text" class="form-control" id="core_capacity" name="core_capacity"
                                    value="<?= old('core_capacity') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="warehouse_asal" class="form-label">Warehouse Asal</label>
                                <select name="warehouse_asal" id="warehouse_asal" class="form-select" required>
                                    <option value="">-- Select Warehouse --</option>
                                    <?php foreach (($warehouses ?? []) as $b): ?>
                                    <option value="<?= (int)$b['id_warehouse'] ?>"
                                        <?= (string)old('warehouse_asal') === (string)$b['id_warehouse'] ? 'selected' : '' ?>>
                                        <?= esc($b['warehouse_name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="sec-title">Photo</div>
                        <div class="mb-3">
                            <label for="photo" class="photo-drop d-block">
                                <div id="photoPlaceholder">
                                    <i class="bi bi-cloud-upload"
                                        style="font-size:2rem;color:#2e7d32;display:block;"></i>
                                    <div class="fw-semibold mt-2" style="color:#2e7d32;">Click to upload photo</div>
                                    <div class="text-muted" style="font-size:.8rem;margin-top:4px;">JPG, PNG, GIF · Max
                                        2MB</div>
                                </div>
                                <img id="photoPreviewImg" src="" alt=""
                                    style="display:none;max-height:180px;border-radius:8px;">
                            </label>
                            <input type="file" class="d-none" name="photo" id="photo" accept="image/*" required>
                        </div>

                        <div class="sec-title">Kendala</div>
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label for="kendala_level" class="form-label">
                                    Kendala Level: <strong id="kendalaVal"><?= old('kendala_level', 5) ?></strong>/10
                                </label>
                                <input type="range" name="kendala_level" id="kendala_level"
                                    class="form-range kendala-range" min="1" max="10"
                                    value="<?= old('kendala_level', 5) ?>">
                                <input type="hidden" name="kendala_level" id="kendala_level_hidden"
                                    value="<?= old('kendala_level', 5) ?>">
                            </div>
                            <div class="col-12">
                                <label for="kendala_text" class="form-label">Kendala Description</label>
                                <textarea name="kendala_text" id="kendala_text" class="form-control" rows="3"
                                    placeholder="e.g. Jarak antar tiang jauh, rawan tersambar truk..."><?= old('kendala_text') ?></textarea>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-check-circle me-2"></i>Add INWH Entry
                            </button>
                            <a href="/inwh" class="btn btn-cancel2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
// Photo preview
document.getElementById('photo').addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('photoPreviewImg').src = e.target.result;
        document.getElementById('photoPreviewImg').style.display = 'block';
        document.getElementById('photoPlaceholder').style.display = 'none';
    };
    reader.readAsDataURL(file);
});

// Slider
const slider = document.getElementById('kendala_level');
const valLabel = document.getElementById('kendalaVal');
const hidden = document.getElementById('kendala_level_hidden');
slider.addEventListener('input', function() {
    valLabel.textContent = this.value;
    hidden.value = this.value;
    this.style.setProperty('--val', (this.value - 1) / 9 * 100 + '%');
});

// QR Scanner — robust implementation
let inwhQrScanner = null,
    inwhIsScanning = false;

async function startInwhScanner() {
    const div = document.getElementById('inwhQrScanner');
    div.classList.remove('d-none');
    if (inwhIsScanning) return;
    try {
        inwhQrScanner = new Html5Qrcode('inwhReader');
        await inwhQrScanner.start({
                facingMode: 'environment'
            }, {
                fps: 10,
                qrbox: {
                    width: 250,
                    height: 250
                }
            },
            (qrCode) => {
                stopInwhScanner();
                onInwhScanSuccess(qrCode);
            },
            () => {}
        );
        inwhIsScanning = true;
    } catch (err) {
        try {
            if (inwhQrScanner) {
                try {
                    await inwhQrScanner.stop();
                } catch (e) {}
            }
            inwhQrScanner = new Html5Qrcode('inwhReader');
            await inwhQrScanner.start({
                    facingMode: 'user'
                }, {
                    fps: 10,
                    qrbox: {
                        width: 250,
                        height: 250
                    }
                },
                (qrCode) => {
                    stopInwhScanner();
                    onInwhScanSuccess(qrCode);
                },
                () => {}
            );
            inwhIsScanning = true;
        } catch (err2) {
            div.classList.add('d-none');
            alert('Camera not accessible. Please allow camera permission.');
        }
    }
}

async function stopInwhScanner() {
    if (inwhQrScanner && inwhIsScanning) {
        try {
            await inwhQrScanner.stop();
            inwhQrScanner.clear();
        } catch (e) {}
        inwhIsScanning = false;
    }
    document.getElementById('inwhQrScanner').classList.add('d-none');
}

document.getElementById('inwhScanButton').addEventListener('click', async function() {
    if (inwhIsScanning) {
        await stopInwhScanner();
    } else {
        await startInwhScanner();
    }
});

document.getElementById('qrFileInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const fileScanner = new Html5Qrcode('inwhReader');
    fileScanner.scanFile(file, false)
        .then(decodedText => {
            stopInwhScanner();
            onInwhScanSuccess(decodedText);
        })
        .catch(err => {
            alert('QR code not detected. Please upload a clear QR code image.');
        });
});

document.getElementById('qr_code').addEventListener('change', function(e) {
    fetchInwhMaterial(e.target.value);
});

function onInwhScanSuccess(qrCode) {
    document.getElementById('qr_code').value = qrCode;
    fetchInwhMaterial(qrCode);
}

function fetchInwhMaterial(qrCode) {
    if (!qrCode) return;
    fetch(`/materials/getByQr/${qrCode}`)
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                document.getElementById('inwhMaterialPreview').classList.add('d-none');
                return;
            }
            const m = data.material;
            document.getElementById('qr_code').value = m.qr_code || '';
            document.getElementById('material_name').value = m.material_name || '';
            document.getElementById('material_type').value = m.material_type || '';
            document.getElementById('category').value = m.category || '';
            document.getElementById('unit').value = m.unit || '';
            document.getElementById('year_of_manufacture').value = m.year_of_manufacture || '';
            document.getElementById('length').value = m.length || '';
            document.getElementById('core_capacity').value = m.core_capacity || '';
            document.getElementById('inwhPreview_qr_code').textContent = m.qr_code || '';
            document.getElementById('inwhPreview_material_name').textContent = m.material_name || '';
            document.getElementById('inwhPreview_material_type').textContent = m.material_type || '';
            document.getElementById('inwhPreview_category').textContent = m.category || '';
            document.getElementById('inwhPreview_unit').textContent = m.unit || '';
            document.getElementById('inwhMaterialPreview').classList.remove('d-none');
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