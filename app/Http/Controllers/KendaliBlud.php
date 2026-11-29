<?php

namespace App\Http\Controllers;

use App\Models\Blud;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KendaliBlud extends Controller
{
    public function index(Request $request)
    {
        if (! session()->has('opr')) {
            return redirect('login');
        }
        abort_unless(in_array($request->session()->get('jabatan'), ['adm', 'kepsek'], true), 403);

        $id = $request->query('id');
        $periode = $request->query('periode');

        $tahun = Blud::orderByDesc('periode')->orderByDesc('id')->get();

        $aktif = $id !== null
            ? $tahun->firstWhere('id', (int) $id)
            : ($periode ? $tahun->firstWhere('periode', $periode) : $tahun->first());

        $view = $request->query('embed') ? 'blud-embed' : 'blud';

        return view($view, ['tahun' => $tahun, 'aktif' => $aktif]);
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

        $blud = Blud::findOrFail($id);
        abort_unless($blud->tipe === 'pdf' && str_starts_with($blud->link, 'blud/'), 404);

        $disk = Storage::disk('public');
        abort_unless($disk->exists($blud->link), 404);

        return $disk->response(
            $blud->link,
            'laporan-blud-'.$blud->id.'.pdf',
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ],
            'inline'
        );
    }

    public function simpan(Request $request)
    {
        if ($redirect = $this->ensureAdminAccess($request)) {
            return $redirect;
        }

        $rules = [
            'periode' => 'required|string|max:9',
            'tipe' => 'required|in:drive,docs,pdf',
            'judul' => 'nullable|string|max:255',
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
            $link = $validated['file']->store('blud', 'public');
            if (! is_string($link) || $link === '') {
                return back()->withErrors([
                    'file' => 'Dokumen PDF gagal disimpan. Silakan coba lagi.',
                ])->withInput();
            }
        }

        $blud = Blud::create([
            'periode' => $validated['periode'],
            'tipe' => $validated['tipe'],
            'judul' => $validated['judul'] ?? null,
            'link' => $link,
        ]);

        $successMessage = $validated['tipe'] === 'pdf'
            ? 'Dokumen PDF BLUD berhasil diunggah.'
            : 'Tautan laporan BLUD berhasil disimpan.';

        return redirect('blud?embed=1&id='.$blud->id)->with('success', $successMessage);
    }

    public function hapus(Request $request, $id)
    {
        if ($redirect = $this->ensureAdminAccess($request)) {
            return $redirect;
        }

        $blud = Blud::findOrFail($id);
        if ($blud->tipe === 'pdf' && str_starts_with($blud->link, 'blud/')) {
            Storage::disk('public')->delete($blud->link);
        }
        $blud->delete();

        return redirect('blud?embed=1');
    }

    private function ensureAdminAccess(Request $request): ?RedirectResponse
    {
        if (! $request->session()->has('opr')) {
            return redirect('login');
        }

        abort_unless(
            $request->session()->get('jabatan') === 'adm',
            403
        );

        return null;
    }
}
