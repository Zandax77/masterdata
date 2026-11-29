@extends('pages-blank')
@section('isi')
<main>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

                <img src="{{asset('images/smk6 copy.png')}}" alt="" width="150" height="150">

              <div class="card mb-3">

                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Buat Akun Pengguna</h5>
                    <p class="text-center small">Masukkan data personal anda untuk membuat akun pengguna</p>
                  </div>

                  @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                      <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                      </ul>
                    </div>
                  @endif

                  <form class="row g-3 needs-validation" action="simpanOperator" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="col-12">
                      <label for="yourName" class="form-label">Nama anda :</label>
                      <input type="text" name="nama" class="form-control" id="yourName" value="{{ old('nama') }}" required>
                      <div class="invalid-feedback">Silahkan isikan nama lengkap anda!</div>
                    </div>

                    <div class="col-12">
                      <label for="yourEmail" class="form-label">alamat Email :</label>
                      <input type="email" name="email" class="form-control" id="yourEmail" value="{{ old('email') }}" required>
                      <div class="invalid-feedback">Masukkan alamat email aktif anda!</div>
                    </div>

                    <div class="col-12">
                      <label for="yourUsername" class="form-label">Kode pengguna :</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text" id="inputGroupPrepend">@</span>
                        <input type="text" name="kode" class="form-control" id="yourUsername" value="{{ old('kode') }}" required>
                        <div class="invalid-feedback">Buat kode pengguna</div>
                      </div>
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Sandi :</label>
                      <input type="password" name="sandi" class="form-control" id="yourPassword" minlength="8" required>
                      <div class="invalid-feedback">Buat kata sandi minimal 8 karakter!</div>
                    </div>

                    <div class="col-12">
                        <label for="jabatan">Peran akun :</label>
                        <select name="jabatan" id="jabatan" class="form-control" required>
                            <option value="">Pilih peran</option>
                            <option value="adm" @selected(old('jabatan') === 'adm')>Tata Administrasi</option>
                            <option value="adminWaka" @selected(old('jabatan') === 'adminWaka')>Admin Waka</option>
                            <option value="kepsek" @selected(old('jabatan') === 'kepsek')>Kepala Sekolah</option>
                            <option value="kurikulum" @selected(old('jabatan') === 'kurikulum')>Kurikulum</option>
                            <option value="kesiswaan" @selected(old('jabatan') === 'kesiswaan')>Kesiswaan</option>
                            <option value="sarana" @selected(old('jabatan') === 'sarana')>Sarana</option>
                            <option value="humas" @selected(old('jabatan') === 'humas')>Humas</option>
                            <option value="rpl" @selected(old('jabatan') === 'rpl')>RPL</option>
                            <option value="dkv" @selected(old('jabatan') === 'dkv')>DKV</option>
                            <option value="akl" @selected(old('jabatan') === 'akl')>AKL</option>
                            <option value="bdp" @selected(old('jabatan') === 'bdp')>BDP</option>
                            <option value="mp" @selected(old('jabatan') === 'mp')>MP</option>
                            <option value="kkbt" @selected(old('jabatan') === 'kkbt')>KKBT</option>
                            <option value="pkl" @selected(old('jabatan') === 'pkl')>PKL</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="foto" class="form-label">Foto :</label>
                        <input type="file" name="foto" class="form-control" id="fotomu" required>
                        <div class="invalid-feedback">Masukkan pasphoto anda!</div>
                    </div>

                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Daftarkan Akun</button>
                    </div>
                    <div class="col-12">
                      <p class="small mb-0">Sudah memiliki akun? <a href="login">Log in</a></p>
                      <p class="small mb-0">Akun harus disetujui admin sebelum dapat digunakan.</p>
                    </div>
                  </form>

                </div>
              </div>
            </div>
          </div>
        </div>

      </section>

    </div>
  </main><!-- End #main -->
  @endsection
