<?php

namespace App\Http\Controllers;

use App\Models\Mpls;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MplsController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->session()->has('opr')) {
            return redirect('login');
        }

        abort_unless(
            in_array($request->session()->get('jabatan'), ['adm', 'kepsek'], true),
            403
        );

        $reports = Mpls::orderByDesc('periode')->orderByDesc('id')->get();
        $id = $request->query('id');
        $active = $id === null
            ? $reports->first()
            : $reports->firstWhere('id', (int) $id);

        return view('mpls-embed', [
            'reports' => $reports,
            'active' => $active,
        ]);
    }

    public function file(Request $request, int $id)
    {
        if (! $request->session()->has('opr')) {
            return redirect('login');
        }

        abort_unless(
            in_array($request->session()->get('jabatan'), ['adm', 'kepsek'], true),
            403
        );

        $report = Mpls::findOrFail($id);
        abort_unless($report->tipe === 'pdf' && str_starts_with($report->link, 'mpls/'), 404);

        $disk = Storage::disk('public');
        abort_unless($disk->exists($report->link), 404);

        return $disk->response(
            $report->link,
            'laporan-mpls-'.$report->id.'.pdf',
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ],
            'inline'
        );
    }

    public function store(Request $request)
    {
        if ($redirect = $this->ensureAdminAccess($request)) {
            return $redirect;
        }

        $rules = [
            'periode' => 'required|string|max:9',
            'judul' => 'required|string|max:255',
            'tipe' => 'required|in:drive,docs,pdf',
        ];

        if ($request->input('tipe') === 'pdf') {
            $rules['file'] = 'required|file|mimes:pdf|max:10240';
            $rules['link'] = 'prohibited';
        } else {
            $rules['link'] = 'required|url|max:2048';
            $rules['file'] = 'prohibited';
        }

        $validated = $request->validate($rules, [
            'file.uploaded' => 'PDF gagal diunggah. Batas aplikasi adalah 10 MB, tetapi batas PHP server saat ini adalah '.ini_get('upload_max_filesize').'.',
            'file.max' => 'Ukuran PDF maksimal 10 MB.',
        ]);

        $link = $validated['link'] ?? null;
        if ($validated['tipe'] === 'pdf') {
            $link = $validated['file']->store('mpls', 'public');
            if (! is_string($link) || $link === '') {
                return back()->withErrors([
                    'file' => 'Dokumen PDF MPLS gagal disimpan. Silakan coba lagi.',
                ])->withInput();
            }
        }

        $report = Mpls::create([
            'periode' => $validated['periode'],
            'judul' => $validated['judul'],
            'tipe' => $validated['tipe'],
            'link' => $link,
            'dokumen' => null,
            'keterangan' => match ($validated['tipe']) {
                'pdf' => 'Dokumen PDF',
                'docs' => 'Google Docs',
                default => 'Google Drive',
            },
        ]);

        $message = $validated['tipe'] === 'pdf'
            ? 'Dokumen PDF MPLS berhasil diunggah.'
            : 'Tautan laporan MPLS berhasil disimpan.';

        return redirect('mpls?embed=1&id='.$report->id)->with('success', $message);
    }

    private function ensureAdminAccess(Request $request): ?RedirectResponse
    {
        if (! $request->session()->has('opr')) {
            return redirect('login');
        }

        abort_unless($request->session()->get('jabatan') === 'adm', 403);

        return null;
    }
}
