<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Premium Color Palette
    const premiumColors = ['#1a237e', '#1565c0', '#00838f', '#2e7d32', '#f57c00', '#6a1b9a', '#c62828', '#4527a0'];
    const premiumBlue = '#1565c0';
    const premiumGreen = '#2e7d32';

    // Material Type Chart
    new Chart(document.getElementById('materialTypeChart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($materialTypes) ?>,
            datasets: [{
                data: <?= json_encode($materialData) ?>,
                backgroundColor: premiumColors,
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            },
            cutout: '70%'
        }
    });

    // Category Chart
    new Chart(document.getElementById('categoryChart'), {
        type: 'pie',
        data: {
            labels: <?= json_encode($categoryLabels) ?>,
            datasets: [{
                data: <?= json_encode($categoryData) ?>,
                backgroundColor: ['#00838f', '#1565c0', '#f57c00', '#6a1b9a', '#2e7d32', '#c62828'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Distribution Chart (Grouped Bar Chart for all statuses)
    new Chart(document.getElementById('distributionChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($distributionByBranch, 'branch_name')) ?>,
            datasets: [
                {
                    label: 'Approved',
                    data: <?= json_encode(array_column($distributionByBranch, 'approved')) ?>,
                    backgroundColor: '#2e7d32',
                    borderRadius: 4
                },
                {
                    label: 'Pending',
                    data: <?= json_encode(array_column($distributionByBranch, 'pending')) ?>,
                    backgroundColor: '#f57c00',
                    borderRadius: 4
                },
                {
                    label: 'Rejected',
                    data: <?= json_encode(array_column($distributionByBranch, 'rejected')) ?>,
                    backgroundColor: '#c62828',
                    borderRadius: 4
                }
            ]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, grid: { display: true, color: '#f0f0f0' } },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { display: true, position: 'bottom' }
            }
        }
    });

    // Forecast Chart (Safe Init)
    const forecastEl = document.getElementById('forecastChart');
    if (forecastEl) {
        new Chart(forecastEl, {
            type: 'bar', // Base type for mixed charts
            data: {
                labels: <?= json_encode(array_column($monthlyStats, 'month')) ?>,
                datasets: [
                    {
                        type: 'line',
                        label: 'Actual Distributions (At)',
                        data: <?= json_encode(array_column($monthlyStats, 'approved')) ?>,
                        borderColor: premiumBlue,
                        backgroundColor: 'rgba(21, 101, 192, 0.05)',
                        borderWidth: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: premiumBlue,
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        fill: true,
                        tension: 0.4,
                        order: 1
                    },
                    {
                        type: 'line',
                        label: 'SMA Forecast Trend (Ft, n=3)',
                        data: <?= json_encode($forecast) ?>,
                        borderColor: '#ff9800',
                        backgroundColor: 'transparent',
                        borderWidth: 2.5,
                        borderDash: [5, 5],
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#ff9800',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        fill: false,
                        tension: 0.4,
                        order: 2
                    },
                    {
                        type: 'bar',
                        label: 'Absolute Deviation Error |At - Ft|',
                        data: <?= json_encode($errors) ?>,
                        backgroundColor: 'rgba(198, 40, 40, 0.15)',
                        borderColor: 'rgba(198, 40, 40, 0.4)',
                        borderWidth: 1,
                        borderRadius: 4,
                        barPercentage: 0.5,
                        order: 3
                    }
                ]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, grid: { display: true, color: '#f0f0f0' } },
                    x: { grid: { display: false } }
                },
                plugins: {
                    legend: { display: true, position: 'bottom' }
                }
            }
        });
    }
</script>
