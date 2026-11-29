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
    $principalReportGroups = [
        'Data Kelembagaan' => [
            ['label' => 'Data Pendidik (Guru)', 'href' => '/tesGosheet/'],
            ['label' => 'Teknis PW & PTT', 'href' => '/tesGosheet/kependidikan-dashboard.php'],
            ['label' => 'Cuti', 'href' => '/tesGosheet/kependidikan.php?sheet=cuti'],
            ['label' => 'Masa Pensiun', 'href' => '/tesGosheet/kependidikan.php?sheet=masa-pensiun'],
            ['label' => 'Pensiun / Mutasi', 'href' => '/tesGosheet/kependidikan.php?sheet=pensiun-mutasi'],
            ['label' => 'KOSP', 'href' => 'ksop'],
        ],
        'Laporan Lembaga' => [
            ['label' => 'Penilaian Kinerja Guru (PKG)', 'href' => 'https://drive.google.com/embeddedfolderview?id=12lid02nN2JVM0425sIQVpU7Dp9AqKgHN#grid'],
            ['label' => 'Supervisi', 'href' => 'https://drive.google.com/embeddedfolderview?id=1TNBVfBdK8nJ0bF_ANm-dHEAVIskFoPDr#grid'],
            ['label' => 'Peningkatan Kompetensi GTK', 'href' => asset('dokumen/b. Mengirim guru mengikuti kegiatan Upskilling.pdf')],
            ['label' => 'Teaching Factory (TEFA)', 'href' => asset('dokumen/4.1.a Tefa.pdf')],
            ['label' => 'BLUD', 'href' => 'blud?embed=1'],
            ['label' => 'Dokumentasi Kegiatan', 'href' => 'https://drive.google.com/embeddedfolderview?id=1nRGjju1D-0aR-PJP0Ws7c-rjsHTJjky3#grid'],
        ],
        'Laporan Wakil Kepala' => [
            ['label' => 'Kurikulum', 'href' => 'doKurikulum'],
            ['label' => 'Kesiswaan', 'href' => 'doKesiswaan'],
            ['label' => 'Sarana', 'href' => 'doSarana'],
            ['label' => 'Humas', 'href' => 'doHumas'],
        ],
        'Dokumen Program Keahlian' => [
            ['label' => 'Rekayasa Perangkat Lunak', 'href' => 'dokRpl'],
            ['label' => 'Desain Komunikasi Visual', 'href' => 'dokDkv'],
            ['label' => 'Akuntansi Lembaga', 'href' => 'dokAkl'],
            ['label' => 'Manajemen Perkantoran', 'href' => 'dokMp'],
            ['label' => 'Bisnis Daring dan Pemasaran', 'href' => 'dokBd'],
            ['label' => 'Kriya Batik dan Tekstil', 'href' => 'dokKkbt'],
        ],
        'Kegiatan Belajar dan Mengajar' => [
            ['label' => 'Absensi Siswa Hari Ini', 'href' => 'https://absensiswa.skanamber.net/rekapAbsen/'],
            ['label' => 'Histori Absensi Siswa', 'href' => 'https://absensiswa.skanamber.net/rekapAbsen/histori'],
            ['label' => 'Jurnal Guru', 'href' => 'https://jurnalguru.skanamber.net/'],
            ['label' => 'Rekap dan Cetak Jurnal Guru', 'href' => 'https://jurnalguru.skanamber.net/login.php'],
            ['label' => 'Rekap Jurnal Kelas', 'href' => 'https://jurnalguru.skanamber.net/rekapKelas'],
        ],
        'Laporan PPDB dan MPLS' => [
            ['label' => 'Laporan PPDB', 'href' => asset('dokumen/LAPORAN_PPDB_SMKN_6_JEMBER_TP. 2023-2024.pdf')],
            ['label' => 'Laporan MPLS', 'href' => asset('dokumen/LAPORAN_MPLS_SMKN_6_JEMBER_TP. 2023-2024.pdf')],
        ],
    ];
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
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Laporan yang dapat diakses</h5>
                <p class="text-muted">Pilih laporan untuk membukanya di area tampilan di bawah.</p>
                <div class="row g-3">
                  @foreach($principalReportGroups as $groupTitle => $reports)
                    <div class="col-12 col-lg-6 col-xxl-4">
                      <div class="card h-100 border">
                        <div class="card-body">
                          <h6 class="fw-bold mb-3">{{ $groupTitle }}</h6>
                          <div class="d-grid gap-2">
                            @foreach($reports as $report)
                              <a class="btn btn-outline-primary text-start" href="{{ $report['href'] }}" target="isinya">
                                <i class="bi bi-box-arrow-up-right me-2"></i>{{ $report['label'] }}
                              </a>
                            @endforeach
                          </div>
                        </div>
                      </div>
                    </div>
                  @endforeach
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
