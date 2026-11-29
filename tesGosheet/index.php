<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data PNS & PPPK - SMK Negeri 6 Jember</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, 'Roboto', 'Helvetica Neue', Arial, sans-serif;
        }
        .info-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            font-family: var(--font-family);
        }
        .info-card.pns {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        .info-card.pppk {
            background: linear-gradient(135deg, #ee0979 0%, #ff6a00 100%);
        }
        .info-card h5 {
            font-size: 1.1rem;
            font-weight: 600;
        }
        .info-card h4 {
            font-size: 1.25rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4">
                    <i class="fas fa-school me-2"></i>SMK Negeri 6 Jember
                </h1>
                <h4 class="text-center text-muted mb-4">Data Kepegawaian - Tahun Pelajaran 2025/2026</h4>
                
                <!-- Pie Chart - Statistik Kepegawaian -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card chart-card">
                            <div class="card-body">
                                <h5 class="card-title text-center mb-3">
                                    <i class="fas fa-chart-pie me-2"></i>Statistik Kepegawaian
                                </h5>
                                <div class="chart-container">
                                    <canvas id="pegawaiChart"></canvas>
                                </div>
                                <div class="chart-legend text-center mt-3">
                                    <div class="legend-item d-inline-block me-3">
                                        <span class="legend-color pns-color"></span>
                                        <span>PNS: <strong id="legendPNS">0</strong> Orang</span>
                                    </div>
                                    <div class="legend-item d-inline-block">
                                        <span class="legend-color pppk-color"></span>
                                        <span>PPPK: <strong id="legendPPPK">0</strong> Orang</span>
                                    </div>
                                    <div class="legend-item d-inline-block me-3">
                                        <span class="legend-color pppk-pw-color"></span>
                                        <span>PPPK PW: <strong id="legendPPPKPW">0</strong> Orang</span>
                                    </div>
                                    <div class="legend-item d-inline-block">
                                        <span class="legend-color gtt-color"></span>
                                        <span>GTT: <strong id="legendGTT">0</strong> Orang</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tab Navigation -->
                <ul class="nav nav-tabs mb-4" id="sheetTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pns-tab" data-bs-toggle="tab" data-bs-target="#pns" type="button" role="tab">
                            <i class="fas fa-user-tie me-2"></i> Data PNS
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pppk-tab" data-bs-toggle="tab" data-bs-target="#pppk" type="button" role="tab">
                            <i class="fas fa-user-clock me-2"></i> Data PPPK
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pppkpw-tab" data-bs-toggle="tab" data-bs-target="#pppkpw" type="button" role="tab">
                            <i class="fas fa-user-clock me-2"></i> Data PPPK PW
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="gtt-tab" data-bs-toggle="tab" data-bs-target="#gtt" type="button" role="tab">
                            <i class="fas fa-user-clock me-2"></i> Data GTT
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="sheetTabContent">
                    <div class="tab-pane fade show active" id="pns" role="tabpanel">
                        <div class="info-card pns mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5><i class="fas fa-users me-2"></i>Data PNS</h5>
                                    <p class="mb-0">Tenaga Pendidik (Guru) SMK Negeri 6 Jember</p>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <h4 class="mb-0">Total: <span id="countPNS">0</span> Orang</h4>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="text" id="searchPNS" class="form-control" placeholder="Cari berdasarkan NIP atau Nama..." onkeyup="filterTable('PNS')">
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tablePNS">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center" style="width: 50px;">No.</th>
                                        <th>NIP</th>
                                        <th>Gol (Pangkat)</th>
                                        <th>Nama</th>
                                        <th>Tempat/Tgl Lahir</th>
                                        <th>Pendidikan</th>
                                        <th>TMT di Sekolah Ini</th>
                                        <th>Alamat</th>
                                    </tr>
                                </thead>
                                <tbody id="bodyPNS">
                                    <tr><td class="text-center" colspan="8">Memuat data PNS...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pppk" role="tabpanel">
                        <div class="info-card pppk mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5><i class="fas fa-users me-2"></i>Data PPPK</h5>
                                    <p class="mb-0">Guru PPPK SMK Negeri 6 Jember</p>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <h4 class="mb-0">Total: <span id="countPPPK">0</span> Orang</h4>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="text" id="searchPPPK" class="form-control" placeholder="Cari berdasarkan NIP atau Nama..." onkeyup="filterTable('PPPK')">
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tablePPPK">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center" style="width: 50px;">No.</th>
                                        <th>Nama</th>
                                        <th>JK</th>
                                        <th>Tempat/Tgl Lahir</th>
                                        <th>NIP</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Pendidikan</th>
                                        <th>TMT Tugas</th>
                                        <th>Sertifikasi</th>
                                        <th>Alamat</th>
                                    </tr>
                                </thead>
                                <tbody id="bodyPPPK">
                                    <tr><td class="text-center" colspan="10">Memuat data PPPK...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pppkpw" role="tabpanel">
                        <div class="info-card pppk mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5><i class="fas fa-users me-2"></i>Data PPPK PW</h5>
                                    <p class="mb-0">Tenaga Pendidik PPPK Paruh Waktu SMK Negeri 6 Jember</p>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <h4 class="mb-0">Total: <span id="countPPPKPW">0</span> Orang</h4>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="text" id="searchPPPKPW" class="form-control" placeholder="Cari berdasarkan NIP atau Nama..." onkeyup="filterTable('PPPKPW')">
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tablePPPKPW">
                                <thead class="table-dark"><tr id="headersPPPKPW"></tr></thead>
                                <tbody id="bodyPPPKPW"><tr><td class="text-center" colspan="16">Memuat data PPPK PW...</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="gtt" role="tabpanel">
                        <div class="info-card pns mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5><i class="fas fa-users me-2"></i>Data GTT</h5>
                                    <p class="mb-0">Guru Tidak Tetap SMK Negeri 6 Jember</p>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <h4 class="mb-0">Total: <span id="countGTT">0</span> Orang</h4>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="text" id="searchGTT" class="form-control" placeholder="Cari berdasarkan nama..." onkeyup="filterTable('GTT')">
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tableGTT">
                                <thead class="table-dark"><tr id="headersGTT"></tr></thead>
                                <tbody id="bodyGTT"><tr><td class="text-center" colspan="14">Memuat data GTT...</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted">Data terakhir diperbarui: <span id="lastUpdate">-</span></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="csv.js"></script>
    <script>
        // Spreadsheet ID dari Google Sheets
        const spreadsheetId = '1EeJMx_shaydpiqJIZJey3bi7Zn2qU6cdePy4lAn11eQ';
        
        let pnsData = [];
        let pppkData = [];
        let pppkPwData = [];
        let gttData = [];

        // URL untuk mengambil data dari sheet spesifik
        function getSheetUrl(sheetName) {
            const params = new URLSearchParams({ tqx: 'out:csv', sheet: sheetName });
            return `https://docs.google.com/spreadsheets/d/${spreadsheetId}/gviz/tq?${params}`;
        }

        const sheetViews = {
            'PNS': { bodyId: 'bodyPNS', countId: 'countPNS' },
            'PPPK': { bodyId: 'bodyPPPK', countId: 'countPPPK' },
            'Guru PW': { bodyId: 'bodyPPPKPW', countId: 'countPPPKPW', headerId: 'headersPPPKPW' },
            'GTT PTT': { bodyId: 'bodyGTT', countId: 'countGTT', headerId: 'headersGTT' }
        };

        async function loadSheet(sheetName) {
            const url = getSheetUrl(sheetName);
            const view = sheetViews[sheetName];

            if (!view) {
                throw new Error(`Tampilan data ${sheetName} tidak tersedia.`);
            }

            try {
                const response = await fetch(url);
                if (!response.ok) {
                    throw new Error(`Gagal mengambil data ${sheetName} (HTTP ${response.status}).`);
                }
                const csvText = await response.text();
                const data = parseCSV(csvText);
                
                if (data.length > 0) {
                    if (sheetName === 'PNS') {
                        pnsData = data;
                        displayPNS(data, view.bodyId, view.countId);
                    } else if (sheetName === 'PPPK') {
                        pppkData = data;
                        displayPPPK(data, view.bodyId, view.countId);
                    } else if (sheetName === 'Guru PW') {
                        pppkPwData = data;
                        displayRawSheet(data, view.bodyId, view.countId, view.headerId);
                    } else {
                        gttData = data;
                        displayRawSheet(data, view.bodyId, view.countId, view.headerId, row => row[4]?.trim().toUpperCase() === 'GTT');
                    }
                    document.getElementById('lastUpdate').textContent = new Date().toLocaleString('id-ID');
                    updateChart();
                } else {
                    document.getElementById(view.bodyId).innerHTML =
                        `<tr><td class="text-center text-warning" colspan="100">Data ${sheetName} tidak ditemukan</td></tr>`;
                }
            } catch (error) {
                console.error('Error:', error);
                document.getElementById(view.bodyId).innerHTML =
                    `<tr><td class="text-center text-danger" colspan="100">Error: ${error.message}</td></tr>`;
            }
        }

        function isNumberingRow(row) {
            const values = row.filter(value => value && value.trim());
            return values.length > 1 && values.every(value => /^\d+$/.test(value.trim()));
        }

        function getSimpleSheetRows(rawData, filter = () => true) {
            return rawData.slice(2).filter(row =>
                row &&
                row.some(value => value.trim()) &&
                !isNumberingRow(row) &&
                filter(row)
            );
        }

        function displayRawSheet(rawData, bodyId, countId, headerId, filter = () => true) {
            const rows = getSimpleSheetRows(rawData, filter);
            const headers = rawData[0] || [];
            const maxColumns = Math.max(headers.length, ...rows.map(row => row.length));
            const columns = Array.from({ length: maxColumns }, (_, index) => index)
                .filter(index => headers[index]?.trim() || rows.some(row => row[index]?.trim()));

            document.getElementById(headerId).innerHTML = columns.map(index => {
                const label = index === 0 ? 'No.' : headers[index]?.trim() || `Kolom ${index + 1}`;
                return `<th scope="col">${escapeHTML(label)}</th>`;
            }).join('');
            document.getElementById(bodyId).innerHTML = rows.length > 0
                ? rows.map(row => `<tr>${columns.map(index => `<td>${escapeHTML(row[index] || '')}</td>`).join('')}</tr>`).join('')
                : `<tr><td class="text-center" colspan="${Math.max(columns.length, 1)}">Tidak ada data.</td></tr>`;
            document.getElementById(countId).textContent = rows.length;
        }

        // Fungsi parsing untuk PPPK - struktur kolom CSV aktual:
        // 0:No 1:Nama 2:JK 3:Tempat, Tgl Lahir 4:NIP 5:NUPTK 6:NIK
        // 7-10:Mengajar Mapel I-IV 11:Pendidikan Tertinggi 12:TMT Melaksanakan Tugas
        // 13:Sertifikasi Mapel/Tahun 14:Alamat 15:No. Telepon
        function parsePPPKEdited(rawData) {
            const records = [];
            let currentRecord = null;

            for (let i = 1; i < rawData.length; i++) {
                const row = rawData[i];
                if (!row || row.length < 2) continue;

                const no = row[0] ? row[0].trim() : '';

                if (isNumberingRow(row)) {
                    continue;
                }

                // Stop di baris rekap/footer (P : 29, L : 20, dll)
                if (row[1] && /^[PLG]\s*:/i.test(row[1].trim())) {
                    break;
                }

                const isBarisUtama = no !== '' && !isNaN(parseInt(no)) && row[1] && row[1].trim() && !/^\d+$/.test(row[1].trim().replace(/\s+/g, ''));
                const isKelanjutan = !isBarisUtama && currentRecord && row[1] && row[1].trim();

                if (isBarisUtama) {
                    if (currentRecord) {
                        records.push(currentRecord);
                    }
                    currentRecord = {
                        no: no,
                        nama: row[1] ? row[1].trim() : '',
                        jk: row[2] ? row[2].trim() : '',
                        ttl: row[3] ? row[3].trim() : '',
                        nip: row[4] ? row[4].trim() : '',
                        mapel: [row[7], row[8], row[9], row[10]].filter(v => v && v.trim()).map(v => v.trim()).join('\n'),
                        pendidikan: row[11] ? row[11].trim() : '',
                        tmt: row[12] ? row[12].trim() : '',
                        sertifikasi: row[13] ? row[13].trim() : '',
                        alamat: row[14] ? row[14].trim() : ''
                    };
                }
                // Baris kelanjutan (no kosong): NIP di kolom 1, sisanya kolom sama
                else if (isKelanjutan) {
                    const val = row[1].trim().replace(/\s+/g, '');
                    if (!currentRecord.nip && /^\d+$/.test(val) && val.length >= 18 && !/^\d{2}-/.test(val)) {
                        currentRecord.nip = row[1].trim();
                    } else {
                        for (const [idx, field] of [[7,'mapel'],[8,'mapel'],[9,'mapel'],[10,'mapel'],[11,'pendidikan'],[12,'tmt'],[13,'sertifikasi'],[14,'alamat']]) {
                            if (row[idx] && row[idx].trim()) {
                                currentRecord[field] = currentRecord[field] ? currentRecord[field] + '\n' + row[idx].trim() : row[idx].trim();
                            }
                        }
                    }
                }
            }

            if (currentRecord) {
                records.push(currentRecord);
            }

            return records;
        }

        function parsePPPKLama(rawData) {
            const records = [];
            let currentRecord = null;
            let nipRowCount = 0;
            
            for (let i = 1; i < rawData.length; i++) {
                const row = rawData[i];
                if (!row || row.length < 2) continue;
                
                const no = row[0] ? row[0].trim() : '';
                
                // Skip baris header duplikat
                if (no === '' && row[1] && row[1].toLowerCase().includes('nama')) {
                    continue;
                }
                
                // Skip baris kosong atau footer
                if (!no && !row[1]) continue;
                
                // Jika ada nomor urut, mulai record baru
                if (no && !isNaN(parseInt(no))) {
                    if (currentRecord) {
                        records.push(currentRecord);
                    }
                    currentRecord = {
                        no: no,
                        nama: '',
                        nip: '',
                        ttl: '',
                        mapel: '',
                        pendidikan: '',
                        tmt: '',
                        sertifikasi: '',
                        jk: '',
                        alamat: ''
                    };
                    nipRowCount = 0;
                    
                    // Kolom 1: Nama (baris pertama - ada No)
                    currentRecord.nama = row[1] ? row[1].trim() : '';
                    // Kolom 2: NIP masih kosong, akan diisi di baris continuation
                    currentRecord.nip = '';
                    // Kolom 3: TTL
                    currentRecord.ttl = row[2] ? row[2].trim() : '';
                    // Kolom 4: Mata Pelajaran
                    currentRecord.mapel = row[3] ? row[3].trim() : '';
                    // Kolom 5: Pendidikan (dari kolom E - row[4])
                    currentRecord.pendidikan = row[4] ? row[4].trim() : '';
                    // Kolom 6: TMT Tugas (dari kolom F - row[5])
                    currentRecord.tmt = row[5] ? row[5].trim() : '';
                    // Kolom 7: Sertifikasi
                    currentRecord.sertifikasi = row[7] ? row[7].trim() : '';
                    // Kolom 8: JK
                    currentRecord.jk = row[8] ? row[8].trim() : '';
                    // Kolom 9: Alamat
                    currentRecord.alamat = row[9] ? row[9].trim() : '';
                }  
                // Jika tidak ada nomor (baris kelanjutan - baris ke 2 di bawah nama berisi NIP)
                else if (currentRecord) {
                    // Kolom 1: NIP (hanya ambil dari baris pertama setelah Nama - baris ke-2)
                    nipRowCount++;
                    if (nipRowCount === 1 && row[1] && row[1].trim()) {
                        const val = row[1].trim().replace(/\s+/g, '');
                        // Cek apakah ini NIP (angka lebih dari 10 digit)
                        if (/^\d+$/.test(val) && val.length > 10) {
                            currentRecord.nip = val;
                        }
                    }
                    // Baris ketiga dan seterusnya adalah NUPTK, jangan overwrite NIP
                    else if (nipRowCount > 1) {
                        // Ini adalah baris NUPTK, abaikan untuk NIP
                    }
                    // Kolom 2: TTL (tanggal lahir) - gabungkan dari baris continuation (C7, C8)
                    if (row[2] && row[2].trim()) {
                        currentRecord.ttl += ' ' + row[2].trim();
                    }
                    // Kolom 3: Mata Pelajaran (baris kelanjutan)
                    if (row[3] && row[3].trim()) {
                        currentRecord.mapel += '\n' + row[3].trim();
                    }
                    // Kolom 4: Pendidikan (baris kelanjutan dari E7)
                    if (row[4] && row[4].trim() && !currentRecord.pendidikan) {
                        currentRecord.pendidikan = row[4].trim();
                    } else if (row[4] && row[4].trim()) {
                        currentRecord.pendidikan += ' ' + row[4].trim();
                    }
                    // Kolom 6: TMT (baris kelanjutan dari F7)
                    if (row[5] && row[5].trim() && !currentRecord.tmt) {
                        currentRecord.tmt = row[5].trim();
                    } else if (row[5] && row[5].trim()) {
                        currentRecord.tmt += ' ' + row[5].trim();
                    }
                    // Kolom 8: Alamat (bisa lebih dari 1 baris)
                    if (row[8] && row[8].trim()) {
                        currentRecord.alamat += ' ' + row[8].trim();
                    }
                }
            }
            
            if (currentRecord) {
                records.push(currentRecord);
            }
            
            return records;
        }

        function displayPNS(data, bodyId, countId) {
            // Parse data dengan logika khusus - menggabungkan baris yang belong together
            const records = parsePNSEdited(data);
            
            let bodyHTML = '';
            
            records.forEach(record => {
                bodyHTML += `<tr>
                    <td class="text-center">${record.no}</td>
                    <td class="nip-cell">${escapeHTML(record.nip)}</td>
                    <td>${escapeHTML(record.pangkat)}</td>
                    <td class="nama-cell">${escapeHTML(record.nama)}</td>
                    <td>${escapeHTML(record.ttl)}</td>
                    <td>${escapeHTML(record.pendidikan)}</td>
                    <td>${escapeHTML(record.tmtSekolah || '')}</td>
                    <td>${escapeHTML(record.alamat)}</td>
                </tr>`;
            });

            if (bodyHTML === '') {
                bodyHTML = '<tr><td class="text-center" colspan="8">Tidak ada data PNS</td></tr>';
            }

            document.getElementById(bodyId).innerHTML = bodyHTML;
            document.getElementById(countId).textContent = records.length;
        }

        // Fungsi parsing untuk PNS - struktur kolom CSV aktual:
        // 0:No 1:Nama 2:JK 3:Tempat, Tgl Lahir 4:NIP 5:NUPTK 6:NIK 7:Pangkat/Gol.
        // 8/9/10:Jabatan & TMT jabatan 11/12:CPNS Gol/TMT 13:Pendidikan 14:Karpeg
        // 15:Alamat 16:No. Telp 17:TMT di SMKN 6
        function parsePNSEdited(rawData) {
            const records = [];
            let currentRecord = null;

            for (let i = 1; i < rawData.length; i++) {
                const row = rawData[i];
                if (!row || row.length < 2) continue;

                const no = row[0] ? row[0].trim() : '';

                if (isNumberingRow(row)) {
                    continue;
                }

                // Stop di baris rekap/footer (P : 14, TOTAL : 107, dll)
                if (row[1] && /^[PLG]\s*:|TOTAL\s*:/i.test(row[1].trim())) {
                    break;
                }

                const isBarisUtama = no !== '' && !isNaN(parseInt(no)) && row[1] && row[1].trim() && !/^\d+$/.test(row[1].trim().replace(/\s+/g, ''));
                const isKelanjutan = !isBarisUtama && currentRecord && row[1] && row[1].trim();

                if (isBarisUtama) {
                    if (currentRecord) {
                        records.push(currentRecord);
                    }
                    currentRecord = {
                        no: no,
                        nama: row[1] ? row[1].trim() : '',
                        jk: row[2] ? row[2].trim() : '',
                        ttl: row[3] ? row[3].trim() : '',
                        nip: row[4] ? row[4].trim() : '',
                        pangkat: row[7] ? row[7].trim() : '',
                        jabatan: (row[9] || row[8] || '').trim(),
                        tmtJabatan: row[10] ? row[10].trim() : '',
                        pendidikan: row[13] ? row[13].trim() : '',
                        alamat: row[15] ? row[15].trim() : '',
                        tmtSekolah: row[17] ? row[17].trim() : ''
                    };

                    // Beberapa baris: jabatan dan pendidikan bisa terisi pada kolom 8/10
                    if (!currentRecord.jabatan && row[8] && /^\d/.test(row[8].trim())) {
                        currentRecord.jabatan = row[8].trim();
                    }
                }
                // Baris kelanjutan (no kosong): NIP di kolom 1, sisanya kolom sama
                else if (isKelanjutan) {
                    const val = row[1].trim().replace(/\s+/g, '');
                    if (!currentRecord.nip && /^\d+$/.test(val) && val.length >= 18 && !/^\d{2}-/.test(val)) {
                        currentRecord.nip = row[1].trim();
                    } else if (row[7] && row[7].trim() && !currentRecord.pangkat) {
                        currentRecord.pangkat = row[7].trim();
                    } else if (row[9] && row[9].trim() && !currentRecord.jabatan) {
                        currentRecord.jabatan = row[9].trim();
                    } else if (row[10] && row[10].trim() && !currentRecord.tmtJabatan) {
                        currentRecord.tmtJabatan = row[10].trim();
                    } else if (row[13] && row[13].trim()) {
                        currentRecord.pendidikan += ' ' + row[13].trim();
                    } else if (row[15] && row[15].trim()) {
                        currentRecord.alamat += ' ' + row[15].trim();
                    } else if (row[17] && row[17].trim() && !currentRecord.tmtSekolah) {
                        currentRecord.tmtSekolah = row[17].trim();
                    } else if (row[11] && row[11].trim() && !currentRecord.cpns) {
                        currentRecord.cpns = row[11].trim();
                    } else if (row[12] && row[12].trim() && !currentRecord.tmtCpns) {
                        currentRecord.tmtCpns = row[12].trim();
                    }
                }
            }

            if (currentRecord) {
                records.push(currentRecord);
            }

            return records;
        }

        function parsePNSLama(rawData) {
            const records = [];
            let currentRecord = null;
            let nipRowCount = 0;
            
            for (let i = 1; i < rawData.length; i++) {
                const row = rawData[i];
                if (!row || row.length < 2) continue;
                
                const no = row[0] ? row[0].trim() : '';
                
                // Skip baris header duplikat
                if (no === '' && row[1] && row[1].toLowerCase().includes('nama')) {
                    continue;
                }
                
                // Skip baris kosong atau footer
                if (!no && !row[1]) continue;
                
                // Jika ada nomor urut, mulai record baru
                if (no && !isNaN(parseInt(no))) {
                    if (currentRecord) {
                        records.push(currentRecord);
                    }
                    currentRecord = {
                        no: no,
                        nama: '',
                        nip: '',
                        ttl: '',
                        pendidikan: '',
                        alamat: '',
                        tmt: ''
                    };
                    nipRowCount = 0;
                    
                    // Kolom 1: Nama (baris pertama - ada No)
                    currentRecord.nama = row[1] ? row[1].trim() : '';
                    // Kolom 2: NIP masih kosong, akan diisi di baris continuation
                    currentRecord.nip = '';
                    // Kolom 3: TTL (dari kolom C - sejajar dengan NIP)
                    currentRecord.ttl = row[2] ? row[2].trim() : '';
                    // Kolom 4: Pendidikan (dari kolom H)
                    currentRecord.pendidikan = row[7] ? row[7].trim() : '';
                    // Kolom 5: Alamat (dari kolom J)
                    currentRecord.alamat = row[9] ? row[9].trim() : '';
                    // Kolom 6: TMT (dari kolom K)
                    currentRecord.tmt = row[10] ? row[10].trim() : '';
                } 
                // Jika tidak ada nomor (baris kelanjutan - baris ke 2 di bawah nama berisi NIP)
                else if (currentRecord) {
                    // Kolom 1: NIP (hanya ambil dari baris pertama setelah Nama - baris ke-2)
                    nipRowCount++;
                    if (nipRowCount === 1 && row[1] && row[1].trim()) {
                        const val = row[1].trim().replace(/\s+/g, '');
                        // Cek apakah ini NIP (angka lebih dari 10 digit)
                        if (/^\d+$/.test(val) && val.length > 10) {
                            currentRecord.nip = val;
                        } else {
                            // Mungkin data lanjutan dari nama
                            currentRecord.nama += ' ' + row[1].trim();
                        }
                    }
                    // Baris ketiga dan seterusnya adalah NUPTK, jangan overwrite NIP
                    else if (nipRowCount > 1) {
                        // Ini adalah baris NUPTK, abaikan untuk NIP
                    }
                    // Kolom 2: TTL (tanggal lahir) - gabungkan dari baris continuation (C6, C7)
                    if (row[2] && row[2].trim()) {
                        currentRecord.ttl += ' ' + row[2].trim();
                    }
                    // Kolom 4: Pendidikan (baris kelanjutan dari H7)
                    if (row[7] && row[7].trim() && !currentRecord.pendidikan) {
                        currentRecord.pendidikan = row[7].trim();
                    } else if (row[7] && row[7].trim()) {
                        currentRecord.pendidikan += ' ' + row[7].trim();
                    }
                    // Kolom 5: Alamat (bisa lebih dari 1 baris dari J6, J7, J8)
                    if (row[9] && row[9].trim()) {
                        currentRecord.alamat += ' ' + row[9].trim();
                    }
                }
            }
            
            if (currentRecord) {
                records.push(currentRecord);
            }
            
            return records;
        }

        function displayPPPK(data, bodyId, countId) {
            // Parse data dengan logika khusus
            const records = parsePPPKEdited(data);
            
            let bodyHTML = '';
            
            records.forEach(record => {
                // Format alamat - replace newlines dengan spasi
                const alamat = record.alamat.replace(/\n/g, ' ').replace(/\s+/g, ' ').trim();
                
                // Format TTL
                const ttl = record.ttl.replace(/\n/g, ', ').replace(/^, /, '');
                
                bodyHTML += `<tr>
                    <td class="text-center">${record.no}</td>
                    <td class="nama-cell">${escapeHTML(record.nama)}</td>
                    <td>${escapeHTML(record.jk || '')}</td>
                    <td>${escapeHTML(ttl)}</td>
                    <td class="nip-cell">${escapeHTML(record.nip)}</td>
                    <td>${escapeHTML(record.mapel)}</td>
                    <td>${escapeHTML(record.pendidikan)}</td>
                    <td>${escapeHTML(record.tmt)}</td>
                    <td>${escapeHTML(record.sertifikasi)}</td>
                    <td>${escapeHTML(alamat)}</td>
                </tr>`;
            });

            if (bodyHTML === '') {
                bodyHTML = '<tr><td class="text-center" colspan="10">Tidak ada data PPPK</td></tr>';
            }

            document.getElementById(bodyId).innerHTML = bodyHTML;
            document.getElementById(countId).textContent = records.length;
        }

        function escapeHTML(str) {
            if (!str) return '';
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        // Filter/Search functionality
        function filterTable(sheetName) {
            const ids = {
                PNS: ['searchPNS', 'bodyPNS'],
                PPPK: ['searchPPPK', 'bodyPPPK'],
                PPPKPW: ['searchPPPKPW', 'bodyPPPKPW'],
                GTT: ['searchGTT', 'bodyGTT']
            }[sheetName];
            if (!ids) return;

            const searchInput = document.getElementById(ids[0]);
            const tableBody = document.getElementById(ids[1]);
            const searchTerm = searchInput.value.toLowerCase();
            
            const rows = tableBody.querySelectorAll('tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        }

        // Load kedua sheet saat halaman dimuat
        let chartInstance = null;
        
        function updateChart() {
            const pnsCount = pnsData.length > 0 ? parsePNSEdited(pnsData).length : 0;
            const pppkCount = pppkData.length > 0 ? parsePPPKEdited(pppkData).length : 0;
            const pppkPwCount = pppkPwData.length > 0 ? getSimpleSheetRows(pppkPwData).length : 0;
            const gttCount = gttData.length > 0
                ? getSimpleSheetRows(gttData, row => row[4]?.trim().toUpperCase() === 'GTT').length
                : 0;

            // Update legend numbers
            document.getElementById('legendPNS').textContent = pnsCount;
            document.getElementById('legendPPPK').textContent = pppkCount;
            document.getElementById('legendPPPKPW').textContent = pppkPwCount;
            document.getElementById('legendGTT').textContent = gttCount;
            
            const ctx = document.getElementById('pegawaiChart').getContext('2d');
            
            // Destroy existing chart if exists
            if (chartInstance) {
                chartInstance.destroy();
            }
            
            chartInstance = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['PNS', 'PPPK', 'PPPK PW', 'GTT'],
                    datasets: [{
                        data: [pnsCount, pppkCount, pppkPwCount, gttCount],
                        backgroundColor: [
                            '#11998e',
                            '#ee0979',
                            '#f6c23e',
                            '#36b9cc'
                        ],
                        borderColor: [
                            '#38ef7d',
                            '#ff6a00',
                            '#f1a70a',
                            '#258391'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false // Using custom legend
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = pnsCount + pppkCount + pppkPwCount + gttCount;
                                    const percentage = total > 0 ? ((context.raw / total) * 100).toFixed(1) : 0;
                                    return context.label + ': ' + context.raw + ' Orang (' + percentage + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            loadSheet('PNS');
            loadSheet('PPPK');
            loadSheet('Guru PW');
            loadSheet('GTT PTT');
        });
    </script>
</body>
</html>

