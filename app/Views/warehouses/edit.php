<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
.form-hero { background:linear-gradient(135deg,#bf360c 0%,#e64a19 55%,#ff5722 100%); border-radius:18px 18px 0 0; padding:32px 30px 44px; position:relative; overflow:hidden; text-align:center; }
.form-hero::before { content:''; position:absolute; top:-50px; right:-50px; width:180px; height:180px; border-radius:50%; background:rgba(255,255,255,.07); }
.form-hero::after  { content:''; position:absolute; bottom:-35px; left:-35px; width:130px; height:130px; border-radius:50%; background:rgba(255,255,255,.05); }
.form-hero-icon { width:72px; height:72px; border-radius:50%; background:rgba(255,255,255,.15); border:3px solid rgba(255,255,255,.5); display:inline-flex; align-items:center; justify-content:center; font-size:30px; color:#fff; margin-bottom:12px; position:relative; z-index:1; }
.form-hero h4 { color:#fff; font-weight:800; font-size:1.3rem; margin:0 0 4px; position:relative; z-index:1; }
.form-hero p  { color:rgba(255,255,255,.75); font-size:.88rem; margin:0; position:relative; z-index:1; }
.form-body { background:#fff; border-radius:0 0 18px 18px; padding:28px 30px 30px; }
.form-label { font-size:.79rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#666; margin-bottom:5px; }
.form-control { border-radius:10px!important; border:2px solid #e0e0e0; font-size:.93rem; padding:9px 14px; transition:border-color .2s, box-shadow .2s; }
.form-control:focus { border-color:#e64a19; box-shadow:0 0 0 3px rgba(230,74,25,.12); }
.btn-save { background:linear-gradient(135deg,#e64a19,#ff5722); border:none; border-radius:11px; padding:11px 28px; font-weight:700; font-size:.95rem; color:#fff; transition:opacity .2s,transform .15s; }
.btn-save:hover { opacity:.88; transform:translateY(-1px); color:#fff; }
.btn-cancel2 { border-radius:11px; padding:11px 22px; font-weight:600; border:2px solid #e0e0e0; color:#666; }
</style>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            <div class="shadow-lg rounded-3 overflow-hidden">
                <div class="form-hero">
                    <div class="form-hero-icon"><i class="bi bi-pencil-square"></i></div>
                    <h4>Edit Warehouse</h4>
                    <p>Update warehouse information</p>
                </div>

                <div class="form-body">
                    <?php if (isset($validation)) : ?>
                        <div class="alert alert-danger rounded-3 mb-4 py-2 px-3">
                            <i class="bi bi-exclamation-triangle me-1"></i><?= $validation->listErrors() ?>
                        </div>
                    <?php endif; ?>

                    <form action="/warehouses/update/<?= $warehouse['id_warehouse'] ?>" method="post" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="warehouse_name" class="form-label">Warehouse Name / Shortcode</label>
                            <input type="text" name="warehouse_name" id="warehouse_name" class="form-control" required
                                value="<?= set_value('warehouse_name', $warehouse['warehouse_name']) ?>" placeholder="e.g. JTN (JATINEGARA)">
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Physical Address</label>
                            <textarea name="address" id="address" class="form-control" rows="2" placeholder="e.g. Jatinegara, Jakarta Timur, DKI Jakarta"><?= set_value('address', $warehouse['address'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="google_maps_link" class="form-label">Google Maps Link</label>
                            <input type="url" name="google_maps_link" id="google_maps_link" class="form-control" value="<?= set_value('google_maps_link', $warehouse['google_maps_link'] ?? '') ?>" placeholder="Paste Google Maps link or coordinates here...">
                            <small class="text-muted" style="font-size:0.75rem;"><i class="bi bi-info-circle me-1"></i>Pasting a maps link automatically extracts coordinates below!</small>
                        </div>

                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <label for="latitude" class="form-label">Latitude</label>
                                <input type="text" name="latitude" id="latitude" class="form-control" value="<?= set_value('latitude', $warehouse['latitude'] ?? '') ?>" placeholder="e.g. -6.220722">
                            </div>
                            <div class="col-6">
                                <label for="longitude" class="form-label">Longitude</label>
                                <input type="text" name="longitude" id="longitude" class="form-control" value="<?= set_value('longitude', $warehouse['longitude'] ?? '') ?>" placeholder="e.g. 106.873808">
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-save w-100">
                                <i class="bi bi-check2-circle me-2"></i>Save Changes
                            </button>
                            <a href="/warehouses" class="btn btn-cancel2 text-center w-100">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mapsInput = document.getElementById('google_maps_link');
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');

    mapsInput.addEventListener('input', function() {
        const url = this.value.trim();
        if (!url) return;

        // Try standard coordinates match in url path (e.g. @-6.2207223,106.8738075)
        const coordRegex = /@(-?\d+\.\d+),(-?\d+\.\d+)/;
        let match = url.match(coordRegex);
        
        if (!match) {
            // Try query param q or ll (e.g. q=-6.2207223,106.8738075)
            const queryRegex = /[?&](q|ll)=(-?\d+\.\d+),(-?\d+\.\d+)/;
            match = url.match(queryRegex);
            if (match) {
                latInput.value = match[2];
                lngInput.value = match[3];
                return;
            }
        } else {
            latInput.value = match[1];
            lngInput.value = match[2];
            return;
        }

        // Try direct numbers parsing if they paste pure "lat, lng" into the maps link
        const directRegex = /^(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)$/;
        match = url.match(directRegex);
        if (match) {
            latInput.value = match[1];
            lngInput.value = match[2];
        }
    });
});
</script>

<?= $this->endSection() ?>
