<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kependidikan - SMK Negeri 6 Jember</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container mt-5 mb-5">
        <h1 class="text-center mb-4">SMK Negeri 6 Jember</h1>
        <h4 class="text-center text-muted mb-4">Data Kependidikan</h4>

        <section class="card chart-card mb-4">
            <div class="card-body">
                <h5 class="card-title text-center">Statistik Tenaga Kependidikan</h5>
                <div class="chart-container">
                    <canvas id="kependidikanChart"></canvas>
                </div>
                <div class="chart-legend text-center mt-3">
                    <span class="legend-item d-inline-block me-3">Teknis PW: <strong id="countTeknisChart">0</strong> Orang</span>
                    <span class="legend-item d-inline-block">PTT: <strong id="countPttChart">0</strong> Orang</span>
                </div>
            </div>
        </section>

        <ul class="nav nav-tabs mb-4" id="kependidikanTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="teknis-tab" data-bs-toggle="tab" data-bs-target="#teknis" type="button" role="tab">
                    Data Teknis PW
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="ptt-tab" data-bs-toggle="tab" data-bs-target="#ptt" type="button" role="tab">
                    Data PTT
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <section class="tab-pane fade show active" id="teknis" role="tabpanel">
                <div class="info-card pppk mb-3">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Data Teknis PW</h5>
                            <p class="mb-0">Tenaga Teknis PPPK Paruh Waktu</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h4 class="mb-0">Total: <span id="countTeknis">0</span> Orang</h4>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <input type="search" id="searchTeknis" class="form-control" placeholder="Cari data teknis..." aria-label="Cari data teknis">
                </div>
                <div id="statusTeknis" class="alert alert-info" role="status">Memuat data...</div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark"><tr id="headersTeknis"></tr></thead>
                        <tbody id="bodyTeknis"></tbody>
                    </table>
                </div>
            </section>
            <section class="tab-pane fade" id="ptt" role="tabpanel">
                <div class="info-card pns mb-3">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Data PTT</h5>
                            <p class="mb-0">Pegawai Tidak Tetap</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h4 class="mb-0">Total: <span id="countPTT">0</span> Orang</h4>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <input type="search" id="searchPTT" class="form-control" placeholder="Cari data PTT..." aria-label="Cari data PTT">
                </div>
                <div id="statusPTT" class="alert alert-info" role="status">Memuat data...</div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark"><tr id="headersPTT"></tr></thead>
                        <tbody id="bodyPTT"></tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="csv.js"></script>
    <script>
        const spreadsheetId = '1EeJMx_shaydpiqJIZJey3bi7Zn2qU6cdePy4lAn11eQ';
        const sheets = {
            teknis: {
                name: 'Teknis PW',
                headersId: 'headersTeknis',
                bodyId: 'bodyTeknis',
                countId: 'countTeknis',
                statusId: 'statusTeknis',
                startRow: 2,
                filter: () => true
            },
            ptt: {
                name: 'GTT PTT',
                headersId: 'headersPTT',
                bodyId: 'bodyPTT',
                countId: 'countPTT',
                statusId: 'statusPTT',
                startRow: 2,
                filter: row => row[4]?.trim().toUpperCase() === 'PTT'
            }
        };
        const sheetData = { teknis: [], ptt: [] };
        let chartInstance = null;

        function escapeHTML(value) {
            const element = document.createElement('span');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        function isNumberingRow(row) {
            const values = row.filter(value => value && value.trim());
            return values.length > 1 && values.every(value => /^\d+$/.test(value.trim()));
        }

        function getDataRows(data, sheet) {
            return data.slice(sheet.startRow).filter(row =>
                row &&
                row.some(value => value.trim()) &&
                !isNumberingRow(row) &&
                sheet.filter(row)
            );
        }

        function displaySheet(data, sheet) {
            const rows = getDataRows(data, sheet);
            const headers = data[0] || [];
            const maxColumns = Math.max(headers.length, ...rows.map(row => row.length));
            const columns = Array.from({ length: maxColumns }, (_, index) => index)
                .filter(index => headers[index]?.trim() || rows.some(row => row[index]?.trim()));

            document.getElementById(sheet.headersId).innerHTML = columns.map(index => {
                const label = index === 0 ? 'No.' : headers[index]?.trim() || `Kolom ${index + 1}`;
                return `<th scope="col">${escapeHTML(label)}</th>`;
            }).join('');
            document.getElementById(sheet.bodyId).innerHTML = rows.length > 0
                ? rows.map(row => `<tr>${columns.map(index => `<td>${escapeHTML(row[index] || '')}</td>`).join('')}</tr>`).join('')
                : `<tr><td class="text-center" colspan="${Math.max(columns.length, 1)}">Tidak ada data.</td></tr>`;
            document.getElementById(sheet.countId).textContent = rows.length;
            document.getElementById(sheet.statusId).classList.add('d-none');
        }

        function updateChart() {
            const teknisCount = getDataRows(sheetData.teknis, sheets.teknis).length;
            const pttCount = getDataRows(sheetData.ptt, sheets.ptt).length;
            document.getElementById('countTeknisChart').textContent = teknisCount;
            document.getElementById('countPttChart').textContent = pttCount;

            if (chartInstance) chartInstance.destroy();
            chartInstance = new Chart(document.getElementById('kependidikanChart'), {
                type: 'pie',
                data: {
                    labels: ['Teknis PW', 'PTT'],
                    datasets: [{
                        data: [teknisCount, pttCount],
                        backgroundColor: ['#ee0979', '#11998e'],
                        borderColor: ['#ff6a00', '#38ef7d'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }

        async function loadSheet(key) {
            const sheet = sheets[key];
            const status = document.getElementById(sheet.statusId);
            try {
                const params = new URLSearchParams({ tqx: 'out:csv', sheet: sheet.name });
                const response = await fetch(`https://docs.google.com/spreadsheets/d/${spreadsheetId}/gviz/tq?${params}`);
                if (!response.ok) {
                    throw new Error(`Gagal mengambil data ${sheet.name} (HTTP ${response.status}).`);
                }
                const data = parseCSV(await response.text());
                if (data.length <= sheet.startRow) {
                    throw new Error(`Sheet ${sheet.name} tidak berisi data.`);
                }

                sheetData[key] = data;
                displaySheet(data, sheet);
                updateChart();
            } catch (error) {
                console.error(error);
                status.className = 'alert alert-danger';
                status.textContent = `Gagal memuat data: ${error.message}`;
            }
        }

        function filterTable(key, query) {
            const term = query.toLocaleLowerCase('id');
            document.querySelectorAll(`#body${key} tr`).forEach(row => {
                row.hidden = !row.textContent.toLocaleLowerCase('id').includes(term);
            });
        }

        document.getElementById('searchTeknis').addEventListener('input', event => filterTable('Teknis', event.target.value));
        document.getElementById('searchPTT').addEventListener('input', event => filterTable('PTT', event.target.value));
        loadSheet('teknis');
        loadSheet('ptt');
    </script>
</body>
</html>
