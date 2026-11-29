@extends('pages-blank')
@section('isi')
<div class="container">
    <h3>Kurikulum Operasional Satuan Pendidikan (KOSP)</h3>

    @if ($canEdit)
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Atur tautan dokumen KOSP</h5>

                @if (session('status'))
                    <div class="alert alert-success" role="status">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ url('simpanKsop') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="jenis" class="form-label">Jenis tautan</label>
                            <select name="jenis" id="jenis" class="form-select" required>
                                <option value="">Pilih jenis</option>
                                <option value="drive" @selected(old('jenis', $sourceType ?? '') === 'drive')>Google Drive</option>
                                <option value="docs" @selected(old('jenis', $sourceType ?? '') === 'docs')>Google Docs / Sheets / Slides</option>
                                <option value="pdf" @selected(old('jenis', $sourceType ?? '') === 'pdf')>PDF</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label for="link" class="form-label">Link dokumen</label>
                            <input
                                type="url"
                                name="link"
                                id="link"
                                class="form-control"
                                value="{{ old('link', $sourceLink ?? '') }}"
                                placeholder="Tempel tautan HTTPS Google Drive, Google Docs, atau PDF"
                                maxlength="2048"
                                required
                            >
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Simpan dan tampilkan</button>
                            <small class="text-muted ms-2">Pastikan akses Google Drive/Docs diatur agar dapat dibuka melalui tautan.</small>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($embedError)
        <div class="alert alert-warning" role="alert">{{ $embedError }}</div>
    @elseif ($embedUrl)
        <div class="d-flex justify-content-end mb-2">
            <a href="{{ $sourceLink }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm">
                Buka dokumen di tab baru
            </a>
        </div>
        <div style="height: 75vh; min-height: 400px;">
            <iframe
                src="{{ $embedUrl }}"
                title="Dokumen KOSP"
                class="w-100 h-100 border-0"
                allowfullscreen
                referrerpolicy="strict-origin-when-cross-origin"
            ></iframe>
        </div>
    @else
        <div class="alert alert-info" role="status">Tautan KOSP belum ditambahkan.</div>
    @endif
</div>
@endsection
