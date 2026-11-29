@extends('pages-blank')
@section('isi')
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
    $activeRoleLabel = $roleLabels[session('jabatan')] ?? 'Pengguna';
@endphp
<!-- ======= Header ======= -->
<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
        <a href="https://skanamber.net/" align-items-center">
            <img src="{{asset('images/energi.png')}}" width="95" height="95" alt="">
        </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <div class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div><!-- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->

        <li class="nav-item dropdown">


        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="{{ asset('images/'.$profilePhoto) }}" alt="Foto profil {{ session('opr') }}" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">{{ session('opr') }}</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>{{ session('opr') }}</h6>
              <span>{{ $activeRoleLabel }}</span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-faq.html">
                <i class="bi bi-question-circle"></i>
                <span>Need Help?</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="logout">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    @if(in_array(session('jabatan'), ['adm', 'kepsek'], true))
        <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link collapsed" href="admin">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#kelembagaan-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-diagram-3-fill"></i><span>Lembaga</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="kelembagaan-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          @if(session('jabatan') === 'adm')
            <li>
              <a href="operator" target="isinya">
                <i class="bi bi-circle"></i><span>Data Pengguna</span>
              </a>
            </li>
          @endif
          <li>
            <a href="/tesGosheet/" target="isinya">
                <i class="bi bi-circle"></i><span>Data Pendidik(Guru)</span>
            </a>
          </li>
          <li>
            <a class="collapsed" data-bs-target="#kependidikan-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-circle"></i><span>Data Kependidikan</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="kependidikan-nav" class="nav-content collapse" data-bs-parent="#kelembagaan-nav">
              <li><a href="/tesGosheet/kependidikan-dashboard.php" target="isinya"><i class="bi bi-circle"></i><span>Teknis PW &amp; PTT</span></a></li>
              <li><a href="/tesGosheet/kependidikan.php?sheet=cuti" target="isinya"><i class="bi bi-circle"></i><span>Cuti</span></a></li>
              <li><a href="/tesGosheet/kependidikan.php?sheet=masa-pensiun" target="isinya"><i class="bi bi-circle"></i><span>Masa Pensiun</span></a></li>
              <li><a href="/tesGosheet/kependidikan.php?sheet=pensiun-mutasi" target="isinya"><i class="bi bi-circle"></i><span>Pensiun / Mutasi</span></a></li>
            </ul>
          </li>

          <li>
            <a href="ksop" target="isinya">
                <i class="bi bi-circle"></i><span>Kurikulum operasional di satuan pendidikan(KOSP)</span>
            </a>
          </li>

		  <li>
            <a href="https://drive.google.com/embeddedfolderview?id=12lid02nN2JVM0425sIQVpU7Dp9AqKgHN#grid" target="isinya">
                <i class="bi bi-circle"></i><span>Penilaian Kinerja Guru(PKG)</span>
            </a>
          </li>

		  <li>
            <a href="https://drive.google.com/embeddedfolderview?id=1TNBVfBdK8nJ0bF_ANm-dHEAVIskFoPDr#grid" target="isinya">
                <i class="bi bi-circle"></i><span>Supervisi</span>
            </a>
          </li>

		  <li>
            <a href="{{asset('dokumen/b. Mengirim guru mengikuti kegiatan Upskilling.pdf')}}" target="isinya">
                <i class="bi bi-circle"></i><span>Peningkatan Kompetensi GTK</span>
            </a>
          </li>

		  <li>
            <a href="{{asset('dokumen/4.1.a Tefa.pdf')}}" target="isinya">
                <i class="bi bi-circle"></i><span>Teaching Factory(TEFA)</span>
            </a>
          </li>

		 @if(in_array(session('jabatan'), ['adm', 'kepsek'], true))
		   <li>
		     <a href="blud?embed=1" target="isinya">
		         <i class="bi bi-circle"></i><span>BLUD</span>
		     </a>
		   </li>
		 @endif
          
          
          <li>
            <a href="https://drive.google.com/embeddedfolderview?id=1nRGjju1D-0aR-PJP0Ws7c-rjsHTJjky3#grid" target="isinya">
                <i class="bi bi-circle"></i><span>Dokumentasi Kegiatan</span>
            </a>
          </li>
          

          <li>
            <a href="">
                <i class="bi bi-circle"></i><span>Siswa</span>
            </a>
          </li>
        </ul>
      </li><!-- End Kelembagaan Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#waka-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-people-fill"></i><span>Wakil Kepala</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="waka-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="doKurikulum" target="isinya">
              <i class="bi bi-circle"></i><span>Kurikulum</span>
            </a>
          </li>
          <li>
            <a href="doKesiswaan" target="isinya">
                <i class="bi bi-circle"></i><span>Kesiswaan</span>
            </a>
          </li>
          <li>
            <a href="doSarana" target="isinya">
                <i class="bi bi-circle"></i><span>Sarana</span>
            </a>
          </li>
          <li>
            <a href="doHumas" target="isinya">
                <i class="bi bi-circle"></i><span>Humas</span>
            </a>
          </li>
        </ul>
      </li><!-- End Waka Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#progli-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-layout-text-window-reverse"></i><span>Program Keahlian</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="progli-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="dokRpl" target="isinya">
              <i class="bi bi-circle"></i><span>Rekayasa Perangkat Lunak</span>
            </a>
          </li>
          <li>
            <a href="dokDkv" target="isinya">
                <i class="bi bi-circle"></i><span>Desain Komunikasi Visual</span>
            </a>
          </li>
          <li>
            <a href="dokAkl" target="isinya">
                <i class="bi bi-circle"></i><span>Akuntansi Lembaga</span>
            </a>
          </li>
          <li>
            <a href="dokMp" target="isinya">
                <i class="bi bi-circle"></i><span>Manajemen Perkantoran</span>
            </a>
          </li>
          <li>
            <a href="dokBd" target="isinya">
                <i class="bi bi-circle"></i><span>Bisnis Daring dan Pemasaran</span>
            </a>
          </li>
          <li>
            <a href="dokKkbt" target="isinya">
                <i class="bi bi-circle"></i><span>Kriya Batik dan Textil</span>
            </a>
          </li>
        </ul>
      </li><!-- End Progli Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#kbm-nav" data-bs-toggle="collapse" href="">
            <i class="bi bi-journal-bookmark-fill"></i><span>Kegiatan Belajar dan Mengajar(KBM)</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="kbm-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
            <li>
				<a href="https://absensiswa.skanamber.net/rekapAbsen/" target="isinya">
					<i class="bi bi-circle"></i><span>Absensi Siswa Hari ini</span>
				</a>
				<a href="https://absensiswa.skanamber.net/rekapAbsen/histori" target="isinya">
					<i class="bi bi-circle"></i><span>Histori Absen Siswa</span>
				</a>
            </li>
            <li>
                <a href="https://jurnalguru.skanamber.net/" target="isinya">
                    <i class="bi bi-circle"></i><span>Jurnal Guru</span>
                </a>
				<a href="https://jurnalguru.skanamber.net/login.php" target="isinya">
                    <i class="bi bi-circle"></i><span>Rekap & Cetak Jurnal Guru</span>
                </a>
                <a href="https://jurnalguru.skanamber.net/rekapKelas" target="isinya">
                    <i class="bi bi-circle"></i><span>Rekap Jurnal Kelas</span>
                </a>
            </li>
        </ul>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#pkl-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-graph-up"></i><span>Prakerin</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="pkl-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="">
              <i class="bi bi-circle"></i><span>Struktur</span>
            </a>
          </li>
          <li>
            <a href="">
                <i class="bi bi-circle"></i><span>Program kerja</span>
            </a>
          </li>
          <li>
            <a href="">
                <i class="bi bi-circle"></i><span>DUDI Mitra</span>
            </a>
          </li>
          <li>
            <a href="">
                <i class="bi bi-circle"></i><span>Dokumentasi</span>
            </a>
          </li>
        </ul>
      </li><!-- End Charts Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#ekskul-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-gem"></i><span>Ekstra Kurikuler</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="ekskul-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="">
              <i class="bi bi-circle"></i><span>Ekstra 1</span>
            </a>
          </li>
        </ul>
      </li><!-- End Ekskul Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#bk-nav" data-bs-toggle="collapse" href="">
            <i class="bi bi-person-check-fill"></i><span>BK</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="bk-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
            <li>
                <a href="">
                    <i class="bi bi-circle"></i><span>Struktur</span>
                </a>
            </li>
            <li>
                <a href="">
                    <i class="bi bi-circle"></i><span>Program kerja</span>
                </a>
            </li>
            <li>
                <a href="">
                    <i class="bi bi-circle"></i><span>Laporan</span>
                </a>
            </li>
        </ul>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#ppdb-nav" data-bs-toggle="collapse" href="">
            <i class="bi bi-pencil-square"></i><span>PPDB</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="ppdb-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
            <li>
                <a href="">
                    <i class="bi bi-circle"></i><span>Struktur</span>
                </a>
            </li>
            <li>
                <a href="{{asset('dokumen/LAPORAN_PPDB_SMKN_6_JEMBER_TP. 2023-2024.pdf')}}" target="isinya">
                    <i class="bi bi-circle"></i><span>Laporan</span>
                </a>
            </li>
        </ul>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#mpls-nav" data-bs-toggle="collapse" href="">
            <i class="bi bi-toggles2"></i><span>MPLS</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="mpls-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
            <li>
                <a href="">
                    <i class="bi bi-circle"></i><span>Struktur</span>
                </a>
            </li>
            <li>
                <a href="{{asset('dokumen/LAPORAN_MPLS_SMKN_6_JEMBER_TP. 2023-2024.pdf')}}" target="isinya">
                    <i class="bi bi-circle"></i><span>Laporan</span>
                </a>
            </li>
        </ul>
      </li>

	  <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#portofolio-nav" data-bs-toggle="collapse" href="">
          <i class="bi bi-toggles2"></i><span>Portofolio Siswa</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="portofolio-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          <li>
            <a href="http://siswa.smkn6jember.net" target="">
              <i class="bi bi-circle"></i><span>Rekayasa Perangkat Lunak</span>
            </a>
            <a href="https://drive.google.com/embeddedfolderview?id=1nvlCa2J5jauYRF-HyPp0CKvZ4pSu2sLp#list" target="isinya">
              <i class="bi bi-circle"></i><span>Desain Komunikasi Visual</span>
            </a>
            <a href="https://drive.google.com/embeddedfolderview?id=1pE6LpiYfcogEzYqd1LzrtBZ8rqNPndMd#list" target="isinya">
              <i class="bi bi-circle"></i><span>Kriya Kreatif Batik dan Textil</span>
            </a>
            <a href="">
              <i class="bi bi-circle"></i><span>Akuntansi Lembaga</span>
            </a>
            <a href="">
              <i class="bi bi-circle"></i><span>Manajemen Perkantoran</span>
            </a>
            <a href="">
              <i class="bi bi-circle"></i><span>Bisnis Digital</span>
            </a>
          </li>
        </ul>
      </li>



      <!-- End Profile Page Nav -->
    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Selamat datang</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="https://referensi.data.kemdikbud.go.id/tabs.php?npsn=20523849" target="isinya">Data Pendidikan</a></li>
          <li class="breadcrumb-item"><a href="https://sekolah.data.kemdikbud.go.id/index.php/Chome/profil/E0E83CD5-3ECD-4DE3-B2CD-FD28128E3327" target="isinya">Sekolah kita</a></li>
          <li class="breadcrumb-item"><a href="http://smkn6jember.sch.id" target="isinya">Web Sekolah</a></li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        @if(session('jabatan') === 'kepsek')
          <style>
            .kepsek-dashboard .kepsek-summary-card {
              --summary-accent: #2563eb;
              --summary-tint: #eff6ff;
              min-height: 136px;
              display: flex;
              align-items: center;
              gap: 1rem;
              padding: 1.15rem;
              border: 1px solid var(--summary-tint) !important;
              border-left: 4px solid var(--summary-accent) !important;
              border-radius: 1rem;
              background: linear-gradient(135deg, #fff 15%, var(--summary-tint) 100%);
              box-shadow: 0 0.6rem 1.5rem rgba(31, 45, 61, 0.07);
            }

            .kepsek-dashboard .kepsek-summary-card--teal,
            .kepsek-dashboard .kepsek-quick-link--teal {
              --summary-accent: #0f766e;
              --summary-tint: #f0fdfa;
            }

            .kepsek-dashboard .kepsek-summary-card--amber,
            .kepsek-dashboard .kepsek-quick-link--amber {
              --summary-accent: #b45309;
              --summary-tint: #fffbeb;
            }

            .kepsek-dashboard .kepsek-summary-card--violet,
            .kepsek-dashboard .kepsek-quick-link--violet {
              --summary-accent: #7c3aed;
              --summary-tint: #f5f3ff;
            }

            .kepsek-dashboard .kepsek-summary-icon {
              display: grid;
              width: 3.75rem;
              height: 3.75rem;
              flex: 0 0 3.75rem;
              place-items: center;
              border-radius: 1.15rem;
              color: var(--summary-accent);
              background: var(--summary-tint);
              font-size: 1.85rem;
            }

            .kepsek-dashboard .kepsek-summary-label {
              margin: 0 0 0.2rem;
              color: #647084;
              font-size: 0.76rem;
              font-weight: 700;
              letter-spacing: 0.045em;
              text-transform: uppercase;
            }

            .kepsek-dashboard .kepsek-summary-value {
              margin: 0;
              color: #1f2937;
              font-size: 1.65rem;
              font-weight: 750;
              line-height: 1.2;
            }

            .kepsek-dashboard .kepsek-summary-note {
              display: block;
              margin-top: 0.35rem;
              color: #6b7280;
              font-size: 0.78rem;
              line-height: 1.4;
            }

            .kepsek-dashboard .kepsek-quick-link {
              --summary-accent: #2563eb;
              --summary-tint: #eff6ff;
              position: relative;
              display: flex;
              min-height: 8.25rem;
              flex-direction: column;
              align-items: center;
              justify-content: center;
              gap: 0.55rem;
              padding: 1rem 0.7rem;
              border: 1px solid #e6eaf0;
              border-radius: 1rem;
              color: #344054;
              background: linear-gradient(145deg, #fff 10%, var(--summary-tint) 100%);
              text-align: center;
              text-decoration: none;
              transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
            }

            .kepsek-dashboard .kepsek-quick-link:hover,
            .kepsek-dashboard .kepsek-quick-link:focus-visible {
              transform: translateY(-3px);
              border-color: var(--summary-accent);
              color: #1f2937;
              box-shadow: 0 0.65rem 1.35rem rgba(31, 45, 61, 0.12);
            }

            .kepsek-dashboard .kepsek-quick-icon {
              display: grid;
              width: 3.4rem;
              height: 3.4rem;
              place-items: center;
              border-radius: 1.1rem;
              color: var(--summary-accent);
              background: var(--summary-tint);
              font-size: 1.85rem;
            }

            .kepsek-dashboard .kepsek-quick-label {
              font-size: 0.8rem;
              font-weight: 700;
              line-height: 1.25;
            }

            .kepsek-dashboard .kepsek-quick-arrow {
              position: absolute;
              top: 0.55rem;
              right: 0.65rem;
              color: var(--summary-accent);
              font-size: 0.85rem;
            }

            @media (prefers-reduced-motion: reduce) {
              .kepsek-dashboard .kepsek-quick-link {
                transition: none;
              }
            }
          </style>
          <div class="col-12">
            <div class="card kepsek-dashboard">
              <div class="card-body">
                <h5 class="card-title">Ringkasan untuk Kepala Sekolah</h5>
                <p class="text-muted mb-4"><i class="bi bi-info-circle me-2" aria-hidden="true"></i>Ikhtisar dokumen tersimpan. Data Guru dan Kependidikan tersedia melalui akses cepat.</p>
                <div class="row g-3">
                  <div class="col-12 col-sm-6 col-xl-3">
                    <div class="kepsek-summary-card h-100">
                      <span class="kepsek-summary-icon" aria-hidden="true"><i class="bi bi-file-earmark-bar-graph-fill"></i></span>
                      <div>
                        <h6 class="kepsek-summary-label">Laporan BLUD</h6>
                        <p class="kepsek-summary-value">{{ number_format($kepsekSummary['bludCount']) }}</p>
                        <small class="kepsek-summary-note">
                          @if($kepsekSummary['latestBlud'])
                            Periode terbaru: {{ $kepsekSummary['latestBlud']->periode }}
                          @else
                            Belum ada laporan tersimpan
                          @endif
                        </small>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-sm-6 col-xl-3">
                    <div class="kepsek-summary-card kepsek-summary-card--teal h-100">
                      <span class="kepsek-summary-icon" aria-hidden="true"><i class="bi bi-journal-check"></i></span>
                      <div>
                        <h6 class="kepsek-summary-label">Dokumen KOSP / KSOP</h6>
                        <p class="kepsek-summary-value fs-5">
                          {{ $kepsekSummary['ksop'] ? 'Tersedia' : 'Belum tersedia' }}
                        </p>
                        @if($kepsekSummary['ksop'])
                          <small class="kepsek-summary-note">Diperbarui {{ $kepsekSummary['ksop']->updated_at->format('d M Y') }}</small>
                        @endif
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-sm-6 col-xl-3">
                    <div class="kepsek-summary-card kepsek-summary-card--amber h-100">
                      <span class="kepsek-summary-icon" aria-hidden="true"><i class="bi bi-people-fill"></i></span>
                      <div>
                        <h6 class="kepsek-summary-label">Dokumen Wakil Kepala</h6>
                        <p class="kepsek-summary-value">{{ number_format($kepsekSummary['wakaCount']) }}</p>
                        <small class="kepsek-summary-note">Dokumen tersimpan</small>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-sm-6 col-xl-3">
                    <div class="kepsek-summary-card kepsek-summary-card--violet h-100">
                      <span class="kepsek-summary-icon" aria-hidden="true"><i class="bi bi-mortarboard-fill"></i></span>
                      <div>
                        <h6 class="kepsek-summary-label">Dokumen Program Keahlian</h6>
                        <p class="kepsek-summary-value">{{ number_format($kepsekSummary['programCount']) }}</p>
                        <small class="kepsek-summary-note">Dokumen tersimpan</small>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="mt-4 pt-2">
                  <h6 class="fw-bold mb-3 d-flex align-items-center gap-2"><i class="bi bi-lightning-charge-fill text-warning fs-5" aria-hidden="true"></i>Akses cepat</h6>
                  <div class="row g-3">
                    <div class="col-6 col-md-3">
                      <a class="kepsek-quick-link" href="/tesGosheet/" target="isinya">
                        <i class="bi bi-arrow-up-right kepsek-quick-arrow" aria-hidden="true"></i>
                        <span class="kepsek-quick-icon" aria-hidden="true"><i class="bi bi-person-vcard-fill"></i></span>
                        <span class="kepsek-quick-label">Data Pendidik (Guru)</span>
                      </a>
                    </div>
                    <div class="col-6 col-md-3">
                      <a class="kepsek-quick-link kepsek-quick-link--teal" href="/tesGosheet/kependidikan-dashboard.php" target="isinya">
                        <i class="bi bi-arrow-up-right kepsek-quick-arrow" aria-hidden="true"></i>
                        <span class="kepsek-quick-icon" aria-hidden="true"><i class="bi bi-people-fill"></i></span>
                        <span class="kepsek-quick-label">Data Kependidikan</span>
                      </a>
                    </div>
                    <div class="col-6 col-md-3">
                      <a class="kepsek-quick-link kepsek-quick-link--amber" href="blud?embed=1" target="isinya">
                        <i class="bi bi-arrow-up-right kepsek-quick-arrow" aria-hidden="true"></i>
                        <span class="kepsek-quick-icon" aria-hidden="true"><i class="bi bi-file-earmark-bar-graph-fill"></i></span>
                        <span class="kepsek-quick-label">BLUD</span>
                      </a>
                    </div>
                    <div class="col-6 col-md-3">
                      <a class="kepsek-quick-link kepsek-quick-link--violet" href="ksop" target="isinya">
                        <i class="bi bi-arrow-up-right kepsek-quick-arrow" aria-hidden="true"></i>
                        <span class="kepsek-quick-icon" aria-hidden="true"><i class="bi bi-journal-check"></i></span>
                        <span class="kepsek-quick-label">KOSP / KSOP</span>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @else
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Selamat datang, {{ session('opr') }}</h5>
                <p>Pilih menu di sisi kiri atau gunakan pintasan berikut untuk membuka laporan.</p>
                <a class="btn btn-outline-primary me-2 mb-2" href="/tesGosheet/" target="isinya">Data Pendidik (Guru)</a>
                <a class="btn btn-outline-primary me-2 mb-2" href="/tesGosheet/kependidikan-dashboard.php" target="isinya">Data Kependidikan</a>
                <a class="btn btn-outline-primary me-2 mb-2" href="ksop" target="isinya">KOSP</a>
                <a class="btn btn-outline-primary mb-2" href="blud?embed=1" target="isinya">BLUD</a>
              </div>
            </div>
          </div>
        @endif
        <div class="col-12">
          <iframe src="https://smkn6jember-news.blogspot.com/" title="Berita SMKN 6 Jember"
              frameborder="0" width="100%" height="800" name="isinya"></iframe>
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

@else
  <main class="container py-5">
    <div class="alert alert-warning" role="alert">
      Sesi akun tidak memiliki akses ke dashboard ini. Silakan masuk kembali dengan akun yang sesuai.
    </div>
  </main>
@endif
@endsection
