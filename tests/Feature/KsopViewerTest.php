<?php

namespace Tests\Feature;

use App\Models\Ksop;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class KsopViewerTest extends TestCase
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

        Schema::connection('sqlite')->create('ksops', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
            $table->string('judul');
            $table->string('link')->nullable();
            $table->string('dokumen')->nullable();
            $table->string('keterangan');
        });

        $migration = require base_path('database/migrations/2026_11_29_020000_add_url_to_ksops_table.php');
        $migration->up();
    }

    public function test_admin_can_save_drive_docs_and_pdf_links_for_iframe_display(): void
    {
        $this->withSession(['opr' => 'Admin', 'jabatan' => 'adm']);

        $cases = [
            [
                'jenis' => 'drive',
                'link' => 'https://drive.google.com/file/d/DriveFile123/view?usp=sharing',
                'embed' => 'https://drive.google.com/file/d/DriveFile123/preview',
            ],
            [
                'jenis' => 'drive',
                'link' => 'https://drive.google.com/drive/u/0/folders/Folder123',
                'embed' => 'https://drive.google.com/embeddedfolderview?id=Folder123#grid',
            ],
            [
                'jenis' => 'docs',
                'link' => 'https://docs.google.com/document/u/0/d/Document123/edit',
                'embed' => 'https://docs.google.com/document/d/Document123/preview',
            ],
            [
                'jenis' => 'pdf',
                'link' => 'https://example.test/documents/kosp.pdf?token='.str_repeat('x', 300),
                'embed' => 'https://example.test/documents/kosp.pdf?token='.str_repeat('x', 300),
            ],
        ];

        foreach ($cases as $case) {
            $this->post('/simpanKsop', [
                'jenis' => $case['jenis'],
                'link' => $case['link'],
            ])->assertRedirect('/ksop');

            $this->get('/ksop')
                ->assertOk()
                ->assertSee('src="'.$case['embed'].'"', false);
        }

        $this->assertSame(1, Ksop::count());
        $this->assertSame('pdf', Ksop::first()->keterangan);
    }

    public function test_kepsek_can_view_but_cannot_change_kosp_link(): void
    {
        Ksop::create([
            'judul' => 'KOSP',
            'link' => 'https://docs.google.com/document/d/Document123/edit',
            'dokumen' => null,
            'keterangan' => 'docs',
        ]);

        $this->withSession(['opr' => 'Kepala Sekolah', 'jabatan' => 'kepsek'])
            ->get('/ksop')
            ->assertOk()
            ->assertSee('src="https://docs.google.com/document/d/Document123/preview"', false)
            ->assertDontSee('name="link"', false);

        $this->post('/simpanKsop', [
            'jenis' => 'pdf',
            'link' => 'https://example.test/documents/other.pdf',
        ])->assertForbidden();
    }

    public function test_link_must_match_the_selected_embed_type(): void
    {
        $this->withSession(['opr' => 'Admin', 'jabatan' => 'adm'])
            ->from('/ksop')
            ->post('/simpanKsop', [
                'jenis' => 'drive',
                'link' => 'https://example.test/documents/kosp.pdf',
            ])
            ->assertRedirect('/ksop')
            ->assertSessionHasErrors('link');

        $this->assertSame(0, Ksop::count());
    }

    public function test_migration_adds_storage_for_long_urls(): void
    {
        $this->assertTrue(Schema::connection('sqlite')->hasColumn('ksops', 'url'));
    }
}
