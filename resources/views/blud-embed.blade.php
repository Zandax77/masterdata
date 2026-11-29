@extends('pages-blank')
@section('isi')
    <style>
        .blud-wrap {
            max-width: 1100px;
            margin: 0 auto;
        }

        .blud-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            margin-bottom: 14px;
        }

        .blud-toolbar .btn {
            border-radius: 50px;
            padding: 4px 14px;
            font-size: .85rem;
        }

        .blud-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
            padding: 16px 20px;
        }

        .blud-card h5 {
            font-weight: 700;
            margin-bottom: 12px;
        }

        .blud-frame {
            width: 100%;
            height: 75vh;
            border: 0;
            border-radius: 8px;
            background: #f8f9fa;
        }
    </style>

    <div class="blud-wrap">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        <div class="blud-toolbar">
            @if (session('jabatan') === 'adm')
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahBlud">
                    <i class="bi bi-plus-circle"></i> Tambah Laporan
                </button>
            @endif
            @foreach ($tahun as $t)
                <a class="btn {{ $aktif && $aktif->id === $t->id ? 'btn-dark' : 'btn-outline-secondary' }}"
                    href="blud?embed=1&id={{ $t->id }}"
                    aria-label="Buka laporan {{ $t->periode }} - {{ $t->judul ?: 'Tanpa judul' }} ({{ $t->tipe_label }})">
                    {{ $t->periode }} — {{ $t->judul ?: 'Tanpa judul' }} ({{ $t->tipe_label }})
                    <i class="bi {{ $t->tipe === 'docs' ? 'bi-file-earmark-text' : ($t->tipe === 'pdf' ? 'bi-file-earmark-pdf' : 'bi-folder2') }}"></i>
                </a>
            @endforeach
        </div>

        <div class="blud-card">
            @if ($aktif)
                <h5>
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    Laporan {{ $aktif->periode }}
                    @if ($aktif->judul)
                        <small class="text-muted">— {{ $aktif->judul }}</small>
                    @endif
                </h5>
                <iframe src="{{ $aktif->embed }}" frameborder="0" class="blud-frame" allow="autoplay"></iframe>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size:3rem;color:#ccc;"></i>
                    <p class="text-muted mt-3">Belum ada laporan BLUD.</p>
                </div>
            @endif
        </div>
    </div>

    @if (session('jabatan') === 'adm')
        <!-- Modal tambah laporan -->
        <div class="modal fade" id="tambahBlud" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ url('simpanBlud') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Laporan BLUD</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
                            <label class="form-label">Periode Tahun</label>
                            <input type="text" name="periode" class="form-control" placeholder="contoh: 2023-2024"
                                required maxlength="9" value="{{ old('periode') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tipe Laporan</label>
                            <select name="tipe" id="bludType" class="form-select" required>
                                <option value="drive" @selected(old('tipe', 'drive') === 'drive')>Google Drive</option>
                                <option value="docs" @selected(old('tipe') === 'docs')>Google Docs / Sheets / Slides</option>
                                <option value="pdf" @selected(old('tipe') === 'pdf')>Dokumen PDF</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Judul (opsional)</label>
                            <input type="text" name="judul" class="form-control"
                                placeholder="contoh: Laporan BLUD TP 2023-2024" value="{{ old('judul') }}">
                            <small class="form-text text-muted">Gunakan judul yang mudah dibedakan jika ada beberapa laporan pada periode yang sama.</small>
                        </div>
                        <div class="mb-3" id="bludLinkField">
                            <label class="form-label">Tautan Google Drive / Docs</label>
                            <input type="url" name="link" id="bludLink" class="form-control"
                                placeholder="https://drive.google.com/... atau https://docs.google.com/..."
                                value="{{ old('link') }}">
                        </div>
                        <div class="mb-3 d-none" id="bludFileField">
                            <label for="bludFile" class="form-label">Pilih dokumen PDF</label>
                            <input type="file" name="file" id="bludFile" class="form-control"
                                accept=".pdf,application/pdf">
                            <small class="form-text text-muted">Pilih file PDF maksimal 10 MB. Setelah disimpan, buka laporan dari tombol periode, judul, dan jenis dokumen di atas.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-cloud-arrow-up"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const type = document.getElementById('bludType');
            const linkField = document.getElementById('bludLinkField');
            const link = document.getElementById('bludLink');
            const fileField = document.getElementById('bludFileField');
            const file = document.getElementById('bludFile');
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

            function updateBludFields() {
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

            type.addEventListener('change', updateBludFields);
            updateBludFields();

            @if ($errors->any())
                bootstrap.Modal.getOrCreateInstance(document.getElementById('tambahBlud')).show();
            @endif
        });
    </script>
    @endif
@endsection
