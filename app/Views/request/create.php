<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
.form-hero { 
    background: linear-gradient(135deg, #1565c0 0%, #0d47a1 55%, #01579b 100%); 
    border-radius: 18px 18px 0 0; 
    padding: 32px 30px 44px; 
    position: relative; 
    overflow: hidden; 
    text-align: center; 
}
.form-hero::before { 
    content: ''; 
    position: absolute; 
    top: -50px; right: -50px; 
    width: 180px; height: 180px; 
    border-radius: 50%; 
    background: rgba(255, 255, 255, 0.07); 
}
.form-hero::after { 
    content: ''; 
    position: absolute; 
    bottom: -35px; left: -35px; 
    width: 130px; height: 130px; 
    border-radius: 50%; 
    background: rgba(255, 255, 255, 0.05); 
}
.form-hero-icon { 
    width: 72px; 
    height: 72px; 
    border-radius: 50%; 
    background: rgba(255, 255, 255, 0.15); 
    border: 3px solid rgba(255, 255, 255, 0.5); 
    display: inline-flex; 
    align-items: center; 
    justify-content: center; 
    font-size: 30px; 
    color: #fff; 
    margin-bottom: 12px; 
    position: relative; 
    z-index: 1; 
}
.form-hero h4 { color: #fff; font-weight: 800; font-size: 1.3rem; margin: 0 0 4px; position: relative; z-index: 1; }
.form-hero p { color: rgba(255, 255, 255, 0.75); font-size: 0.88rem; margin: 0; position: relative; z-index: 1; }

.form-body { background: #fff; border-radius: 0 0 18px 18px; padding: 28px 30px 30px; }
.form-label { font-size: 0.79rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #666; margin-bottom: 5px; }
.form-control, .form-select { 
    border-radius: 10px!important; 
    border: 2px solid #e0e0e0; 
    font-size: 0.93rem; 
    padding: 9px 14px; 
    transition: border-color 0.2s, box-shadow 0.2s; 
}
.form-control:focus, .form-select:focus { 
    border-color: #0d47a1; 
    box-shadow: 0 0 0 3px rgba(13, 71, 161, 0.12); 
}
.sec-title { 
    font-size: 0.75rem; 
    font-weight: 700; 
    text-transform: uppercase; 
    letter-spacing: 0.08em; 
    color: #999; 
    margin-bottom: 14px; 
    padding-bottom: 7px; 
    border-bottom: 2px solid #f3f3f3; 
}
.btn-save { 
    background: linear-gradient(135deg, #1565c0, #0d47a1); 
    border: none; 
    border-radius: 11px; 
    padding: 11px 28px; 
    font-weight: 700; 
    font-size: 0.95rem; 
    color: #fff; 
    transition: opacity 0.2s, transform 0.15s; 
}
.btn-save:hover { opacity: 0.88; transform: translateY(-1px); color: #fff; }
.btn-cancel2 { border-radius: 11px; padding: 11px 22px; font-weight: 600; border: 2px solid #e0e0e0; color: #666; text-decoration: none; display: inline-block; text-align: center; }

/* Custom Radio/Checkbox Grid for Materials */
.material-grid { 
    display: grid; 
    grid-template-columns: repeat(2, 1fr); 
    gap: 16px; 
    margin-top: 8px; 
}
@media (max-width: 768px) {
    .material-grid {
        grid-template-columns: 1fr;
    }
}
.material-card { 
    background: #fdfdfd; 
    border: 2px solid #e8edf5; 
    border-radius: 12px; 
    cursor: pointer; 
    transition: all 0.2s ease-in-out; 
    position: relative; 
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
.material-card:hover { 
    border-color: #bbdefb; 
    background: #fafcff; 
    transform: translateY(-1px); 
}
.material-card input[type="checkbox"] { 
    position: absolute; 
    top: 14px; right: 14px; 
    width: 20px; height: 20px; 
    accent-color: #0d47a1;
    z-index: 10;
    cursor: pointer;
}
.material-card.selected { 
    border-color: #0d47a1; 
    background: #e3f2fd; 
    box-shadow: 0 4px 12px rgba(13, 71, 161, 0.08); 
}
.mat-name { font-weight: 700; color: #1a237e; font-size: 1.05rem; margin-bottom: 6px; }
.mat-meta { font-size: 0.92rem; color: #444; margin-top: 2px; line-height: 1.45; }

/* Custom styled Priority Radio Selector */
.priority-selector { display: flex; gap: 8px; }
.priority-option { flex: 1; text-align: center; position: relative; }
.priority-option input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
.priority-label { 
    display: block; 
    padding: 10px 14px; 
    border-radius: 10px; 
    border: 2px solid #e8edf5; 
    font-weight: 700; 
    font-size: 0.85rem; 
    cursor: pointer; 
    transition: all 0.2s; 
}
.priority-option input[type="radio"]:checked + .priority-label[for="prio_low"] { background: #e0f2f1; border-color: #00695c; color: #00695c; }
.priority-option input[type="radio"]:checked + .priority-label[for="prio_medium"] { background: #fff3e0; border-color: #ef6c00; color: #ef6c00; }
.priority-option input[type="radio"]:checked + .priority-label[for="prio_high"] { background: #ffebee; border-color: #c62828; color: #c62828; }

/* Custom Pagination Styles */
.pagination .page-item .page-link {
    border-radius: 8px !important;
    border: 2px solid #e8edf5;
    color: #1565c0;
    font-weight: 600;
    padding: 6px 12px;
    transition: all 0.2s;
}
.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #1565c0, #0d47a1) !important;
    border-color: #1565c0 !important;
    color: #fff !important;
}
.pagination .page-item .page-link:hover {
    background: #e3f2fd;
    color: #0d47a1;
    border-color: #bbdefb;
}
.pagination .page-item.disabled .page-link {
    background: #f8fafc;
    border-color: #e8edf5;
    color: #ccc;
}
</style>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <!-- Validation Errors -->
            <?php if (isset($validation)) : ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $validation->listErrors() ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="shadow-lg rounded-3 overflow-hidden">
                <div class="form-hero">
                    <div class="form-hero-icon"><i class="bi bi-plus-lg"></i></div>
                    <h4>Request Materials</h4>
                    <p>Create a material request ticket from warehouse stock</p>
                </div>

                <div class="form-body">
                    <form action="/request/store" method="post" id="requestForm">
                        <?= csrf_field() ?>

                        <div class="sec-title">Ticket & Source Details</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="ticket_number" class="form-label">Ticket Number</label>
                                <input type="text" name="ticket_number" id="ticket_number" class="form-control" required 
                                       placeholder="e.g. INC34790261" value="<?= set_value('ticket_number') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="id_warehouse" class="form-label">Warehouse (Source)</label>
                                <select name="id_warehouse" id="id_warehouse" class="form-select" required>
                                    <option value="">-- Choose Warehouse --</option>
                                    <?php foreach ($branches as $wh): ?>
                                        <option value="<?= $wh['id_warehouse'] ?>" <?= set_select('id_warehouse', $wh['id_warehouse']) ?>><?= esc($wh['warehouse_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="sec-title">Material Selection</div>
                        <div class="mb-4">
                            <label class="form-label">Available Materials at Selected Warehouse</label>
                            
                            <!-- Placeholder states -->
                            <div id="materialSelectionPlaceholder" class="p-4 border border-dashed rounded text-center text-muted" style="background:#fafbfc;">
                                <i class="bi bi-building fs-3 mb-2 d-block"></i>
                                <span>Please select a warehouse branch first to view available stock</span>
                            </div>

                            <div id="materialSelectionLoading" class="p-4 border border-dashed rounded text-center text-muted" style="display:none; background:#fafbfc;">
                                <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                                <span>Fetching warehouse stock catalog...</span>
                            </div>

                            <div id="materialSelectionEmpty" class="p-4 border border-dashed border-danger rounded text-center text-danger" style="display:none; background:#fffbfb;">
                                <i class="bi bi-exclamation-circle-fill fs-3 mb-2 d-block"></i>
                                <span>No materials are currently AVAILABLE and INSTOK in this warehouse.</span>
                            </div>

                            <!-- Search Input -->
                            <div class="mb-3" id="materialSearchContainer" style="display:none;">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0" style="border: 2px solid #e8edf5; border-radius: 10px 0 0 10px;">
                                        <i class="bi bi-search text-muted"></i>
                                    </span>
                                    <input type="text" id="materialSearch" class="form-control border-start-0" placeholder="Search materials by name, type, or QR code..." style="border: 2px solid #e8edf5; border-radius: 0 10px 10px 0; font-size: 0.9rem;">
                                </div>
                            </div>

                            <!-- Dynamic Grid -->
                            <div class="material-grid" id="materialGrid" style="display:none;"></div>

                            <!-- Dynamic Hidden Inputs for Checked IDs -->
                            <div id="hiddenSelectedMaterials"></div>

                            <!-- Pagination Controls -->
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3" id="paginationControls" style="display: none !important;">
                                <div class="text-muted" style="font-size: 0.83rem; font-weight: 600;" id="paginationInfo">
                                    Showing 0-0 of 0 materials
                                </div>
                                <nav>
                                    <ul class="pagination pagination-sm mb-0 gap-1" id="paginationList">
                                        <!-- Dynamic pagination links -->
                                    </ul>
                                </nav>
                            </div>
                        </div>

                        <div class="sec-title">Request Specifications</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="inet_tel" class="form-label">Inet/Tel</label>
                                <input type="text" name="inet_tel" id="inet_tel" class="form-control" required 
                                       placeholder="e.g. 121101255374" value="<?= set_value('inet_tel') ?>">
                                <small class="text-muted" id="qtyHelperText">Input internet / telephone connection number</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Priority Scale</label>
                                <div class="priority-selector">
                                    <div class="priority-option">
                                        <input type="radio" name="priority" id="prio_low" value="Low" required <?= set_radio('priority', 'Low', true) ?>>
                                        <label class="priority-label" for="prio_low" style="border-color:#e0f2f1;">Low</label>
                                    </div>
                                    <div class="priority-option">
                                        <input type="radio" name="priority" id="prio_medium" value="Medium" <?= set_radio('priority', 'Medium') ?>>
                                        <label class="priority-label" for="prio_medium" style="border-color:#fff3e0;">Medium</label>
                                    </div>
                                    <div class="priority-option">
                                        <input type="radio" name="priority" id="prio_high" value="High" <?= set_radio('priority', 'High') ?>>
                                        <label class="priority-label" for="prio_high" style="border-color:#ffebee;">High</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="id_destination_warehouse" class="form-label">Destination Warehouse <span class="text-danger">*</span></label>
                                <select name="id_destination_warehouse" id="id_destination_warehouse" class="form-select" required>
                                    <?php if (session()->get('role') !== 'teknisi' || count($destBranches) > 1): ?>
                                        <option value="">-- Select Destination Warehouse --</option>
                                    <?php endif; ?>
                                    <?php foreach ($destBranches as $wh): ?>
                                        <option value="<?= $wh['id_warehouse'] ?>" <?= (session()->get('role') === 'teknisi' && count($destBranches) === 1) ? 'selected' : set_select('id_destination_warehouse', $wh['id_warehouse']) ?>><?= esc($wh['warehouse_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Warehouse / branch where the material will be installed or used</small>
                            </div>
                            <div class="col-md-6">
                                <label for="work_type" class="form-label">Jenis Pekerjaan / Job Type <span class="text-danger">*</span></label>
                                <select name="work_type" id="work_type" class="form-select" required>
                                    <option value="Rutin" <?= set_select('work_type', 'Rutin', true) ?>>Rutin (Routine Maintenance)</option>
                                    <option value="Insidental" <?= set_select('work_type', 'Insidental') ?>>Insidental (Emergency / Incidental)</option>
                                </select>
                                <small class="text-muted">Select the type of job/maintenance task</small>
                            </div>
                            <div class="col-12">
                                <label for="work_note" class="form-label">Job Notes / Work Description</label>
                                <textarea name="work_note" id="work_note" class="form-control" rows="3" required 
                                          placeholder="Describe what these materials will be used for..." ><?= set_value('work_note') ?></textarea>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-check-circle me-2"></i>Submit Material Request
                            </button>
                            <a href="/request" class="btn btn-cancel2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const branchSelect = document.getElementById('id_warehouse');
    const placeholder = document.getElementById('materialSelectionPlaceholder');
    const loading = document.getElementById('materialSelectionLoading');
    const emptyState = document.getElementById('materialSelectionEmpty');
    const materialGrid = document.getElementById('materialGrid');
    const materialSearchContainer = document.getElementById('materialSearchContainer');
    const materialSearch = document.getElementById('materialSearch');
    const requestForm = document.getElementById('requestForm');

    let allMaterials = [];
    let filteredMaterials = [];
    let currentPage = 1;
    const ITEMS_PER_PAGE = 6; // 6 items per page is perfect for 2x3 grid
    const selectedMaterialIds = new Set();

    function resetStates() {
        placeholder.style.display = 'none';
        loading.style.display = 'none';
        emptyState.style.display = 'none';
        materialGrid.style.display = 'none';
        materialGrid.innerHTML = '';
        materialSearchContainer.style.display = 'none';
        materialSearch.value = '';
        document.getElementById('paginationControls').style.setProperty('display', 'none', 'important');
        allMaterials = [];
        filteredMaterials = [];
        currentPage = 1;
        selectedMaterialIds.clear();
        updateHiddenInputs();
    }

    function updateHiddenInputs() {
        const container = document.getElementById('hiddenSelectedMaterials');
        container.innerHTML = Array.from(selectedMaterialIds).map(id => 
            `<input type="hidden" name="material_ids[]" value="${id}">`
        ).join('');
    }

    function renderPage() {
        const totalItems = filteredMaterials.length;
        if (totalItems === 0) {
            materialGrid.style.display = 'none';
            document.getElementById('paginationControls').style.setProperty('display', 'none', 'important');
            emptyState.style.display = 'block';
            return;
        }

        emptyState.style.display = 'none';
        materialGrid.style.display = 'grid';
        
        const totalPages = Math.ceil(totalItems / ITEMS_PER_PAGE);
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIndex = (currentPage - 1) * ITEMS_PER_PAGE;
        const endIndex = Math.min(startIndex + ITEMS_PER_PAGE, totalItems);
        const paginatedItems = filteredMaterials.slice(startIndex, endIndex);

        let html = '';
        paginatedItems.forEach(item => {
            let photoHtml = '';
            if (item.photo) {
                photoHtml = `<img src="/uploads/${item.photo}" alt="${item.material_name}" style="width: 100%; height: 260px; object-fit: contain; background: #f8fafc; border-bottom: 2px solid #e8edf5;">`;
            } else {
                photoHtml = `<div class="d-flex align-items-center justify-content-center bg-light text-muted border-bottom" style="height: 260px;"><i class="bi bi-image fs-1 text-secondary"></i></div>`;
            }

            const itemIdStr = item.id_material.toString();
            const isSelected = selectedMaterialIds.has(itemIdStr);
            const selectedClass = isSelected ? 'selected' : '';
            const checkedAttr = isSelected ? 'checked' : '';

            html += `
                <div class="material-card ${selectedClass}" data-id="${item.id_material}">
                    <input type="checkbox" value="${item.id_material}" class="card-checkbox" ${checkedAttr}>
                    ${photoHtml}
                    <div class="mat-body" style="padding: 14px; display: flex; flex-direction: column; flex-grow: 1;">
                        <div class="mat-name">${item.material_name}</div>
                        <div class="mat-meta">
                            <strong>Type:</strong> <span class="badge bg-light text-dark border">${item.material_type}</span><br>
                            <strong>QR Code:</strong> <code>${item.qr_code}</code><br>
                            <strong>Measure:</strong> ${item.measure} ${item.unit}<br>
                            <strong>Capacity:</strong> ${item.core_capacity}<br>
                            <strong>Year:</strong> ${item.year_of_manufacture}
                        </div>
                    </div>
                </div>
            `;
        });
        materialGrid.innerHTML = html;

        // Set up event listeners for cards
        const cards = materialGrid.querySelectorAll('.material-card');
        cards.forEach(card => {
            card.addEventListener('click', function(e) {
                const checkbox = this.querySelector('input[type="checkbox"]');
                const itemId = this.getAttribute('data-id');
                
                if (e.target !== checkbox) {
                    checkbox.checked = !checkbox.checked;
                }

                if (checkbox.checked) {
                    this.classList.add('selected');
                    selectedMaterialIds.add(itemId);
                } else {
                    this.classList.remove('selected');
                    selectedMaterialIds.delete(itemId);
                }
                updateHiddenInputs();
            });
        });

        // Pagination controls render
        const paginationControls = document.getElementById('paginationControls');
        if (totalPages > 1) {
            paginationControls.style.display = 'flex';
            paginationControls.style.setProperty('display', 'flex', 'important');
            
            const infoText = `Showing ${startIndex + 1}–${endIndex} of ${totalItems} materials`;
            document.getElementById('paginationInfo').textContent = infoText;

            const listContainer = document.getElementById('paginationList');
            let listHtml = '';

            const prevDisabled = currentPage === 1 ? 'disabled' : '';
            listHtml += `
                <li class="page-item ${prevDisabled}">
                    <a class="page-link" href="#" data-page="${currentPage - 1}" aria-label="Previous">
                        <span aria-hidden="true">‹</span>
                    </a>
                </li>
            `;

            // Sliding window pagination logic
            let pages = [];
            if (totalPages <= 7) {
                for (let i = 1; i <= totalPages; i++) {
                    pages.push(i);
                }
            } else {
                pages.push(1);
                let startRange = Math.max(2, currentPage - 1);
                let endRange = Math.min(totalPages - 1, currentPage + 1);
                
                if (currentPage <= 3) {
                    endRange = 4;
                }
                if (currentPage >= totalPages - 2) {
                    startRange = totalPages - 3;
                }
                
                if (startRange > 2) {
                    pages.push('...');
                }
                for (let i = startRange; i <= endRange; i++) {
                    pages.push(i);
                }
                if (endRange < totalPages - 1) {
                    pages.push('...');
                }
                pages.push(totalPages);
            }

            pages.forEach(p => {
                if (p === '...') {
                    listHtml += `
                        <li class="page-item disabled">
                            <span class="page-link border-0" style="background: transparent; color: #666; font-size: 0.9rem; padding: 6px 6px; cursor: default;">...</span>
                        </li>
                    `;
                } else {
                    const activeClass = currentPage === p ? 'active' : '';
                    listHtml += `
                        <li class="page-item ${activeClass}">
                            <a class="page-link" href="#" data-page="${p}">${p}</a>
                        </li>
                    `;
                }
            });

            const nextDisabled = currentPage === totalPages ? 'disabled' : '';
            listHtml += `
                <li class="page-item ${nextDisabled}">
                    <a class="page-link" href="#" data-page="${currentPage + 1}" aria-label="Next">
                        <span aria-hidden="true">›</span>
                    </a>
                </li>
            `;

            listContainer.innerHTML = listHtml;

            // Bind links
            listContainer.querySelectorAll('.page-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const page = parseInt(this.getAttribute('data-page'));
                    if (page >= 1 && page <= totalPages && page !== currentPage) {
                        currentPage = page;
                        renderPage();
                        document.getElementById('materialSearchContainer').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                });
            });
        } else {
            paginationControls.style.display = 'none';
            paginationControls.style.setProperty('display', 'none', 'important');
        }
    }

    branchSelect.addEventListener('change', function() {
        const branchId = this.value;
        resetStates();

        if (!branchId) {
            placeholder.style.display = 'block';
            return;
        }

        loading.style.display = 'block';

        fetch(`/request/getMaterialsByWarehouse/${branchId}`)
            .then(response => response.json())
            .then(data => {
                loading.style.display = 'none';
                
                if (data.length === 0) {
                    emptyState.style.display = 'block';
                    return;
                }

                allMaterials = data;
                filteredMaterials = data;
                currentPage = 1;

                materialSearchContainer.style.display = 'block';
                renderPage();
            })
            .catch(error => {
                console.error('Error fetching warehouse stock:', error);
                loading.style.display = 'none';
                emptyState.style.display = 'block';
            });
    });

    // Search filter logic
    materialSearch.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        if (query === '') {
            filteredMaterials = allMaterials;
        } else {
            filteredMaterials = allMaterials.filter(item => {
                const name = item.material_name.toLowerCase();
                const type = item.material_type.toLowerCase();
                const qr = item.qr_code.toLowerCase();
                return name.includes(query) || type.includes(query) || qr.includes(query);
            });
        }
        currentPage = 1;
        renderPage();
    });

    // Form submission validation
    requestForm.addEventListener('submit', function(e) {
        if (selectedMaterialIds.size === 0) {
            e.preventDefault();
            alert('Please select at least one material to request!');
        }
    });
});
</script>

<?= $this->endSection() ?>
