<?php

namespace Tests\Feature;

use App\Models\Mpls;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MplsReportTest extends TestCase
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

        Schema::connection('sqlite')->create('mpls', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
            $table->string('judul');
            $table->string('periode', 9)->nullable();
            $table->string('tipe')->default('drive');
            $table->string('link')->nullable();
            $table->string('dokumen')->nullable();
            $table->string('keterangan');
        });
    }

    public function test_admin_can_upload_and_view_an_mpls_pdf(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->createWithContent('laporan-mpls.pdf', "%PDF-1.4\nMPLS report");

        $response = $this->withSession(['opr' => 'Admin', 'jabatan' => 'adm'])
            ->post('/simpanMpls', [
                'periode' => '2026-2027',
                'judul' => 'Laporan Kegiatan MPLS',
                'tipe' => 'pdf',
                'link' => '',
                'file' => $file,
            ]);

        $report = Mpls::firstOrFail();
        $response->assertRedirect('/mpls?embed=1&id='.$report->id)
            ->assertSessionHas('success', 'Dokumen PDF MPLS berhasil diunggah.');
        $this->assertSame('pdf', $report->tipe);
        $this->assertSame('2026-2027', $report->periode);
        Storage::disk('public')->assertExists($report->link);

        $this->get('/mpls?embed=1&id='.$report->id)
            ->assertOk()
            ->assertSee(asset('NiceAdmin/assets/vendor/bootstrap/css/bootstrap.min.css'))
            ->assertSee(asset('NiceAdmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js'))
            ->assertSee('alert-success', false)
            ->assertSee('Dokumen PDF MPLS berhasil diunggah.')
            ->assertSee('src="'.route('mpls.file', $report->id, false).'"', false)
            ->assertSee('Laporan Kegiatan MPLS');

        $this->get(route('mpls.file', $report->id))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_existing_static_mpls_report_remains_available_before_new_reports_are_added(): void
    {
        $this->withSession(['opr' => 'Kepala Sekolah', 'jabatan' => 'kepsek'])
            ->get('/mpls?embed=1')
            ->assertOk()
            ->assertSee('Laporan MPLS 2023-2024')
            ->assertSee(
                'src="'.asset('dokumen/LAPORAN_MPLS_SMKN_6_JEMBER_TP. 2023-2024.pdf').'"',
                false
            );
    }

    public function test_admin_can_save_a_google_docs_report_as_preview(): void
    {
        $this->withSession(['opr' => 'Admin', 'jabatan' => 'adm'])
            ->post('/simpanMpls', [
                'periode' => '2026-2027',
                'judul' => 'Dokumen Panduan MPLS',
                'tipe' => 'docs',
                'link' => 'https://docs.google.com/document/d/Abc123/edit',
            ])
            ->assertRedirect('/mpls?embed=1&id=1')
            ->assertSessionHas('success', 'Tautan laporan MPLS berhasil disimpan.');

        $this->get('/mpls?embed=1&id=1')
            ->assertOk()
            ->assertSee('src="https://docs.google.com/document/d/Abc123/preview"', false);
    }

    public function test_invalid_mpls_pdf_upload_shows_an_error_alert(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->create('laporan.txt', 20, 'text/plain');

        $this->withSession(['opr' => 'Admin', 'jabatan' => 'adm'])
            ->from('/mpls?embed=1')
            ->post('/simpanMpls', [
                'periode' => '2026-2027',
                'judul' => 'Laporan MPLS',
                'tipe' => 'pdf',
                'file' => $file,
            ])
            ->assertRedirect('/mpls?embed=1')
            ->assertSessionHasErrors('file');

        $this->get('/mpls?embed=1')
            ->assertOk()
            ->assertSee('alert alert-danger', false)
            ->assertSee('Pilih dokumen PDF')
            ->assertSee('bootstrap.Modal.getOrCreateInstance', false);

        $this->assertSame(0, Mpls::count());
    }

    public function test_kepsek_can_view_reports_but_cannot_add_them(): void
    {
        Storage::fake('public');
        $path = 'mpls/laporan.pdf';
        Storage::disk('public')->put($path, "%PDF-1.4\nMPLS report");
        $report = Mpls::create([
            'periode' => '2026-2027',
            'judul' => 'Laporan MPLS',
            'tipe' => 'pdf',
            'link' => $path,
            'dokumen' => null,
            'keterangan' => 'Dokumen PDF',
        ]);

        $this->withSession(['opr' => 'Kepala Sekolah', 'jabatan' => 'kepsek'])
            ->get('/mpls?embed=1&id='.$report->id)
            ->assertOk()
            ->assertSee('src="'.route('mpls.file', $report->id, false).'"', false)
            ->assertDontSee('Tambah Laporan');

        $this->get(route('mpls.file', $report->id))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->post('/simpanMpls', [
            'periode' => '2026-2027',
            'judul' => 'Laporan MPLS',
            'tipe' => 'drive',
            'link' => 'https://drive.google.com/file/d/test',
        ])->assertForbidden();
    }
}
