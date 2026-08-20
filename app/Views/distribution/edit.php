<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<style>
.form-hero { background:linear-gradient(135deg,#e65100 0%,#ff9800 55%,#ffb74d 100%); border-radius:18px 18px 0 0; padding:32px 30px 44px; position:relative; overflow:hidden; text-align:center; }
.form-hero::before { content:''; position:absolute; top:-50px; right:-50px; width:180px; height:180px; border-radius:50%; background:rgba(255,255,255,.07); }
.form-hero::after  { content:''; position:absolute; bottom:-35px; left:-35px; width:130px; height:130px; border-radius:50%; background:rgba(255,255,255,.05); }
.form-hero-icon { width:72px; height:72px; border-radius:50%; background:rgba(255,255,255,.15); border:3px solid rgba(255,255,255,.5); display:inline-flex; align-items:center; justify-content:center; font-size:30px; color:#fff; margin-bottom:12px; position:relative; z-index:1; }
.form-hero h4 { color:#fff; font-weight:800; font-size:1.3rem; margin:0 0 4px; position:relative; z-index:1; }
.form-hero p  { color:rgba(255,255,255,.75); font-size:.88rem; margin:0; position:relative; z-index:1; }
.form-body { background:#fff; border-radius:0 0 18px 18px; padding:28px 30px 30px; }
.form-label { font-size:.79rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#666; margin-bottom:5px; }
.form-control, .form-select { border-radius:10px!important; border:2px solid #e0e0e0; font-size:.93rem; padding:9px 14px; transition:border-color .2s, box-shadow .2s; }
.form-control:focus, .form-select:focus { border-color:#e65100; box-shadow:0 0 0 3px rgba(230,81,0,.12); }
.sec-title { font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:#999; margin-bottom:14px; padding-bottom:7px; border-bottom:2px solid #f3f3f3; }
.btn-save { background:linear-gradient(135deg,#e65100,#f57c00); border:none; border-radius:11px; padding:11px 28px; font-weight:700; font-size:.95rem; color:#fff; transition:opacity .2s,transform .15s; }
.btn-save:hover { opacity:.88; transform:translateY(-1px); color:#fff; }
.btn-cancel2 { border-radius:11px; padding:11px 22px; font-weight:600; border:2px solid #e0e0e0; color:#666; }
.scan-btn { background:rgba(230,81,0,.1); border:2px solid rgba(230,81,0,.3); color:#e65100; border-radius:10px; padding:8px 16px; font-weight:700; font-size:.88rem; transition:all .2s; }
.scan-btn:hover { background:#e65100; color:#fff; }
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
                    <h4>Edit Distribution</h4>
                    <p>Update distribution entry details</p>
                </div>

                <div id="distQrScanner" class="d-none px-4 py-3 text-center" style="background:#fff8e1;border-bottom:2px solid #ffe082;">
                    <div id="distReader" class="mx-auto" style="max-width:350px;"></div>
                    <div class="mt-3">
                        <label for="qrFileInput" class="btn btn-outline-warning btn-sm rounded-pill px-3 py-1-5 text-dark">
                            <i class="bi bi-upload me-1"></i> Scan from Uploaded QR Image
                        </label>
                        <input type="file" id="qrFileInput" accept="image/*" class="d-none">
                    </div>
                </div>

                <div class="form-body">
                    <form action="/distribution/update/<?= $entry['id_distribution'] ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="sec-title">Ticket & Material</div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-5">
                                <label for="ticket_number" class="form-label">Ticket Number</label>
                                <input type="text" name="ticket_number" id="ticket_number" class="form-control"
                                    value="<?= old('ticket_number', $entry['ticket_number']) ?>" required>
                            </div>
                            <div class="col-md-7">
                                <label for="distQrInput" class="form-label">QR Code Scanner (to find Material)</label>
                                <div class="input-group">
                                    <input type="text" id="distQrInput" class="form-control" placeholder="Scan or enter QR code">
                                    <button type="button" id="distScanButton" class="scan-btn">
                                        <i class="bi bi-qr-code-scan me-1"></i>Scan
                                    </button>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="id_material" class="form-label">Material</label>
                                <select name="id_material" id="id_material" class="form-select" required>
                                    <option value="">Select Material</option>
                                    <?php foreach ($materials as $material): ?>
                                        <option value="<?= $material['id_material'] ?>" <?= $material['id_material'] == $entry['id_material'] ? 'selected' : '' ?>>
                                            <?= esc($material['material_name']) ?> (<?= esc($material['qr_code']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="sec-title">Destination & Status</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="id_warehouse" class="form-label">Destination Warehouse</label>
                                <select name="id_warehouse" id="id_warehouse" class="form-select" required>
                                    <option value="">Select Warehouse</option>
                                    <?php foreach ($branches as $branch): ?>
                                        <option value="<?= $branch['id_warehouse'] ?>"
                                                data-capacity="<?= $branch['percentage'] ?>"
                                                data-current="<?= $branch['current_qty'] ?>"
                                                data-max="<?= $branch['max_capacity'] ?>"
                                                <?= $branch['id_warehouse'] == $entry['id_warehouse'] ? 'selected' : '' ?>>
                                            <?= esc($branch['warehouse_name']) ?> (<?= $branch['percentage'] ?>% Used)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div id="capacityWarningBox" class="d-none mt-2 p-2 rounded border" style="background:#ffebee; border-color:#ffcdd2; color:#c62828; font-size:0.78rem; font-weight: 600;">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Warning: Target warehouse is almost full! (<span id="warnCapacityPercent"></span>% occupied)
                                </div>
                            </div>
                            <?php if (session()->get('role') === 'staff'): ?>
                                <div class="col-md-6">
                                    <label class="form-label">Status</label>
                                    <input type="hidden" name="status" value="<?= esc($entry['status']) ?>">
                                    <input type="text" class="form-control" value="<?= esc($entry['status']) ?>" disabled>
                                </div>
                            <?php else: ?>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-select" required>
                                    <?php 
                                    $currentStatus = ucfirst(strtolower($entry['status']));
                                    if ($currentStatus === 'Disetujui') $currentStatus = 'Approved';
                                    if ($currentStatus === 'Ditolak') $currentStatus = 'Rejected';
                                    foreach ($statusOptions as $option): ?>
                                        <option value="<?= $option ?>" <?= $currentStatus == $option ? 'selected' : '' ?>>
                                            <?= $option ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="sec-title">Courier Settings (Biteship)</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="courier_company" class="form-label">Courier Expedition</label>
                                <select name="courier_company" id="courier_company" class="form-select" required>
                                    <?php 
                                    $expOptions = [
                                        'jne' => 'JNE',
                                        'sicepat' => 'SiCepat',
                                        'jnt' => 'J&T Express',
                                        'tiki' => 'TIKI',
                                        'anteraja' => 'Anteraja',
                                        'grab' => 'Grab Express',
                                        'gojek' => 'GoSend'
                                    ];
                                    $selectedExp = $entry['courier_company'] ?? 'jne';
                                    foreach ($expOptions as $val => $lbl): ?>
                                        <option value="<?= $val ?>" <?= $selectedExp === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="courier_type" class="form-label">Courier Service</label>
                                <select name="courier_type" id="courier_type" class="form-select" required>
                                    <?php 
                                    $srvOptions = [
                                        'reg' => 'Regular (REG)',
                                        'yes' => 'Next Day (YES/Best)',
                                        'standard' => 'Standard',
                                        'instant' => 'Instant'
                                    ];
                                    $selectedSrv = $entry['courier_type'] ?? 'reg';
                                    foreach ($srvOptions as $val => $lbl): ?>
                                        <option value="<?= $val ?>" <?= $selectedSrv === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Live Rate Cost Preview Card -->
                        <div id="liveRateCard" class="d-none p-3 mb-4 rounded-3 border" style="background: #e8f5e9; border-color: #c8e6c9!important;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-tag-fill text-success fs-5"></i>
                                <span style="font-weight:700;color:#2e7d32;font-size:0.8rem;text-transform:uppercase;letter-spacing:0.05em;">Estimated Shipping Cost</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span id="liveRateCourier" class="fw-bold text-muted text-uppercase" style="font-size: 0.88rem;">JNE - REGULAR</span>
                                <span id="liveRateCost" class="fs-4 fw-bold text-success" style="font-weight: 800;">Rp 12.000</span>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-check-circle me-2"></i>Save Changes
                            </button>
                            <a href="/distribution" class="btn btn-cancel2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let distEditQrScanner = null, distEditIsScanning = false;

    async function startDistEditScanner() {
        const div = document.getElementById('distQrScanner');
        div.classList.remove('d-none');
        if (distEditIsScanning) return;
        try {
            distEditQrScanner = new Html5Qrcode('distReader');
            await distEditQrScanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 250, height: 250 } },
                (qrCode) => { stopDistEditScanner(); onDistScanSuccess(qrCode); },
                () => {}
            );
            distEditIsScanning = true;
        } catch (err) {
            try {
                if (distEditQrScanner) { try { await distEditQrScanner.stop(); } catch(e){} }
                distEditQrScanner = new Html5Qrcode('distReader');
                await distEditQrScanner.start(
                    { facingMode: 'user' },
                    { fps: 10, qrbox: { width: 250, height: 250 } },
                    (qrCode) => { stopDistEditScanner(); onDistScanSuccess(qrCode); },
                    () => {}
                );
                distEditIsScanning = true;
            } catch (err2) {
                div.classList.add('d-none');
                alert('Camera not accessible. Please allow camera permission.');
            }
        }
    }

    async function stopDistEditScanner() {
        if (distEditQrScanner && distEditIsScanning) {
            try { await distEditQrScanner.stop(); distEditQrScanner.clear(); } catch(e) {}
            distEditIsScanning = false;
        }
        document.getElementById('distQrScanner').classList.add('d-none');
    }

    document.getElementById('distScanButton').addEventListener('click', async function() {
        if (distEditIsScanning) { await stopDistEditScanner(); } else { await startDistEditScanner(); }
    });

    document.getElementById('qrFileInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        const fileScanner = new Html5Qrcode('distReader');
        fileScanner.scanFile(file, false)
            .then(decodedText => {
                stopDistEditScanner();
                onDistScanSuccess(decodedText);
            })
            .catch(err => {
                alert('QR code not detected. Please upload a clear QR code image.');
            });
    });

    document.getElementById('distQrInput').addEventListener('change', function(e) {
        selectMaterialByQr(e.target.value);
    });

    function onDistScanSuccess(qrCode) {
        document.getElementById('distQrInput').value = qrCode;
        selectMaterialByQr(qrCode);
    }

    function selectMaterialByQr(qrCode) {
        if (!qrCode) return;
        const select = document.querySelector('select[name="id_material"]');
        const options = select.options;
        let found = false;
        for (let i = 0; i < options.length; i++) {
            if (options[i].text.includes(`(${qrCode})`)) {
                select.selectedIndex = i;
                found = true;
                break;
            }
        }
        if (!found) alert('Material not found in the list!');
    }

    // Auto load on page load
    document.addEventListener("DOMContentLoaded", function() {
        updateLiveRate();
    });

    function updateLiveRate() {
        const selectEl = document.getElementById('id_warehouse');
        const branchId = selectEl.value;
        const courierCompany = document.getElementById('courier_company').value;
        const courierType = document.getElementById('courier_type').value;

        // Check target warehouse capacity alert
        const selectedOpt = selectEl.options[selectEl.selectedIndex];
        const warningBox = document.getElementById('capacityWarningBox');
        if (selectedOpt && selectedOpt.value) {
            const capacity = parseFloat(selectedOpt.getAttribute('data-capacity') || '0');
            if (capacity >= 90) {
                document.getElementById('warnCapacityPercent').textContent = capacity;
                warningBox.classList.remove('d-none');
            } else {
                warningBox.classList.add('d-none');
            }
        } else {
            warningBox.classList.add('d-none');
        }

        if (!branchId) {
            document.getElementById('liveRateCard').classList.add('d-none');
            return;
        }

        const courierLabel = document.getElementById('courier_company').options[document.getElementById('courier_company').selectedIndex].text;
        const serviceLabel = document.getElementById('courier_type').options[document.getElementById('courier_type').selectedIndex].text;
        document.getElementById('liveRateCourier').textContent = courierLabel + ' - ' + serviceLabel;

        fetch('/distribution/rates', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new URLSearchParams({
                branch_id: branchId,
                courier_company: courierCompany,
                courier_type: courierType
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('liveRateCost').textContent = data.price_formatted;
                document.getElementById('liveRateCard').classList.remove('d-none');
            } else {
                document.getElementById('liveRateCard').classList.add('d-none');
            }
        })
        .catch(() => {
            document.getElementById('liveRateCard').classList.add('d-none');
        });
    }

    document.getElementById('id_warehouse').addEventListener('change', updateLiveRate);
    document.getElementById('courier_company').addEventListener('change', updateLiveRate);
    document.getElementById('courier_type').addEventListener('change', updateLiveRate);
</script>
<?= $this->endSection() ?>
