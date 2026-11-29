@extends('pages-blank')
@section('isi')
<div class="container">
    <h2 class="mb-3">Data Pengguna</h2>
    <p class="text-muted">Daftar akun yang terdaftar beserta status persetujuannya.</p>

    @php
        $roleLabels = [
            'adm' => 'Tata Administrasi',
            'adminWaka' => 'Admin Waka',
            'kepsek' => 'Kepala Sekolah',
            'kurikulum' => 'Kurikulum',
            'kesiswaan' => 'Kesiswaan',
            'sarana' => 'Sarana',
            'humas' => 'Humas',
            'rpl' => 'RPL',
            'dkv' => 'DKV',
            'akl' => 'AKL',
            'bdp' => 'BDP',
            'mp' => 'MP',
            'kkbt' => 'KKBT',
            'pkl' => 'PKL',
        ];
    @endphp

    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle">
            <thead>
                <tr>
                    <th scope="col">No.</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Email</th>
                    <th scope="col">Jabatan</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Status</th>
                    <th scope="col">Tanggal Daftar</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $user->nama }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $roleLabels[$user->jabatan] ?? $user->jabatan }}</td>
                        <td>
                            <img
                                src="{{ asset('images/'.$user->foto) }}"
                                width="50"
                                height="60"
                                class="rounded object-fit-cover"
                                alt="Foto {{ $user->nama }}"
                            >
                        </td>
                        <td>
                            @if ($user->status === 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at?->format('d-m-Y') ?? '-' }}</td>
                        <td class="text-nowrap">
                            @if ($user->status === 'menunggu')
                                <form action="{{ url('setujui/'.$user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                </form>
                            @else
                                <form action="{{ url('blokir/'.$user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm">Blokir</button>
                                </form>
                            @endif
                            <form
                                action="{{ url('hapus/'.$user->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin menghapus akun ini?')"
                            >
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada akun pengguna terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
