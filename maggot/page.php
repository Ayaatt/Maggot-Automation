<?php
// page.php - Halaman detail biopond
// Ambil id biopond dari query string
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Dummy data, ganti dengan query database jika sudah ada
 $default_bioponds = [
    1 => [
        'name' => 'Biopond 1',
        'temperature' => 28.5,
        'humidity' => 75,
        'history' => []
    ],
    2 => [
        'name' => 'Biopond 2',
        'temperature' => 29.1,
        'humidity' => 72,
        'history' => []
    ]
];
$biopond = isset($default_bioponds[$id]) ? $default_bioponds[$id] : null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Biopond</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="container mt-4">
        <a href="index.php" class="btn btn-link mb-3">&larr; Kembali ke Dashboard</a>
        <?php if ($biopond): ?>
        <h2><?= htmlspecialchars($biopond['name']) ?></h2>
        <div class="dashboard-column mb-3" style="overflow-x:auto;">
            <h4>Sensor Data</h4>
            <div class="row mb-2">
                <div class="col-6 col-md-3">Temperature: <span
                        class="sensor-value"><?= $biopond['temperature'] ?>°C</span></div>
                <div class="col-6 col-md-3">Humidity: <span class="sensor-value"><?= $biopond['humidity'] ?>%</span>
                </div>
            </div>
        </div>
        <div class="dashboard-column mb-3" style="overflow-x:auto;">
            <h4>Grafik Historis</h4>
            <canvas id="historyChart" height="180"></canvas>
            <div class="mt-3">
                <h6>Rata-rata</h6>
                <div>Hari ini: <span id="avgDay">-</span></div>
                <div>Minggu ini: <span id="avgWeek">-</span></div>
                <div>Bulan ini: <span id="avgMonth">-</span></div>
            </div>
        </div>
        <div class="dashboard-column mb-3" style="overflow-x:auto;">
            <h4>Feeding Control</h4>
            <button class="btn btn-primary btn-lg w-100 mb-3">Feed Now</button>
            <div class="form-group mb-3">
                <label>Feeding Schedule</label>
                <input type="time" class="form-control mb-2">
                <button class="btn btn-secondary w-100">Set Schedule</button>
            </div>
            <h4 class="mt-4">System Status</h4>
            <div class="mb-2">
                <h6>Feeding System</h6>
                <span class="badge bg-success">Active</span>
            </div>
            <div class="mb-2">
                <h6>Last Fed</h6>
                <span>Today 14:30</span>
            </div>
            <div class="mb-2">
                <h6>Next Feeding</h6>
                <span>Today 18:00</span>
            </div>
        </div>
        <script>
        // Dummy chart
        const labels = ["00:00", "06:00", "12:00", "18:00"];
        const data = [<?= $biopond['temperature'] ?>, <?= $biopond['temperature']+0.5 ?>,
            <?= $biopond['temperature']-0.3 ?>, <?= $biopond['temperature']+0.2 ?>
        ];
        const ctx = document.getElementById('historyChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Temperature',
                    data: data,
                    borderColor: 'rgba(54, 162, 235, 1)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false
                    }
                }
            }
        });
        document.getElementById('avgDay').innerText = '<?= $biopond['temperature'] ?>°C';
        document.getElementById('avgWeek').innerText = '<?= $biopond['temperature'] ?>°C';
        document.getElementById('avgMonth').innerText = '<?= $biopond['temperature'] ?>°C';
        </script>
        <?php else: ?>
        <div class="alert alert-danger">Biopond tidak ditemukan.</div>
        <?php endif; ?>
    </div>
</body>

</html>