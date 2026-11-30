<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan MPLS</title>
    <link href="{{ asset('NiceAdmin/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('NiceAdmin/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('NiceAdmin/assets/css/style.css') }}" rel="stylesheet">
    <script src="{{ asset('NiceAdmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
</head>
<body>
<style>
    .mpls-wrap {
        max-width: 1100px;
        margin: 0 auto;
    }

    .mpls-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        margin-bottom: 14px;
    }

    .mpls-toolbar .btn {
        border-radius: 50px;
        padding: 4px 14px;
        font-size: .85rem;
    }

    .mpls-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
        padding: 16px 20px;
    }

    .mpls-card h5 {
        font-weight: 700;
        margin-bottom: 12px;
    }

    .mpls-frame {
        width: 100%;
        height: 75vh;
        border: 0;
        border-radius: 8px;
        background: #f8f9fa;
    }
</style>

<div class="mpls-wrap">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="mpls-toolbar">
        @if (session('jabatan') === 'adm')
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahMpls">
                <i class="bi bi-plus-circle"></i> Tambah Laporan
            </button>
        @endif
        @foreach ($reports as $report)
            <a class="btn {{ $active && $active->id === $report->id ? 'btn-dark' : 'btn-outline-secondary' }}"
                href="mpls?embed=1&id={{ $report->id }}"
                aria-label="Buka laporan MPLS {{ $report->periode }} - {{ $report->judul }} ({{ $report->tipe_label }})">
                {{ $report->periode ?: 'Tanpa periode' }} — {{ $report->judul }} ({{ $report->tipe_label }})
            </a>
        @endforeach
    </div>

    <div class="mpls-card">
        @if ($active)
            <h5>
                <i class="bi bi-file-earmark-bar-graph"></i>
                Laporan MPLS {{ $active->periode }}
                <small class="text-muted">— {{ $active->judul }}</small>
            </h5>
            <iframe src="{{ $active->embed }}" title="Laporan MPLS {{ $active->judul }}" class="mpls-frame"></iframe>
        @else
            <h5><i class="bi bi-file-earmark-pdf"></i> Laporan MPLS 2023-2024</h5>
            <iframe
                src="{{ asset('dokumen/LAPORAN_MPLS_SMKN_6_JEMBER_TP. 2023-2024.pdf') }}"
                title="Laporan MPLS 2023-2024" class="mpls-frame"></iframe>
        @endif
    </div>
</div>

@if (session('jabatan') === 'adm')
    <div class="modal fade" id="tambahMpls" tabindex="-1" aria-labelledby="tambahMplsLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ url('simpanMpls') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahMplsLabel">Tambah Laporan MPLS</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="mplsPeriode" class="form-label">Periode Tahun</label>
                            <input type="text" name="periode" id="mplsPeriode" class="form-control"
                                placeholder="Contoh: 2026-2027" required maxlength="9" value="{{ old('periode') }}">
                        </div>
                        <div class="mb-3">
                            <label for="mplsJudul" class="form-label">Judul Laporan</label>
                            <input type="text" name="judul" id="mplsJudul" class="form-control"
                                placeholder="Contoh: Laporan MPLS" required maxlength="255" value="{{ old('judul') }}">
                        </div>
                        <div class="mb-3">
                            <label for="mplsType" class="form-label">Jenis Sumber</label>
                            <select name="tipe" id="mplsType" class="form-select" required>
                                <option value="drive" @selected(old('tipe', 'drive') === 'drive')>Google Drive</option>
                                <option value="docs" @selected(old('tipe') === 'docs')>Google Docs / Sheets / Slides</option>
                                <option value="pdf" @selected(old('tipe') === 'pdf')>Unggah PDF</option>
                            </select>
                        </div>
                        <div class="mb-3" id="mplsLinkField">
                            <label for="mplsLink" class="form-label">Tautan Google Drive / Docs</label>
                            <input type="url" name="link" id="mplsLink" class="form-control"
                                placeholder="https://drive.google.com/... atau https://docs.google.com/..."
                                value="{{ old('link') }}">
                        </div>
                        <div class="mb-3 d-none" id="mplsFileField">
                            <label for="mplsFile" class="form-label">Pilih dokumen PDF</label>
                            <input type="file" name="file" id="mplsFile" class="form-control"
                                accept=".pdf,application/pdf">
                            <small class="form-text text-muted">Ukuran PDF maksimal 10 MB.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-cloud-arrow-up"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const type = document.getElementById('mplsType');
            const linkField = document.getElementById('mplsLinkField');
            const link = document.getElementById('mplsLink');
            const fileField = document.getElementById('mplsFileField');
            const file = document.getElementById('mplsFile');
            const maxPdfSize = 10 * 1024 * 1024;

            file.addEventListener('change', function () {
                const selectedFile = file.files[0];
                if (selectedFile && selectedFile.size > maxPdfSize) {
                    file.setCustomValidity('Ukuran PDF maksimal 10 MB.');
                    file.reportValidity();
                    return;
                }
                file.setCustomValidity('');
            });

            function updateMplsFields() {
                const isPdf = type.value === 'pdf';
                linkField.classList.toggle('d-none', isPdf);
                fileField.classList.toggle('d-none', !isPdf);
                link.required = !isPdf;
                file.required = isPdf;
                if (isPdf) {
                    link.value = '';
                } else {
                    file.value = '';
                }
            }

            type.addEventListener('change', updateMplsFields);
            updateMplsFields();

            @if ($errors->any())
                bootstrap.Modal.getOrCreateInstance(document.getElementById('tambahMpls')).show();
            @endif
        });
    </script>
@endif
</body>
</html>
