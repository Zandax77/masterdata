<?php

namespace Tests\Feature;

use App\Models\Blud;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BludPdfUploadTest extends TestCase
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

        Schema::connection('sqlite')->create('bluds', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
            $table->string('periode', 9);
            $table->string('tipe')->default('drive');
            $table->string('judul')->nullable();
            $table->string('link');
        });
    }

    public function test_admin_can_upload_and_view_a_blud_pdf(): void
    {
        Storage::fake('public');
        Blud::create([
            'periode' => '2026-2027',
            'tipe' => 'drive',
            'judul' => 'Laporan BLUD Google Drive',
            'link' => 'https://drive.google.com/file/d/test',
        ]);
        $file = UploadedFile::fake()->createWithContent('laporan-blud.pdf', "%PDF-1.4\nBLUD report");

        $response = $this->withSession(['opr' => 'Admin', 'jabatan' => 'adm'])
            ->post('/simpanBlud', [
                'periode' => '2026-2027',
                'tipe' => 'pdf',
                'judul' => 'Laporan Keuangan BLUD',
                'link' => '',
                'file' => $file,
            ]);

        $report = Blud::where('tipe', 'pdf')->firstOrFail();
        $response->assertRedirect('/blud?embed=1&id='.$report->id);
        $response->assertSessionHas('success', 'Dokumen PDF BLUD berhasil diunggah.');
        $this->assertSame('pdf', $report->tipe);
        $this->assertStringStartsWith('blud/', $report->link);
        Storage::disk('public')->assertExists($report->link);

        $this->get('/blud?embed=1&id='.$report->id)
            ->assertOk()
            ->assertSee('src="'.route('blud.file', $report->id, false).'"', false)
            ->assertSee('alert-success', false)
            ->assertSee('Dokumen PDF BLUD berhasil diunggah.')
            ->assertSee('Laporan Keuangan BLUD')
            ->assertSee('2026-2027 — Laporan Keuangan BLUD (PDF)')
            ->assertSee('Pilih file PDF maksimal 10 MB.')
            ->assertSee('Tambah Laporan');

        $pdfResponse = $this->get(route('blud.file', $report->id));
        $pdfResponse->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('inline', $pdfResponse->headers->get('Content-Disposition'));

        $this->get('/blud')
            ->assertOk()
            ->assertSee('Pilih file PDF maksimal 10 MB.');
    }

    public function test_kepsek_can_view_blud_reports_without_edit_controls(): void
    {
        Storage::fake('public');
        $path = 'blud/laporan-kepsek.pdf';
        Storage::disk('public')->put($path, "%PDF-1.4\nBLUD report");
        $report = Blud::create([
            'periode' => '2026-2027',
            'tipe' => 'pdf',
            'judul' => 'Laporan Keuangan BLUD',
            'link' => $path,
        ]);

        $this->withSession(['opr' => 'Kepala Sekolah', 'jabatan' => 'kepsek'])
            ->get('/blud?embed=1&id='.$report->id)
            ->assertOk()
            ->assertSee('Laporan Keuangan BLUD')
            ->assertSee('src="'.route('blud.file', $report->id, false).'"', false)
            ->assertDontSee('Tambah Laporan')
            ->assertDontSee('simpanBlud')
            ->assertDontSee('Pilih dokumen PDF');

        $this->get(route('blud.file', $report->id))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->get('/blud?id='.$report->id)
            ->assertOk()
            ->assertDontSee('Tambah Laporan')
            ->assertDontSee('hapusBlud');
    }

    public function test_kepsek_cannot_add_or_delete_blud_reports(): void
    {
        Storage::fake('public');
        $path = 'blud/laporan-kepsek.pdf';
        Storage::disk('public')->put($path, "%PDF-1.4\nBLUD report");
        $report = Blud::create([
            'periode' => '2026-2027',
            'tipe' => 'pdf',
            'judul' => 'Laporan Keuangan BLUD',
            'link' => $path,
        ]);

        $this->withSession(['opr' => 'Kepala Sekolah', 'jabatan' => 'kepsek'])
            ->post('/simpanBlud', [
                'periode' => '2026-2027',
                'tipe' => 'drive',
                'link' => 'https://drive.google.com/file/d/test',
            ])
            ->assertForbidden();

        $this->get('/hapusBlud/'.$report->id)->assertForbidden();
        $this->get(route('blud.file', $report->id))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertSame(1, Blud::count());
        Storage::disk('public')->assertExists($path);
    }

    public function test_non_pdf_upload_is_rejected(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->create('laporan.txt', 20, 'text/plain');

        $this->withSession(['opr' => 'Admin', 'jabatan' => 'adm'])
            ->from('/blud')
            ->post('/simpanBlud', [
                'periode' => '2026-2027',
                'tipe' => 'pdf',
                'file' => $file,
            ])
            ->assertRedirect('/blud')
            ->assertSessionHasErrors('file');

        $this->get('/blud')
            ->assertOk()
            ->assertSee('alert-danger', false);

        $this->assertSame(0, Blud::count());
    }

    public function test_upload_error_is_shown_in_the_embed_modal(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->create('laporan.txt', 20, 'text/plain');

        $this->withSession(['opr' => 'Admin', 'jabatan' => 'adm'])
            ->from('/blud?embed=1')
            ->post('/simpanBlud', [
                'periode' => '2026-2027',
                'tipe' => 'pdf',
                'file' => $file,
            ])
            ->assertRedirect('/blud?embed=1')
            ->assertSessionHasErrors('file');

        $this->get('/blud?embed=1')
            ->assertOk()
            ->assertSee('alert alert-danger', false)
            ->assertSee('Pilih dokumen PDF')
            ->assertSee('bootstrap.Modal.getOrCreateInstance', false);
    }

    public function test_pdf_over_10_mb_is_rejected(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->create('laporan.pdf', 10241, 'application/pdf');

        $this->withSession(['opr' => 'Admin', 'jabatan' => 'adm'])
            ->from('/blud')
            ->post('/simpanBlud', [
                'periode' => '2026-2027',
                'tipe' => 'pdf',
                'file' => $file,
            ])
            ->assertRedirect('/blud')
            ->assertSessionHasErrors([
                'file' => 'Ukuran PDF maksimal 10 MB.',
            ]);

        $this->assertSame(0, Blud::count());
    }

    public function test_deleting_a_blud_pdf_removes_its_stored_file(): void
    {
        Storage::fake('public');
        $path = 'blud/report.pdf';
        Storage::disk('public')->put($path, "%PDF-1.4\nBLUD report");
        $report = Blud::create([
            'periode' => '2026-2027',
            'tipe' => 'pdf',
            'judul' => 'Laporan BLUD',
            'link' => $path,
        ]);

        $this->withSession(['opr' => 'Admin', 'jabatan' => 'adm'])
            ->get('/hapusBlud/'.$report->id)
            ->assertRedirect('/blud?embed=1');

        $this->assertSame(0, Blud::count());
        Storage::disk('public')->assertMissing($path);
    }
}
