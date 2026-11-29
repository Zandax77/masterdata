<?php

namespace Database\Seeders;

use App\Models\Petugas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class InitialAdminSeeder extends Seeder
{
    public function run(): void
    {
        if (Petugas::where('jabatan', 'adm')->where('status', 'disetujui')->exists()) {
            return;
        }

        if (Petugas::exists()) {
            throw new RuntimeException(
                'Cannot bootstrap the initial Admin: accounts already exist, but no approved Admin is present.'
            );
        }

        $name = trim((string) config('bootstrap_admin.name'));
        $email = strtolower(trim((string) config('bootstrap_admin.email')));
        $code = (string) config('bootstrap_admin.code');
        $password = (string) config('bootstrap_admin.password');

        if (
            $name === ''
            || mb_strlen($name) > 255
            || filter_var($email, FILTER_VALIDATE_EMAIL) === false
            || mb_strlen($email) > 255
            || mb_strlen($code) < 12
            || mb_strlen($code) > 255
            || mb_strlen($password) < 12
            || strlen($password) > 72
        ) {
            throw new RuntimeException(
                'Set valid BOOTSTRAP_ADMIN_NAME and BOOTSTRAP_ADMIN_EMAIL, plus a unique login code (12-255 characters) and password (12-72 characters).'
            );
        }

        if (Petugas::where('email', $email)->orWhere('kode', md5($code))->exists()) {
            throw new RuntimeException('The bootstrap Admin email or login code is already in use.');
        }

        Petugas::create([
            'nama' => $name,
            'email' => $email,
            'jabatan' => 'adm',
            'kode' => md5($code),
            'sandi' => Hash::make($password),
            'foto' => 'admin.jpg',
            'status' => 'disetujui',
        ]);

        $this->command?->info('Initial Admin account created and approved.');
    }
}
