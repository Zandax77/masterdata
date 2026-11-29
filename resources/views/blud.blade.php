@extends('pages-blank')
@section('isi')

    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">
        <div class="d-flex align-items-center justify-content-between">
            <a href="admin">
                <img src="{{ asset('images/energi.png') }}" width="95" height="95" alt="">
            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div>

        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">
                <li class="nav-item dropdown pe-3">
                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                        <img src="{{ asset('images/admin.jpg') }}" alt="Profile" class="rounded-circle">
                        <span class="d-none d-md-block dropdown-toggle ps-2">{{ session('opr') }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="logout">
                                <i class="bi bi-box-arrow-right"></i><span>Sign Out</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </header><!-- End Header -->

    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">
        <ul class="sidebar-nav" id="sidebar-nav">
            <li class="nav-item">
                <a class="nav-link" href="admin">
                    <i class="bi bi-grid"></i><span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="blud">
                    <i class="bi bi-cash-coin"></i><span>BLUD</span>
                </a>
            </li>
        </ul>
    </aside><!-- End Sidebar -->

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>BLUD — Laporan Keuangan</h1>
        </div>

        <section class="section">
            <div class="row">

                <!-- Form tambah laporan -->
                <div class="col-lg-4">
                    @if (session('jabatan') === 'adm')
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-plus-circle"></i> Tambah Laporan BLUD</h5>
                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>{{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                                    </div>
                                @endif
                                @if ($errors->any())
                                    <div class="alert alert-danger" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>
                                        @foreach ($errors->all() as $error)
                                            <div>{{ $error }}</div>
                                        @endforeach
                                    </div>
                                @endif
                                <form action="simpanBlud" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Periode Tahun</label>
                                        <input type="text" name="periode" class="form-control"
                                            placeholder="contoh: 2023-2024" required maxlength="9"
                                            value="{{ old('periode') }}">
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
                                        <small class="form-text text-muted">Pilih file PDF maksimal 10 MB. Setelah disimpan, buka laporan dari daftar berdasarkan periode, judul, dan jenis dokumen.</small>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-cloud-arrow-up"></i>
                                        Simpan</button>
                                </form>
                            </div>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-folder2-open"></i> Daftar Periode</h5>
                            @if (count($tahun) === 0)
                                <p class="text-muted">Belum ada laporan. Tambahkan lewat form.</p>
                            @else
                                <ul class="list-group">
                                    @foreach ($tahun as $t)
                                        <li
                                            class="list-group-item d-flex justify-content-between align-items-center {{ $aktif && $aktif->id === $t->id ? 'active' : '' }}">
                                            <a href="blud?id={{ $t->id }}"
                                                class="text-decoration-none {{ $aktif && $aktif->id === $t->id ? 'text-white fw-bold' : '' }}">
                                                {{ $t->periode }} — {{ $t->judul ?: 'Tanpa judul' }} ({{ $t->tipe_label }})
                                                <i class="bi {{ $t->tipe === 'docs' ? 'bi-file-earmark-text' : ($t->tipe === 'pdf' ? 'bi-file-earmark-pdf' : 'bi-folder2') }}"
                                                    aria-hidden="true"></i>
                                            </a>
                                            @if (session('jabatan') === 'adm')
                                                <a href="hapusBlud/{{ $t->id }}" class="text-danger" title="Hapus"
                                                    onclick="return confirm('Hapus laporan periode {{ $t->periode }}?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Viewer iframe -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            @if ($aktif)
                                <h5 class="card-title">
                                    <i class="bi bi-file-earmark-bar-graph"></i>
                                    Laporan {{ $aktif->periode }}
                                    @if ($aktif->judul)
                                        <small class="text-muted">— {{ $aktif->judul }}</small>
                                    @endif
                                </h5>
                                <iframe src="{{ $aktif->embed }}" name="isinya" frameborder="0" width="100%"
                                    height="800" allow="autoplay"
                                    style="border:0;border-radius:8px;background:#f8f9fa;"></iframe>
                            @else
                                <div class="text-center py-5">
                                    <i class="bi bi-inbox" style="font-size:3rem;color:#ccc;"></i>
                                    <p class="text-muted mt-3">Belum ada periode yang dipilih.<br>Tambahkan laporan baru
                                        atau pilih periode di daftar.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">
        <div class="copyright">
            © Copyright <strong><span>SMKN 6 JEMBER</span></strong>. All Rights Reserved
        </div>
    </footer><!-- End Footer -->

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
    });
</script>
@endsection
