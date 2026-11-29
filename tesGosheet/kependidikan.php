<?php
$sheets = [
    'guru-pw' => ['sheet' => 'Guru PW', 'title' => 'Data Guru PW', 'startRow' => 2],
    'teknis-pw' => ['sheet' => 'Teknis PW', 'title' => 'Data Teknis PW', 'startRow' => 2],
    'gtt-ptt' => ['sheet' => 'GTT PTT', 'title' => 'Data GTT / PTT', 'startRow' => 2],
    'cuti' => ['sheet' => 'Cuti', 'title' => 'Data Cuti', 'startRow' => 2, 'columns' => [0, 1, 2, 3, 4, 5, 6, 7]],
    'masa-pensiun' => ['sheet' => 'Masa Pensiun', 'title' => 'Data Masa Pensiun', 'startRow' => 1, 'columns' => [0, 1, 2, 3]],
    'pensiun-mutasi' => ['sheet' => 'Pensiun/Mutasi', 'title' => 'Data Pensiun / Mutasi', 'startRow' => 1],
];

$sheetKey = $_GET['sheet'] ?? '';
$config = is_string($sheetKey) ? ($sheets[$sheetKey] ?? null) : null;

if ($config === null) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($config['title'] ?? 'Data Kependidikan', ENT_QUOTES, 'UTF-8') ?> - SMK Negeri 6 Jember</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container mt-5 mb-5">
        <h1 class="text-center mb-4">SMK Negeri 6 Jember</h1>
        <h4 class="text-center text-muted mb-4"><?= htmlspecialchars($config['title'] ?? 'Data Kependidikan', ENT_QUOTES, 'UTF-8') ?></h4>
        <div id="status" class="alert alert-info" role="status">Memuat data...</div>
        <div id="dataPanel" class="d-none">
            <div class="d-flex flex-column flex-md-row gap-3 justify-content-between mb-3">
                <input type="search" id="searchTable" class="form-control" placeholder="Cari data..." aria-label="Cari data" style="max-width: 420px;">
                <span class="text-muted align-self-md-center">Jumlah data: <strong id="rowCount">0</strong></span>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover" id="dataTable">
                    <thead class="table-dark"><tr id="tableHeaders"></tr></thead>
                    <tbody id="tableBody"></tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="csv.js"></script>
    <script>
        const spreadsheetId = '1EeJMx_shaydpiqJIZJey3bi7Zn2qU6cdePy4lAn11eQ';
        const configs = <?= json_encode($sheets, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const sheetKey = new URLSearchParams(window.location.search).get('sheet');
        const config = configs[sheetKey];

        function escapeHTML(value) {
            const element = document.createElement('span');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        function isNumberingRow(row) {
            const values = row.filter(value => value && value.trim());
            return values.length > 1 && values.every(value => /^\d+$/.test(value.trim()));
        }

        function getColumnLabel(header, index, config) {
            if (config.sheet === 'Cuti') {
                const cutiLabels = ['No.', 'Nama', 'Golongan', 'Keterangan', 'Tahun 2026', 'Kolom F (judul tidak tersedia)', 'Tahun 2027', 'Sisa'];
                return cutiLabels[index] || header.trim();
            }
            if (config.sheet === 'Masa Pensiun') {
                return header.trim();
            }
            return index === 0 ? 'No.' : header.trim();
        }

        function renderTable(data) {
            const headers = data[0] || [];
            const sourceRows = data.slice(config.startRow);
            const rows = sourceRows.filter(row => {
                if (!row || row.every(value => !value.trim())) return false;
                if (config.startRow === 1 && isNumberingRow(row)) return false;
                if (config.sheet === 'Masa Pensiun') return row.slice(0, 4).some(value => value.trim());
                return true;
            });
            const maxColumns = Math.max(headers.length, ...rows.map(row => row.length));
            const indices = config.columns || Array.from({ length: maxColumns }, (_, index) => index);
            const visibleIndices = indices.filter(index =>
                index < maxColumns &&
                (
                    headers[index]?.trim() ||
                    (config.sheet === 'Cuti' && data[1]?.[index]?.trim()) ||
                    rows.some(row => row[index]?.trim())
                )
            );
            const labels = visibleIndices.map(index => {
                const label = getColumnLabel(headers[index] || '', index, config);
                return label || `Kolom ${index + 1}`;
            });

            document.getElementById('tableHeaders').innerHTML = labels
                .map(label => `<th scope="col">${escapeHTML(label)}</th>`)
                .join('');
            document.getElementById('tableBody').innerHTML = rows.map(row => {
                const cells = visibleIndices.map(index => {
                    const value = row[index] || '';
                    const safeValue = escapeHTML(value);
                    if (config.sheet === 'Pensiun/Mutasi' && /^https?:\/\//i.test(value.trim())) {
                        return `<td><a href="${safeValue}" target="_blank" rel="noopener noreferrer">Lihat dokumen</a></td>`;
                    }
                    return `<td>${safeValue}</td>`;
                }).join('');
                return `<tr>${cells}</tr>`;
            }).join('');

            if (rows.length === 0) {
                document.getElementById('tableBody').innerHTML =
                    `<tr><td class="text-center" colspan="${Math.max(visibleIndices.length, 1)}">Tidak ada data.</td></tr>`;
            }

            document.getElementById('rowCount').textContent = rows.length;
            document.getElementById('status').classList.add('d-none');
            document.getElementById('dataPanel').classList.remove('d-none');
        }

        async function loadSheet() {
            if (!config) {
                throw new Error('Kategori data tidak dikenali.');
            }

            const params = new URLSearchParams({ tqx: 'out:csv', sheet: config.sheet });
            const response = await fetch(`https://docs.google.com/spreadsheets/d/${spreadsheetId}/gviz/tq?${params}`);
            if (!response.ok) {
                throw new Error(`Gagal mengambil data ${config.sheet} (HTTP ${response.status}).`);
            }

            const rows = parseCSV(await response.text());
            if (rows.length <= config.startRow) {
                throw new Error(`Sheet ${config.sheet} tidak berisi data.`);
            }
            renderTable(rows);
        }

        document.getElementById('searchTable').addEventListener('input', event => {
            const term = event.target.value.toLocaleLowerCase('id');
            document.querySelectorAll('#tableBody tr').forEach(row => {
                row.hidden = !row.textContent.toLocaleLowerCase('id').includes(term);
            });
        });

        loadSheet().catch(error => {
            console.error(error);
            const status = document.getElementById('status');
            status.className = 'alert alert-danger';
            status.textContent = `Gagal memuat data: ${error.message}`;
        });
    </script>
</body>
</html>
