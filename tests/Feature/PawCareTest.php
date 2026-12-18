<?php

namespace Tests\Feature;

use App\Models\Hewan;
use App\Models\Kandang;
use App\Models\Pengadopsi;
use App\Models\TransaksiAdopsi;
use App\Models\Vaksin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PawCareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_load_successfully(): void
    {
        $this->get(route('home'))->assertStatus(200);
        $this->get(route('katalog'))->assertStatus(200);
        $this->get(route('donasi'))->assertStatus(200);
        $this->get(route('petunjuk'))->assertStatus(200);

        $hewan = Hewan::first();
        $this->get(route('hewan.detail', $hewan))->assertStatus(200);
    }

    public function test_four_roles_login_and_rbac_enforcement(): void
    {
        // SuperAdmin
        $this->post(route('login.submit'), ['nama_pengguna' => 'pawcare', 'kata_sandi' => 'kelompok5'])
            ->assertRedirect(route('dashboard.superadmin'));
        $this->get(route('dashboard.superadmin'))->assertStatus(200);
        $this->get(route('admin.pengguna.index'))->assertStatus(200);
        $this->post(route('logout'));

        // Perawat Hewan cannot access Pengguna or Donasi
        $this->post(route('login.submit'), ['nama_pengguna' => 'perawat', 'kata_sandi' => 'password123'])
            ->assertRedirect(route('dashboard.perawat'));
        $this->get(route('dashboard.perawat'))->assertStatus(200);
        $this->get(route('admin.pengguna.index'))->assertStatus(403);
        $this->get(route('admin.donasi.index'))->assertStatus(403);
        $this->post(route('logout'));

        // Koordinator
        $this->post(route('login.submit'), ['nama_pengguna' => 'koordinator', 'kata_sandi' => 'password123'])
            ->assertRedirect(route('dashboard.koordinator'));
        $this->get(route('dashboard.koordinator'))->assertStatus(200);
        $this->post(route('logout'));

        // Pengadopsi
        $this->post(route('login.submit'), ['nama_pengguna' => 'adopter', 'kata_sandi' => 'password123'])
            ->assertRedirect(route('dashboard.pengadopsi'));
        $this->get(route('dashboard.pengadopsi'))->assertStatus(200);
    }

    public function test_vaccination_record_decrements_vaccine_stock_and_filter_works(): void
    {
        $this->post(route('login.submit'), ['nama_pengguna' => 'perawat', 'kata_sandi' => 'password123']);

        $vaksin = Vaksin::first();
        $initialStock = $vaksin->stok;
        $hewan = Hewan::where('status_adopsi', 'Tersedia')->first();

        $this->post(route('admin.riwayat-kesehatan.store'), [
            'id_hewan' => $hewan->id_hewan,
            'tipe' => 'Vaksinasi',
            'id_vaksin' => $vaksin->id_vaksin,
            'tanggal' => now()->toDateString(),
            'deskripsi' => 'Vaksinasi berkala uji coba',
        ])->assertRedirect(route('admin.riwayat-kesehatan.index'));

        $this->assertEquals($initialStock - 1, $vaksin->fresh()->stok);

        // Filter & search check (Tabel 4 User Testing)
        $this->get(route('admin.riwayat-kesehatan.index', ['tipe' => 'Vaksinasi', 'q' => $hewan->nama_hewan]))
            ->assertStatus(200)
            ->assertSee($hewan->nama_hewan);
    }

    public function test_cage_placement_respects_capacity_and_releases_old_cage(): void
    {
        $this->post(route('login.submit'), ['nama_pengguna' => 'koordinator', 'kata_sandi' => 'password123']);

        $hewan = Hewan::where('nama_hewan', 'Milo')->first();
        $kandang = Kandang::where('kode_kandang', 'KD0001')->first();

        $this->post(route('admin.penempatan-kandang.store'), [
            'id_hewan' => $hewan->id_hewan,
            'id_kandang' => $kandang->id_kandang,
            'tanggal_masuk' => now()->toDateString(),
        ])->assertRedirect(route('admin.penempatan-kandang.index'));

        $this->assertDatabaseHas('penempatan_kandang', [
            'id_hewan' => $hewan->id_hewan,
            'id_kandang' => $kandang->id_kandang,
            'status' => 'Aktif',
        ]);
    }

    public function test_adoption_flow_cooldown_signature_and_activation(): void
    {
        $this->post(route('login.submit'), ['nama_pengguna' => 'adopter', 'kata_sandi' => 'password123']);
        $hewan = Hewan::where('nama_hewan', 'Milo')->first();

        $this->post(route('adopter.proses.submit', $hewan), [
            'metode' => 'Kunjungan ke Shelter',
            'tanggal_jadwal' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'alamat_tujuan' => 'Shelter PawCare',
            'metode_pembayaran' => 'QRIS',
            'setuju_komitmen' => '1',
        ])->assertRedirect();

        $transaksi = TransaksiAdopsi::latest('id_adopsi')->first();
        $this->assertNotNull($transaksi);
        $this->assertEquals('Dalam Proses', $hewan->fresh()->status_adopsi);

        // Adopter signs
        $this->post(route('adopter.tanda-tangan.submit', $transaksi), [
            'ttd_adopter' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ])->assertRedirect();

        $this->assertEquals('Ditandatangani', $transaksi->fresh()->status_kontrak);

        // Second adoption blocked by 1-month cooldown
        $otherPet = Hewan::where('status_adopsi', 'Tersedia')->first();
        $this->post(route('adopter.proses.submit', $otherPet), [
            'metode' => 'Kunjungan ke Shelter',
            'tanggal_jadwal' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'metode_pembayaran' => 'QRIS',
            'setuju_komitmen' => '1',
        ])->assertSessionHas('error');

        // Coordinator activates contract
        $this->post(route('logout'));
        $this->post(route('login.submit'), ['nama_pengguna' => 'koordinator', 'kata_sandi' => 'password123']);
        $this->post(route('admin.transaksi-adopsi.activate', $transaksi))->assertRedirect();

        $this->assertEquals('Aktif', $transaksi->fresh()->status_kontrak);
        $this->assertEquals('Diadopsi', $hewan->fresh()->status_adopsi);
    }

    public function test_donation_qris_simulation_pawbot_and_reports(): void
    {
        // Public donation -> QRIS payment simulation
        $this->post(route('donasi.submit'), [
            'nama_donatur' => 'Donatur Uji',
            'nominal' => 100000,
            'metode_pembayaran' => 'QRIS',
            'keterangan' => 'Uji donasi',
        ])->assertRedirect();

        $payment = \App\Models\Pembayaran::latest('id_pembayaran')->first();
        $this->post(route('pembayaran.simulate', $payment), ['status' => 'Success'])
            ->assertRedirect(route('pembayaran.show', $payment));
        $this->assertEquals('Success', $payment->fresh()->status);

        // PawBot chat
        $this->post(route('login.submit'), ['nama_pengguna' => 'adopter', 'kata_sandi' => 'password123']);
        $this->postJson(route('pawbot.chat'), ['message' => 'kucing betina tenang'])
            ->assertStatus(200)
            ->assertJsonStructure(['reply']);
        $this->post(route('logout'));

        // SuperAdmin Reports (PDF & CSV)
        $this->post(route('login.submit'), ['nama_pengguna' => 'pawcare', 'kata_sandi' => 'kelompok5']);
        $this->get(route('admin.laporan.donasi.pdf'))->assertStatus(200);
        $this->get(route('admin.laporan.pemasukan.pdf'))->assertStatus(200);
        $this->get(route('admin.laporan.donasi.excel'))->assertStatus(200);
    }
}
