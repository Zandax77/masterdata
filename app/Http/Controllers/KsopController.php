<?php

namespace App\Http\Controllers;

use App\Models\Ksop;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KsopController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeViewer($request);

        $ksop = Ksop::latest('id')->first();
        $embedUrl = null;
        $embedError = null;
        $sourceLink = $ksop?->url ?: $ksop?->link;
        $sourceType = $ksop?->keterangan;

        if ($sourceLink) {
            if (! in_array($sourceType, ['drive', 'docs', 'pdf'], true)) {
                $sourceType = $this->inferType($sourceLink);
            }

            if ($sourceType === null) {
                $embedError = 'Pilih jenis tautan yang sesuai untuk menampilkan dokumen ini.';
            } else {
                try {
                    $embedUrl = $this->buildEmbedUrl($sourceType, $sourceLink);
                } catch (ValidationException $exception) {
                    $embedError = $exception->errors()['link'][0] ?? 'Tautan KOSP tidak valid.';
                }
            }
        }

        return view('ksop', [
            'ksop' => $ksop,
            'sourceLink' => $sourceLink,
            'sourceType' => $sourceType,
            'embedUrl' => $embedUrl,
            'embedError' => $embedError,
            'canEdit' => $request->session()->get('jabatan') === 'adm',
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeEditor($request);

        $validated = $request->validate([
            'jenis' => 'required|in:drive,docs,pdf',
            'link' => 'required|url|max:2048',
        ]);

        $this->buildEmbedUrl($validated['jenis'], $validated['link']);

        $ksop = Ksop::latest('id')->first() ?? new Ksop();
        $ksop->judul = 'KOSP';
        $ksop->link = null;
        $ksop->url = $validated['link'];
        $ksop->dokumen = null;
        $ksop->keterangan = $validated['jenis'];
        $ksop->save();

        return redirect('ksop')->with('status', 'Tautan KOSP berhasil disimpan.');
    }

    private function buildEmbedUrl(string $jenis, string $link): string
    {
        $parts = parse_url($link);
        if (! is_array($parts)
            || strtolower($parts['scheme'] ?? '') !== 'https'
            || empty($parts['host'])
            || isset($parts['user'])
            || isset($parts['pass'])) {
            throw ValidationException::withMessages([
                'link' => 'Gunakan tautan HTTPS yang valid.',
            ]);
        }

        $host = strtolower($parts['host']);
        $path = $parts['path'] ?? '';

        if ($jenis === 'drive') {
            if ($host !== 'drive.google.com') {
                throw ValidationException::withMessages([
                    'link' => 'Untuk jenis Google Drive, gunakan tautan drive.google.com.',
                ]);
            }

            parse_str($parts['query'] ?? '', $query);

            if (preg_match('~/(?:drive/)?(?:u/\d+/)?folders/([^/]+)~', $path, $matches)) {
                $id = $matches[1];

                return 'https://drive.google.com/embeddedfolderview?id='.rawurlencode($id).'#grid';
            }

            if (preg_match('~/file/d/([^/]+)~', $path, $matches)) {
                $id = $matches[1];
            } else {
                $id = $query['id'] ?? null;
            }

            if (! is_string($id) || $id === '') {
                throw ValidationException::withMessages([
                    'link' => 'Tautan Google Drive harus mengarah ke file atau folder.',
                ]);
            }

            return 'https://drive.google.com/file/d/'.rawurlencode($id).'/preview';
        }

        if ($jenis === 'docs') {
            if ($host !== 'docs.google.com'
                || ! preg_match('~/(document|spreadsheets|presentation)/(?:u/\d+/)?d/([^/]+)~', $path, $matches)) {
                throw ValidationException::withMessages([
                    'link' => 'Gunakan tautan dokumen Google Docs, Sheets, atau Slides yang valid.',
                ]);
            }

            $format = $matches[1] === 'presentation' ? 'embed' : 'preview';

            return 'https://docs.google.com/'.$matches[1].'/d/'.rawurlencode($matches[2]).'/'.$format;
        }

        if ($jenis === 'pdf' && str_ends_with(strtolower($path), '.pdf')) {
            return $link;
        }

        throw ValidationException::withMessages([
            'link' => 'Untuk jenis PDF, tautan harus mengarah langsung ke berkas .pdf.',
        ]);
    }

    private function inferType(string $link): ?string
    {
        $host = strtolower((string) parse_url($link, PHP_URL_HOST));
        if ($host === 'drive.google.com') {
            return 'drive';
        }
        if ($host === 'docs.google.com') {
            return 'docs';
        }
        if (str_ends_with(strtolower((string) parse_url($link, PHP_URL_PATH)), '.pdf')) {
            return 'pdf';
        }

        return null;
    }

    private function authorizeViewer(Request $request): void
    {
        abort_unless(
            $request->session()->has('opr')
                && in_array($request->session()->get('jabatan'), ['adm', 'kepsek'], true),
            403
        );
    }

    private function authorizeEditor(Request $request): void
    {
        abort_unless(
            $request->session()->has('opr')
                && $request->session()->get('jabatan') === 'adm',
            403
        );
    }
}
