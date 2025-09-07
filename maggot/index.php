<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maggot Monitoring Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .biopond-toggle {
        margin: 20px 0;
    }

    .dashboard-column {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        min-height: 400px;
    }

    .sensor-value {
        font-size: 24px;
        font-weight: bold;
    }
    </style>
</head>

<body>
    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
            <h2 class="mb-0">Maggot Monitoring System</h2>
            <div class="d-flex align-items-center gap-2">
                <select class="form-select" id="selectBiopond" style="min-width:180px;"></select>
                <button class="btn btn-success" id="addBiopondBtn">+ Tambah Biopond</button>
            </div>
        </div>
        <div id="dashboardGrid" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-4">
            <!-- Biopond cards will be injected here -->
        </div>
        <div id="biopondDetail" style="display:none;"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    // Dummy data biopond
    let bioponds = [
    { id: 1, name: 'Biopond 1', data: { temperature: 28.5, humidity: 75, history: [] } },
    { id: 2, name: 'Biopond 2', data: { temperature: 29.1, humidity: 72, history: [] } }
    ];
    let selectedBiopond = null;

    function renderSelectBiopond() {
    const select = document.getElementById('selectBiopond');
    select.innerHTML = '';
    bioponds.forEach(bp => {
    const opt = document.createElement('option');
    opt.value = bp.id;
    opt.textContent = bp.name;
    select.appendChild(opt);
    });
    select.value = selectedBiopond || (bioponds[0] && bioponds[0].id);
    }

    function renderDashboardGrid() {
    const grid = document.getElementById('dashboardGrid');
    grid.innerHTML = '';
    bioponds.forEach(bp => {
    const col = document.createElement('div');
    col.className = 'col';
    col.innerHTML = `
    <div class="card h-100 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="card-title mb-0">${bp.name}</h5>
                <a class="btn btn-sm btn-outline-primary" href="page.php?id=${bp.id}">Detail</a>
            </div>
            <div class="mb-2">Suhu: <b>${bp.data.temperature}°C</b></div>
            <div class="mb-2">Humidity: <b>${bp.data.humidity}%</b></div>
        </div>
    </div>
    `;
    grid.appendChild(col);
    });
    }

    function showDetail(id) {
    selectedBiopond = id;
    document.getElementById('dashboardGrid').style.display = 'none';
    document.getElementById('biopondDetail').style.display = '';
    renderBiopondDetail();
    renderSelectBiopond();
    }

    function renderBiopondDetail() {
    const bp = bioponds.find(b => b.id == selectedBiopond);
    if (!bp) return;
    document.getElementById('biopondDetail').innerHTML = `
    <div class="mb-3">
        <button class="btn btn-link" onclick="backToDashboard()">&larr; Kembali ke Dashboard</button>
    </div>
    <div class="dashboard-column mb-3" style="overflow-x:auto;">
        <h4>Sensor Data</h4>
        <div class="row mb-2">
            <div class="col-6 col-md-3">Temperature: <span class="sensor-value">${bp.data.temperature}°C</span></div>
            <div class="col-6 col-md-3">Humidity: <span class="sensor-value">${bp.data.humidity}%</span></div>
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
    `;
    renderChart(bp);
    }

    function backToDashboard() {
    document.getElementById('dashboardGrid').style.display = '';
    document.getElementById('biopondDetail').style.display = 'none';
    selectedBiopond = null;
    renderSelectBiopond();
    }

    document.getElementById('addBiopondBtn').onclick = function() {
    const name = prompt('Nama Biopond baru:');
    if (name) {
    const newId = bioponds.length ? Math.max(...bioponds.map(b => b.id)) + 1 : 1;
    bioponds.push({ id: newId, name, data: { temperature: 0, humidity: 0, history: [] } });
    renderSelectBiopond();
    renderDashboardGrid();
    }
    };

    document.getElementById('selectBiopond').onchange = function() {
    window.location.href = 'page.php?id=' + this.value;
    };

    function renderChart(bp) {
    // Dummy data
    const labels = ["00:00", "06:00", "12:00", "18:00"];
    const data = [28.5, 29.0, 28.7, 28.9];
    const ctx = document.getElementById('historyChart').getContext('2d');
    if (window.historyChart) window.historyChart.destroy();
    window.historyChart = new Chart(ctx, {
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
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: false } }
    }
    });
    // Dummy avg
    document.getElementById('avgDay').innerText = '28.8°C';
    document.getElementById('avgWeek').innerText = '28.7°C';
    document.getElementById('avgMonth').innerText = '28.6°C';
    }

    // Initial render
    renderSelectBiopond();
    renderDashboardGrid();
    // Dummy avg
    document.getElementById('avgDay').innerText = '28.8°C';
    document.getElementById('avgWeek').innerText = '28.7°C';
    document.getElementById('avgMonth').innerText = '28.6°C';
    }

    // Initial render
    renderBiopondList();
    renderBiopondDetail();
    </script>
</body>

</html>