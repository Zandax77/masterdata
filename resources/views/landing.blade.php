@extends('pages-blank')
@section('isi')
    <style>
        .lp-hero {
            background: linear-gradient(135deg, #0b5cff 0%, #4154f1 50%, #2c3fe0 100%);
            color: #fff;
            padding: 90px 20px 70px;
            text-align: center;
        }

        .lp-hero h1 {
            font-size: 2.6rem;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .lp-hero p {
            font-size: 1.15rem;
            opacity: .9;
            max-width: 640px;
            margin: 0 auto 30px;
        }

        .lp-btn {
            display: inline-block;
            background: #fff;
            color: #4154f1;
            font-weight: 600;
            padding: 12px 34px;
            border-radius: 50px;
            text-decoration: none;
            transition: .2s;
        }

        .lp-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .2);
            color: #4154f1;
        }

        .lp-btn.outline {
            background: transparent;
            color: #fff;
            border: 2px solid #fff;
            margin-left: 12px;
        }

        .lp-btn.outline:hover {
            background: rgba(255, 255, 255, .15);
        }

        .lp-cards {
            max-width: 1000px;
            margin: -40px auto 60px;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 22px;
        }

        .lp-card {
            background: #fff;
            border-radius: 14px;
            padding: 30px 24px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, .08);
            text-align: center;
        }

        .lp-card i {
            font-size: 2.2rem;
            color: #4154f1;
        }

        .lp-card h4 {
            margin: 14px 0 8px;
            font-weight: 700;
        }

        .lp-card p {
            color: #6c757d;
            font-size: .95rem;
            margin: 0;
        }

        .lp-footer {
            text-align: center;
            padding: 24px;
            color: #6c757d;
            border-top: 1px solid #eee;
        }
    </style>

    <div class="lp-hero">
        <img src="{{ asset('images/smk6 copy.png') }}" alt="Logo SMKN 6 Jember"
            style="width:110px;height:110px;object-fit:contain;border-radius:50%;background:#fff;padding:8px;margin-bottom:18px;">
        <h1>Master Data Manajemen</h1>
        <p>Sistem Informasi Manajemen SMKN 6 Jember — kelola data lembaga, dokumen wakil kepala, program keahlian, dan KBM
            dalam satu aplikasi.</p>
        <a class="lp-btn" href="login"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
        <a class="lp-btn outline" href="regOperator">Daftar Pengguna</a>
    </div>

    <div class="lp-cards">
        <div class="lp-card">
            <i class="bi bi-diagram-3-fill"></i>
            <h4>Data Lembaga</h4>
            <p>Data guru, tendik, ekskul, PPDB, dan MPLS sekolah.</p>
        </div>
        <div class="lp-card">
            <i class="bi bi-folder2-open"></i>
            <h4>Dokumen Jurusan</h4>
            <p>Akuntansi, RPL, BDP, MP, DKV, dan KKBT.</p>
        </div>
        <div class="lp-card">
            <i class="bi bi-people-fill"></i>
            <h4>Dokumen Waka</h4>
            <p>Kurikulum, kesiswaan, sarana, dan humas.</p>
        </div>
        <div class="lp-card">
            <i class="bi bi-journal-check"></i>
            <h4>KBM</h4>
            <p>Rekap presensi dan jurnal harian pembelajaran.</p>
        </div>
        <div class="lp-card">
            <i class="bi bi-cash-stack"></i>
            <h4>BLUD</h4>
            <p>Informasi dan laporan keuangan BLUD sekolah.</p>
        </div>
        <div class="lp-card">
            <i class="bi bi-file-earmark-text"></i>
            <h4>KSOP</h4>
            <p>Dokumen Kurikulum Operasional Satuan Pendidikan.</p>
        </div>
    </div>

    <div class="lp-footer">
        © {{ date('Y') }} <strong>SMKN 6 JEMBER</strong>. All Rights Reserved
    </div>
@endsection
