<?php

namespace Tests\Feature;

use App\Models\Petugas;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class InitialAdminSeederTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.prefix' => '',
            'database.connections.sqlite.foreign_key_constraints' => true,
            'bootstrap_admin.name' => null,
            'bootstrap_admin.email' => null,
            'bootstrap_admin.code' => null,
            'bootstrap_admin.password' => null,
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
    }

    public function test_database_seeder_creates_an_approved_admin_only_once(): void
    {
        config([
            'bootstrap_admin.name' => 'Admin Utama',
            'bootstrap_admin.email' => 'admin@example.test',
            'bootstrap_admin.code' => 'login-code-unique',
            'bootstrap_admin.password' => 'very-strong-password',
        ]);

        $this->seed(DatabaseSeeder::class);
        config([
            'bootstrap_admin.name' => null,
            'bootstrap_admin.email' => null,
            'bootstrap_admin.code' => null,
            'bootstrap_admin.password' => null,
        ]);
        $this->seed(DatabaseSeeder::class);

        $admin = Petugas::where('email', 'admin@example.test')->first();

        $this->assertNotNull($admin);
        $this->assertSame(1, Petugas::count());
        $this->assertSame('adm', $admin->jabatan);
        $this->assertSame('disetujui', $admin->status);
        $this->assertSame(md5('login-code-unique'), $admin->kode);
        $this->assertTrue(Hash::check('very-strong-password', $admin->sandi));
        $this->assertSame('admin.jpg', $admin->foto);
    }

    public function test_database_seeder_requires_credentials_for_an_empty_database(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Set valid BOOTSTRAP_ADMIN_NAME');

        $this->seed(DatabaseSeeder::class);
    }

    public function test_database_seeder_accepts_six_character_login_code_and_password(): void
    {
        config([
            'bootstrap_admin.name' => 'Admin Utama',
            'bootstrap_admin.email' => 'admin@example.test',
            'bootstrap_admin.code' => 'abc123',
            'bootstrap_admin.password' => 'secret',
        ]);

        $this->seed(DatabaseSeeder::class);

        $admin = Petugas::where('email', 'admin@example.test')->first();

        $this->assertNotNull($admin);
        $this->assertSame(md5('abc123'), $admin->kode);
        $this->assertTrue(Hash::check('secret', $admin->sandi));

        $this->post('/prosesLogin', [
            'kode' => 'abc123',
            'sandi' => 'secret',
        ])
            ->assertRedirect('/admin')
            ->assertSessionHas('petugas_id', $admin->id);
    }

    public function test_database_seeder_rejects_login_code_shorter_than_six_characters(): void
    {
        config([
            'bootstrap_admin.name' => 'Admin Utama',
            'bootstrap_admin.email' => 'admin@example.test',
            'bootstrap_admin.code' => 'abc12',
            'bootstrap_admin.password' => 'secret',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('login code (6-255 characters)');

        $this->seed(DatabaseSeeder::class);
    }

    public function test_database_seeder_rejects_password_shorter_than_six_characters(): void
    {
        config([
            'bootstrap_admin.name' => 'Admin Utama',
            'bootstrap_admin.email' => 'admin@example.test',
            'bootstrap_admin.code' => 'abc123',
            'bootstrap_admin.password' => 'secre',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('password (6-72 characters)');

        $this->seed(DatabaseSeeder::class);
    }

    public function test_database_seeder_does_not_promote_pending_accounts(): void
    {
        Petugas::create([
            'nama' => 'Unapproved',
            'email' => 'pending@example.test',
            'jabatan' => 'adm',
            'kode' => md5('pending-login-code'),
            'sandi' => Hash::make('pending-password'),
            'foto' => 'admin.jpg',
            'status' => 'menunggu',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('accounts already exist');

        $this->seed(DatabaseSeeder::class);
    }
}
