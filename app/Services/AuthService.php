<?php

namespace App\Services;

use App\Models\Pengadopsi;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(private CodeGeneratorService $codeGenerator)
    {
    }

    public function attemptLogin(string $username, string $password): bool
    {
        // 1. Cek Pengadopsi
        $adopter = Pengadopsi::where('nama_pengguna', $username)->first();
        if ($adopter && Hash::check($password, $adopter->kata_sandi)) {
            $userId = $adopter->id_pengguna;

            if ($adopter->status_verifikasi === 'Terverifikasi' && ! $userId) {
                $user = $this->ensureLinkedPengguna($adopter);
                $userId = $user->id_pengguna;
            }

            session([
                'pawcare_auth' => true,
                'pawcare_user_id' => $userId ?? $adopter->id_pengadopsi,
                'pawcare_adopter_id' => $adopter->id_pengadopsi,
                'pawcare_username' => $adopter->nama_pengguna,
                'pawcare_name' => $adopter->nama_lengkap,
                'pawcare_role' => 'Pengadopsi',
            ]);

            return true;
        }

        // 2. Cek Staff / SuperAdmin di tabel pengguna
        $staff = Pengguna::where('nama_pengguna', $username)->first();
        if ($staff && $staff->status === 'Aktif' && Hash::check($password, $staff->kata_sandi)) {
            $role = $staff->jabatan === 'Pengadopsi' ? 'Pengadopsi' : $staff->jabatan;
            if ($staff->role === 'SuperAdmin') {
                $role = 'SuperAdmin';
            }

            session([
                'pawcare_auth' => true,
                'pawcare_user_id' => $staff->id_pengguna,
                'pawcare_adopter_id' => null,
                'pawcare_username' => $staff->nama_pengguna,
                'pawcare_name' => $staff->nama_lengkap,
                'pawcare_role' => $role,
            ]);

            return true;
        }

        return false;
    }

    public function registerAdopter(array $data): Pengadopsi
    {
        return Pengadopsi::create([
            'kode_pengadopsi' => $this->codeGenerator->generate('pengadopsi', 'kode_pengadopsi', 'PA'),
            'nama_lengkap' => $data['nama_lengkap'],
            'nama_pengguna' => $data['nama_pengguna'],
            'alamat' => $data['alamat'] ?? '-',
            'no_hp' => $data['no_hp'] ?? '-',
            'email' => $data['email'],
            'kata_sandi' => Hash::make($data['kata_sandi']),
            'status_verifikasi' => 'Belum',
        ]);
    }

    public function ensureLinkedPengguna(Pengadopsi $adopter): Pengguna
    {
        if ($adopter->id_pengguna && $existing = Pengguna::find($adopter->id_pengguna)) {
            return $existing;
        }

        $existingByUsername = Pengguna::where('nama_pengguna', $adopter->nama_pengguna)->first();
        if ($existingByUsername) {
            $adopter->update(['id_pengguna' => $existingByUsername->id_pengguna]);

            return $existingByUsername;
        }

        $user = Pengguna::create([
            'kode_pengguna' => $this->codeGenerator->generate('pengguna', 'kode_pengguna', 'PG'),
            'nama_lengkap' => $adopter->nama_lengkap,
            'jabatan' => 'Pengadopsi',
            'kontak' => $adopter->no_hp,
            'nama_pengguna' => $adopter->nama_pengguna,
            'kata_sandi' => $adopter->kata_sandi,
            'role' => 'User',
            'status' => 'Aktif',
        ]);

        $adopter->update(['id_pengguna' => $user->id_pengguna]);

        return $user;
    }

    public function logout(): void
    {
        session()->forget([
            'pawcare_auth',
            'pawcare_user_id',
            'pawcare_adopter_id',
            'pawcare_username',
            'pawcare_name',
            'pawcare_role',
        ]);
        session()->invalidate();
        session()->regenerateToken();
    }

    public function check(): bool
    {
        return (bool) session('pawcare_auth', false);
    }

    public function role(): ?string
    {
        return session('pawcare_role');
    }

    public function user(): ?Pengguna
    {
        $id = session('pawcare_user_id');

        return $id ? Pengguna::find($id) : null;
    }

    public function adopter(): ?Pengadopsi
    {
        $adopterId = session('pawcare_adopter_id');
        if ($adopterId) {
            return Pengadopsi::find($adopterId);
        }

        $username = session('pawcare_username');

        return $username ? Pengadopsi::where('nama_pengguna', $username)->first() : null;
    }
}
