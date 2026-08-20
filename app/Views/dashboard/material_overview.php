<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-4">
    <h1>Material Overview</h1>

    <?php
    $statuses = ['INWH', 'INSTOK', 'SCRAP', 'INUSE'];
    $types = ['ODC', 'ODP', 'TIANG', 'DC', 'KU', 'KD', 'CLOSURE'];

    // Reorganize data by warehouse, status, and type
    $matrixData = [];
    foreach ($materials as $item) {
        $wh = $item['warehouse'] ?? 'Unassigned';
        $status = $item['status'];
        $type = $item['material_type'];

        if (!isset($matrixData[$wh][$status][$type])) {
            $matrixData[$wh][$status][$type] = ['count' => 0, 'items' => []];
        }
        $matrixData[$wh][$status][$type]['count']++;
        $matrixData[$wh][$status][$type]['items'][] = $item;
    }
    ?>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr class="bg-primary text-white">
                    <th>Status / Type</th>
                    <?php foreach ($matrixData as $wh => $data): ?>
                        <th class="text-center"><?= esc($wh) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($statuses as $status): ?>
                    <tr class="table-secondary">
                        <th colspan="<?= count($matrixData) + 1 ?>"><?= $status ?></th>
                    </tr>
                    <?php foreach ($types as $type): ?>
                        <tr>
                            <td class="ps-4"><?= $type ?></td>
                            <?php foreach ($matrixData as $wh => $data): ?>
                                <td class="text-center">
                                    <?php if (isset($data[$status][$type])): ?>
                                        <button class="btn btn-link p-0" data-bs-toggle="modal" data-bs-target="#detailModal"
                                            data-items='<?= json_encode($data[$status][$type]['items']) ?>'
                                            data-title="<?= "$wh - $status - $type" ?>">
                                            <?= $data[$status][$type]['count'] ?>
                                        </button>
                                    <?php else: ?>
                                        0
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>QR Code</th>
                                <th>Material Name</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="modalTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('detailModal').addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const items = JSON.parse(button.dataset.items);
        const title = button.dataset.title;

        this.querySelector('.modal-title').textContent = title;

        const tbody = this.querySelector('#modalTableBody');
        tbody.innerHTML = items.map(item => `
        <tr>
            <td>${item.qr_code}</td>
            <td>${item.material_name}</td>
            <td><span class="badge bg-${item.status === 'SCRAP' ? 'danger' : 
                (item.status === 'INSTOK' ? 'warning' : 
                (item.status === 'INUSE' ? 'primary' : 'info'))}">${item.status}</span></td>
        </tr>
    `).join('');
    });
</script>
<?= $this->endSection() ?>
