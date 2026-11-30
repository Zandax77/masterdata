<?php

namespace Tests\Feature;

use App\Models\Blud;
use App\Models\Ksop;
use App\Models\Petugas;
use App\Models\Progli;
use App\Models\Waka;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AccountAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.prefix' => '',
            'database.connections.sqlite.foreign_key_constraints' => true,
        ]);
        DB::purge('sqlite');

        Schema::connection('sqlite')->create('petugas', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('jabatan');
            $table->string('kode');
            $table->string('sandi');
            $table->string('foto');
            $table->string('status');
        });

        Schema::connection('sqlite')->create('bluds', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
            $table->string('periode', 9);
            $table->string('judul')->nullable();
            $table->string('link');
            $table->string('tipe')->default('drive');
        });

        Schema::connection('sqlite')->create('ksops', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
            $table->string('judul');
            $table->string('link')->nullable();
            $table->string('dokumen')->nullable();
            $table->string('keterangan');
            $table->text('url')->nullable();
        });

        Schema::connection('sqlite')->create('wakas', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
            $table->string('bagian');
            $table->string('judul');
            $table->string('link')->nullable();
            $table->string('dokumen')->nullable();
            $table->string('keterangan');
        });

        Schema::connection('sqlite')->create('proglis', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
            $table->string('jurusan');
            $table->string('judul');
            $table->string('link')->nullable();
            $table->string('dokumen')->nullable();
        });
    }

    public function test_admin_can_view_registered_accounts_without_credentials(): void
    {
        $user = $this->createUser('guru@example.test', 'kurikulum');
        $admin = $this->createUser('admin@example.test', 'adm');
        $admin->nama = 'Admin';
        $admin->foto = 'sup1.jpg';
        $admin->save();

        $this->withSession(['opr' => 'Admin', 'jabatan' => 'adm'])
            ->get('/admin')
            ->assertOk()
            ->assertSessionHas('petugas_id', $admin->id)
            ->assertSee('Selamat datang, Admin')
            ->assertSee('Pilih menu di sisi kiri')
            ->assertSee('src="https://smkn6jember-news.blogspot.com/"', false)
            ->assertSee('src="'.asset('images/sup1.jpg').'"', false)
            ->assertSee('<h6>Admin</h6>', false)
            ->assertSee('<span>Tata Administrasi</span>', false)
            ->assertSee('href="operator" target="isinya"', false);

        $this->get('/operator')
            ->assertOk()
            ->assertSee('Data Pengguna')
            ->assertSee('guru@example.test')
            ->assertSee('Kurikulum')
            ->assertDontSee($user->kode)
            ->assertDontSee($user->sandi);
    }

    public function test_admin_dashboard_requires_a_valid_admin_role_in_session(): void
    {
        $this->withSession(['opr' => 'Admin'])
            ->get('/admin')
            ->assertRedirect('/login');
    }

    public function test_admin_role_can_open_admin_waka_dashboard(): void
    {
        $this->withSession(['opr' => 'Admin Utama', 'jabatan' => 'adm'])
            ->get('/adminWaka')
            ->assertOk();
    }

    public function test_non_admin_cannot_open_user_management(): void
    {
        $user = $this->createUser('pending@example.test', 'kepsek');
        $user->status = 'menunggu';
        $user->save();

        $this->withSession(['opr' => 'Kepala Sekolah', 'jabatan' => 'kepsek'])
            ->get('/operator')
            ->assertForbidden();

        $this->post('/setujui/'.$user->id)->assertForbidden();
        $this->assertSame('menunggu', $user->fresh()->status);
    }

    public function test_registration_form_offers_kepsek_role(): void
    {
        $this->get('/regOperator')
            ->assertOk()
            ->assertSee('value="kepsek"', false)
            ->assertSee('Kepala Sekolah');
    }

    public function test_public_landing_lists_blud_and_ksop(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<h4>BLUD</h4>', false)
            ->assertSee('laporan keuangan BLUD sekolah')
            ->assertSee('<h4>KSOP</h4>', false)
            ->assertSee('Kurikulum Operasional Satuan Pendidikan');
    }

    public function test_admin_can_approve_a_registered_account(): void
    {
        $user = $this->createUser('waiting@example.test', 'kepsek');
        $user->status = 'menunggu';
        $user->save();

        $this->withSession(['opr' => 'Admin', 'jabatan' => 'adm'])
            ->post('/setujui/'.$user->id)
            ->assertRedirect('/operator');

        $this->assertSame('disetujui', $user->fresh()->status);
    }

    public function test_kepsek_login_opens_dashboard_with_summary_and_quick_links(): void
    {
        $user = $this->createUser('kepsek@example.test', 'kepsek', 'Password123!');
        Blud::create([
            'periode' => '2026-2027',
            'tipe' => 'pdf',
            'judul' => 'Laporan Keuangan',
            'link' => 'blud/laporan.pdf',
        ]);
        Ksop::create([
            'judul' => 'KOSP',
            'link' => 'https://example.test/kosp.pdf',
            'dokumen' => null,
            'keterangan' => 'pdf',
            'url' => 'https://example.test/kosp.pdf',
        ]);
        Waka::create([
            'bagian' => 'Kurikulum',
            'judul' => 'Program Kerja',
            'link' => null,
            'dokumen' => 'program.pdf',
            'keterangan' => 'PDF',
        ]);
        Progli::create([
            'jurusan' => 'RPL',
            'judul' => 'Dokumen Program',
            'link' => null,
            'dokumen' => 'program-rpl.pdf',
        ]);

        $this->post('/prosesLogin', [
            'kode' => 'kepsek@example.test',
            'sandi' => 'Password123!',
        ])
            ->assertRedirect('/admin')
            ->assertSessionHas('petugas_id', $user->id);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Data Pendidik(Guru)')
            ->assertSee('Ringkasan untuk Kepala Sekolah')
            ->assertSee('Periode terbaru: 2026-2027')
            ->assertSee('Dokumen KOSP / KSOP')
            ->assertSee('Diperbarui')
            ->assertSee('Dokumen Wakil Kepala')
            ->assertSee('Dokumen Program Keahlian')
            ->assertSee('Akses cepat')
            ->assertDontSee('Laporan yang dapat diakses')
            ->assertSee('href="blud?embed=1" target="isinya"', false)
            ->assertSee('href="ksop" target="isinya"', false)
            ->assertSee('href="mpls?embed=1" target="isinya"', false)
            ->assertSee('<h6>Test User</h6>', false)
            ->assertSee('<span>Kepala Sekolah</span>', false)
            ->assertSee('Kurikulum')
            ->assertSee('Kesiswaan')
            ->assertSee('Sarana')
            ->assertSee('Humas')
            ->assertSee('href="blud?embed=1" target="isinya"', false)
            ->assertDontSee('Data Pengguna');
    }

    public function test_kepsek_dashboard_shows_empty_states_when_no_reports_exist(): void
    {
        $user = $this->createUser('kepsek-empty@example.test', 'kepsek');

        $this->withSession([
            'opr' => $user->nama,
            'jabatan' => 'kepsek',
            'petugas_id' => $user->id,
        ])
            ->get('/admin')
            ->assertOk()
            ->assertSee('Belum ada laporan tersimpan')
            ->assertSee('Belum tersedia')
            ->assertSee('class="kepsek-summary-value">0</p>', false);
    }

    public function test_legacy_password_is_rehashed_after_successful_login(): void
    {
        $legacyPassword = 'Password123!';
        $user = $this->createUser('legacy@example.test', 'kepsek');
        $user->sandi = md5($legacyPassword);
        $user->save();

        $this->post('/prosesLogin', [
            'kode' => 'legacy@example.test',
            'sandi' => $legacyPassword,
        ])->assertRedirect('/admin');

        $user->refresh();
        $this->assertNotSame(md5($legacyPassword), $user->sandi);
        $this->assertTrue(Hash::check($legacyPassword, $user->sandi));
    }

    private function createUser(
        string $email,
        string $role,
        string $password = 'Password123!'
    ): Petugas {
        return Petugas::create([
            'nama' => 'Test User',
            'email' => $email,
            'jabatan' => $role,
            'kode' => md5($email),
            'sandi' => Hash::make($password),
            'foto' => 'test.jpg',
            'status' => 'disetujui',
        ]);
    }
}
