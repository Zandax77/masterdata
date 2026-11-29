<?php

namespace App\Http\Controllers;

use App\Models\Blud;
use App\Models\Ksop;
use App\Models\Petugas;
use App\Models\Progli;
use App\Models\Waka;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KendaliUtama extends Controller
{
    public function index(Request $request)
    {
        if (
            ! $request->session()->has('opr')
            || ! in_array($request->session()->get('jabatan'), ['adm', 'kepsek'], true)
        ) {
            return redirect('login');
        }

        $profilePhoto = $this->activeProfilePhoto($request);
        $kepsekSummary = null;

        if ($request->session()->get('jabatan') === 'kepsek') {
            $kepsekSummary = [
                'bludCount' => Blud::count(),
                'latestBlud' => Blud::orderByDesc('periode')->orderByDesc('id')->first(['periode']),
                'ksop' => Ksop::latest('id')->first(['updated_at']),
                'wakaCount' => Waka::count(),
                'programCount' => Progli::count(),
            ];
        }

        return view('admin', [
            'profilePhoto' => $profilePhoto,
            'kepsekSummary' => $kepsekSummary,
        ]);
    }

    public function info(Request $request){
    	if(session()->has('opr')){
            return redirect('admin');
        }
        return view('landing');
    }

    public function login(){
        return view('login');
    }

    public function logout(Request $request){
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('');
    }

    public function prosesLogin(Request $request){
        $credentials = $request->validate([
            'kode' => 'required|string',
            'sandi' => 'required|string',
        ]);
        $pengguna = Petugas::where('kode', md5($credentials['kode']))
            ->where('status', 'disetujui')
            ->first();

        if($pengguna && $this->passwordMatches($credentials['sandi'], $pengguna->sandi)){
            if (!str_starts_with($pengguna->sandi, '$')) {
                $pengguna->sandi = Hash::make($credentials['sandi']);
                $pengguna->save();
            }

            $request->session()->regenerate();
            $request->session()->put('opr', $pengguna->nama);
            $request->session()->put('petugas_id', $pengguna->id);
            $jabatan = $pengguna->jabatan;
            $request->session()->put('jabatan', $jabatan);

            if($jabatan=='rpl'){
                return redirect('rpl');
            }
            if($jabatan=='dkv'){
                return redirect('dkv');
            }
            if($jabatan=='kkbt'){
                return redirect('kkbt');
            }
            if($jabatan=='akl'){
                return redirect('akl');
            }
            if($jabatan=='mp'){
                return redirect('mp');
            }
            if($jabatan=='bdp'){
                return redirect('bdp');
            }
            if($jabatan=='pkl'){
                return redirect('pkl');
            }
            if($jabatan=='kurikulum'){
                return redirect('kurikulum');
            }
            if($jabatan=='humas'){
                return redirect('humas');
            }
            if($jabatan=='sarana'){
                return redirect('sarana');
            }
            if($jabatan=='kesiswaan'){
                return redirect('kesiswaan');
            }
            if($jabatan=='bk'){
                return redirect('bk');
            }
            if($jabatan=='adm'){
                return redirect('admin');
            }

        	if($jabatan=='adminWaka'){
                return redirect('adminWaka');
            }

            if($jabatan=='kepsek'){
                return redirect('admin');
            }

        } else{
            return view('gagalLogin');
        }

    }

    public function regOperator(){
        return view('regOperator');
    }

    public function simpanOperator(Request $request){
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:petugas,email',
            'jabatan' => 'required|in:adm,adminWaka,kepsek,kurikulum,kesiswaan,sarana,humas,rpl,dkv,akl,bdp,mp,kkbt,pkl',
            'kode' => 'required|string|max:255',
            'sandi' => 'required|string|min:8',
            'foto' => 'required|image|max:5120',
        ]);
        $kode = md5($validated['kode']);
        if (Petugas::where('kode', $kode)->exists()) {
            return back()->withErrors(['kode' => 'Kode pengguna sudah digunakan.'])->withInput();
        }

        $foto = $request->file('foto');
        $namaFile = $foto->hashName();
        $foto->move('images', $namaFile);

        Petugas::create([
            'nama' =>$validated['nama'],
            'email' =>$validated['email'],
            'jabatan'=>$validated['jabatan'],
            'kode'=>$kode,
            'sandi'=>Hash::make($validated['sandi']),
            'foto'=>$namaFile,
            'status'=>'menunggu'
        ]);
        return view('hasilReg');
    }

    //dokumen jurusan
    public function proAkl(){
        $data = Progli::where('jurusan','AKL')->get();
        return view('dokAkl',['data'=>$data]);
    }

    public function proBdp(){
        $data = Progli::where('jurusan','BDP')->get();
        return view('dokBd',['data'=>$data]);
    }

    public function proMp(){
        $data = Progli::where('jurusan','MP')->get();
        return view('dokMp',['data'=>$data]);
    }

    public function proRpl(){
        $data = Progli::where('jurusan','RPL')->get();
        return view('dokRpl',['data'=>$data]);
    }

    public function proDkv(){
        $data = Progli::where('jurusan','DKV')->get();
        return view('dokDkv',['data'=>$data]);
    }

    public function proKkbt(){
        $data = Progli::where('jurusan','KKBT')->get();
        return view('dokKkbt',['data'=>$data]);
    }

    public function proPkl(){
        return view('dokPkl');
    }

    //dokumen waka
    public function dokKurikulum(){
        $data = Waka::where('bagian','Kurikulum')->get();
        return view('dokKurikulum',['data'=>$data]);
    }

    public function dokKesiswaan(){
        $data = Waka::where('bagian','Kesiswaan')->get();
        return view('dokKesiswaan',['data'=>$data]);
    }

    public function dokHumas(){
        $data = Waka::where('bagian','Humas')->get();
        return view('dokHumas',['data'=>$data]);
    }

    public function dokSarana(){
        $data = Waka::where('bagian','Sarana')->get();
        return view('dokSarana',['data'=>$data]);
    }

    //operator

    public function operator(Request $request){
        $this->ensureAdminAccess($request);
        $data = Petugas::orderByDesc('created_at')->get();
        return view('operator',['data'=>$data]);
    }

    public function setujuiUser(Request $request, $id){
        $this->ensureAdminAccess($request);
        Petugas::whereKey($id)->update(['status'=>'disetujui']);
        return redirect('operator');
    }

    public function blokirUser(Request $request, $id){
        $this->ensureAdminAccess($request);
        Petugas::whereKey($id)->update(['status'=>'menunggu']);
        return redirect('operator');
    }

    public function hapusUser(Request $request, $id){
        $this->ensureAdminAccess($request);
        Petugas::whereKey($id)->delete();
        return redirect('operator');
    }

    public function rekapPresensi(){
        return view('presensi');
    }

    public function rekapJurnal(){
        return view('jurnal');
    }

	public function adminWaka(Request $request){
        abort_unless(
            $request->session()->has('opr')
                && in_array($request->session()->get('jabatan'), ['adminWaka', 'adm'], true),
            403
        );
        return view('adminWaka');
    }

    private function passwordMatches(string $plainText, string $storedPassword): bool
    {
        if (str_starts_with($storedPassword, '$2') || str_starts_with($storedPassword, '$argon2')) {
            return Hash::check($plainText, $storedPassword);
        }

        return hash_equals($storedPassword, md5($plainText));
    }

    private function ensureAdminAccess(Request $request): void
    {
        abort_unless(
            $request->session()->has('opr') && $request->session()->get('jabatan') === 'adm',
            403
        );
    }

    private function activeProfilePhoto(Request $request): string
    {
        $petugas = $request->session()->get('petugas_id')
            ? Petugas::find($request->session()->get('petugas_id'))
            : null;

        if (! $petugas) {
            $matches = Petugas::where('nama', $request->session()->get('opr'))
                ->where('jabatan', $request->session()->get('jabatan'))
                ->limit(2)
                ->get(['id', 'foto']);

            if ($matches->count() !== 1) {
                return 'admin.jpg';
            }

            $petugas = $matches->first();
            $request->session()->put('petugas_id', $petugas->id);
        }

        $photo = basename((string) $petugas->foto);

        return $photo !== '' ? $photo : 'admin.jpg';
    }
}
