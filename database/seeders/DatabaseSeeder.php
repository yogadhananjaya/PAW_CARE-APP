<?php

namespace Database\Seeders;

use App\Models\Donasi;
use App\Models\Hewan;
use App\Models\JenisHewan;
use App\Models\Kandang;
use App\Models\PenempatanKandang;
use App\Models\Pengadopsi;
use App\Models\Pengguna;
use App\Models\Ras;
use App\Models\RiwayatKesehatan;
use App\Models\Vaksin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pengguna (Staff & SuperAdmin)
        $superAdmin = Pengguna::create([
            'kode_pengguna' => 'PG0001',
            'nama_lengkap' => 'Super Admin PawCare',
            'jabatan' => 'SuperAdmin',
            'kontak' => '081200000001',
            'nama_pengguna' => 'pawcare',
            'kata_sandi' => Hash::make('kelompok5'),
            'role' => 'SuperAdmin',
            'status' => 'Aktif',
        ]);

        $koordinator = Pengguna::create([
            'kode_pengguna' => 'PG0002',
            'nama_lengkap' => 'Budi Santoso',
            'jabatan' => 'Koordinator',
            'kontak' => '081200000002',
            'nama_pengguna' => 'koordinator',
            'kata_sandi' => Hash::make('password123'),
            'role' => 'User',
            'status' => 'Aktif',
        ]);

        $perawat = Pengguna::create([
            'kode_pengguna' => 'PG0003',
            'nama_lengkap' => 'Siti Rahma',
            'jabatan' => 'Perawat Hewan',
            'kontak' => '081200000003',
            'nama_pengguna' => 'perawat',
            'kata_sandi' => Hash::make('password123'),
            'role' => 'User',
            'status' => 'Aktif',
        ]);

        $adopterUser = Pengguna::create([
            'kode_pengguna' => 'PG0004',
            'nama_lengkap' => 'Andi Wijaya',
            'jabatan' => 'Pengadopsi',
            'kontak' => '081234567890',
            'nama_pengguna' => 'adopter',
            'kata_sandi' => Hash::make('password123'),
            'role' => 'User',
            'status' => 'Aktif',
        ]);

        // 2. Pengadopsi (1 Terverifikasi, 1 Menunggu)
        Pengadopsi::create([
            'kode_pengadopsi' => 'PA0001',
            'nama_lengkap' => 'Andi Wijaya',
            'nama_pengguna' => 'adopter',
            'alamat' => 'Jl. Melati No. 14, Cikarang Selatan',
            'no_hp' => '081234567890',
            'email' => 'andi.wijaya@example.com',
            'nik' => '3216091205980001',
            'kata_sandi' => Hash::make('password123'),
            'status_verifikasi' => 'Terverifikasi',
            'tanggal_verifikasi' => now()->subDays(10)->toDateString(),
            'catatan_verifikasi' => 'KTP jelas dan data sesuai.',
            'id_pengguna' => $adopterUser->id_pengguna,
        ]);

        Pengadopsi::create([
            'kode_pengadopsi' => 'PA0002',
            'nama_lengkap' => 'Dewi Lestari',
            'nama_pengguna' => 'dewi_lestari',
            'alamat' => 'Jl. Anggrek Blok B2, Bekasi',
            'no_hp' => '081298765432',
            'email' => 'dewi.lestari@example.com',
            'nik' => '3216095508990002',
            'kata_sandi' => Hash::make('password123'),
            'status_verifikasi' => 'Menunggu',
        ]);

        // 3. Jenis Hewan
        $kucing = JenisHewan::create(['kode_jenis_hewan' => 'JH0001', 'nama_jenis' => 'Kucing']);
        $anjing = JenisHewan::create(['kode_jenis_hewan' => 'JH0002', 'nama_jenis' => 'Anjing']);
        $kelinci = JenisHewan::create(['kode_jenis_hewan' => 'JH0003', 'nama_jenis' => 'Kelinci']);

        // 4. Ras
        $rasPersia = Ras::create(['kode_ras' => 'RS0001', 'id_jenis' => $kucing->id_jenis, 'nama_ras' => 'Persia']);
        $rasDomestik = Ras::create(['kode_ras' => 'RS0002', 'id_jenis' => $kucing->id_jenis, 'nama_ras' => 'Domestik / Kampung']);
        $rasAnggora = Ras::create(['kode_ras' => 'RS0003', 'id_jenis' => $kucing->id_jenis, 'nama_ras' => 'Anggora']);
        $rasGolden = Ras::create(['kode_ras' => 'RS0004', 'id_jenis' => $anjing->id_jenis, 'nama_ras' => 'Golden Retriever']);
        $rasBulldog = Ras::create(['kode_ras' => 'RS0005', 'id_jenis' => $anjing->id_jenis, 'nama_ras' => 'Bulldog']);
        $rasHusky = Ras::create(['kode_ras' => 'RS0006', 'id_jenis' => $anjing->id_jenis, 'nama_ras' => 'Siberian Husky']);
        $rasKelinci = Ras::create(['kode_ras' => 'RS0007', 'id_jenis' => $kelinci->id_jenis, 'nama_ras' => 'Anggora Inggris']);

        // 5. Kandang
        $kandangKucingA = Kandang::create(['kode_kandang' => 'KD0001', 'nama_kandang' => 'Kandang Kucing A', 'id_jenis' => $kucing->id_jenis, 'kapasitas' => 4, 'status' => 'Tersedia']);
        $kandangKucingB = Kandang::create(['kode_kandang' => 'KD0002', 'nama_kandang' => 'Kandang Karantina Kucing', 'id_jenis' => $kucing->id_jenis, 'kapasitas' => 2, 'status' => 'Tersedia']);
        $kandangAnjingA = Kandang::create(['kode_kandang' => 'KD0003', 'nama_kandang' => 'Kandang Anjing Besar', 'id_jenis' => $anjing->id_jenis, 'kapasitas' => 3, 'status' => 'Tersedia']);
        Kandang::create(['kode_kandang' => 'KD0004', 'nama_kandang' => 'Kandang Anjing Sedang', 'id_jenis' => $anjing->id_jenis, 'kapasitas' => 3, 'status' => 'Tersedia']);
        $kandangKelinci = Kandang::create(['kode_kandang' => 'KD0005', 'nama_kandang' => 'Kandang Kelinci Taman', 'id_jenis' => $kelinci->id_jenis, 'kapasitas' => 4, 'status' => 'Tersedia']);

        // 6. Vaksin
        $vaksinF3 = Vaksin::create(['kode_vaksin' => 'VK0001', 'nama_vaksin' => 'Vaksin Tricat F3', 'id_jenis' => $kucing->id_jenis, 'deskripsi' => 'Perlindungan Panleukopenia, Rhinotracheitis, Calicivirus.', 'status' => 'Tersedia', 'stok' => 15]);
        $vaksinRabiesK = Vaksin::create(['kode_vaksin' => 'VK0002', 'nama_vaksin' => 'Vaksin Rabies Kucing', 'id_jenis' => $kucing->id_jenis, 'deskripsi' => 'Vaksin anti rabies tahunan untuk kucing.', 'status' => 'Tersedia', 'stok' => 10]);
        $vaksinDHPPi = Vaksin::create(['kode_vaksin' => 'VK0003', 'nama_vaksin' => 'Vaksin DHPPi+L', 'id_jenis' => $anjing->id_jenis, 'deskripsi' => 'Vaksin inti anjing untuk Distemper, Hepatitis, Parvovirus.', 'status' => 'Tersedia', 'stok' => 12]);
        Vaksin::create(['kode_vaksin' => 'VK0004', 'nama_vaksin' => 'Vaksin RHDV Kelinci', 'id_jenis' => $kelinci->id_jenis, 'deskripsi' => 'Perlindungan virus hemoragik kelinci.', 'status' => 'Tersedia', 'stok' => 8]);

        // 7. Hewan (10 satwa sesuai laporan)
        $hewanData = [
            ['HW0001', $kucing->id_jenis, $rasPersia->id_ras, 'Luna', 'Betina', 12, 'Tersedia', true, 'Donasi', 'images/hewan/kucing-1.png', 'Kucing persia yang tenang, penurut, dan sangat suka dibelai di area leher.', 'Tidur siang di dekat jendela', 'Selalu mendengkur saat mendengar suara hujan'],
            ['HW0002', $kucing->id_jenis, $rasDomestik->id_ras, 'Milo', 'Jantan', 8, 'Tersedia', true, 'Donasi', 'images/hewan/kucing-2.png', 'Kucing kampung rescue yang sangat aktif, sehat, dan suka mengejar bola kecil.', 'Mengejar bola benang', 'Bisa melompat setinggi meja makan'],
            ['HW0003', $kucing->id_jenis, $rasAnggora->id_ras, 'Bella', 'Betina', 18, 'Tersedia', true, 'Breeding', 'images/hewan/kucing-3.png', 'Kucing anggora dengan bulu lebat. Sudah divaksin lengkap dan ramah anak.', 'Disisir bulunya setiap sore', 'Suka duduk di samping orang yang sedang membaca'],
            ['HW0004', $anjing->id_jenis, $rasGolden->id_ras, 'Rocky', 'Jantan', 24, 'Tersedia', true, 'Donasi', 'images/hewan/anjing-1.png', 'Golden retriever pintar yang cocok untuk keluarga. Sangat setia dan mudah dilatih.', 'Bermain lempar tangkap', 'Selalu membawa mainan favoritnya saat menyambut tamu'],
            ['HW0005', $anjing->id_jenis, $rasBulldog->id_ras, 'Chiko', 'Jantan', 14, 'Tersedia', false, 'Breeding', 'images/hewan/anjing-3.png', 'Anjing bulldog ramah yang kalem, senang berjalan santai di pagi hari.', 'Jalan santai pagi', 'Mendengkur halus saat tidur'],
            ['HW0006', $anjing->id_jenis, $rasHusky->id_ras, 'Max', 'Jantan', 20, 'Tersedia', false, 'Legacy', 'images/hewan/anjing-2.png', 'Husky energik yang membutuhkan adopter dengan halaman luas untuk berlari.', 'Berlari di halaman', 'Sering bersenandung saat jam makan tiba'],
            ['HW0007', $anjing->id_jenis, $rasBulldog->id_ras, 'Daisy', 'Betina', 10, 'Tersedia', true, 'Breeding', 'images/hewan/anjing-4.png', 'Anak anjing yang sangat manis, sehat, dan mudah beradaptasi dengan lingkungan baru.', 'Mengunyah mainan karet', 'Cepat akrab dengan hewan lain'],
            ['HW0008', $kucing->id_jenis, $rasDomestik->id_ras, 'Oreo', 'Jantan', 16, 'Tersedia', false, 'Donasi', 'images/hewan/kucing-4.png', 'Kucing domestik dengan corak hitam putih menyerupai Oreo. Suka tidur di tempat hangat.', 'Berjemur di pagi hari', 'Sangat menyukai selimut rajut'],
            ['HW0009', $kelinci->id_jenis, $rasKelinci->id_ras, 'Snowball', 'Jantan', 9, 'Tersedia', true, 'Donasi', 'images/hewan/kelinci-1.png', 'Kelinci putih bersih yang jinak, suka makan wortel dan sayuran segar.', 'Melompat di rumput', 'Telinganya selalu bergerak saat mendengar suara pintu'],
            ['HW0010', $kucing->id_jenis, $rasPersia->id_ras, 'Mimi', 'Betina', 5, 'Karantina', false, 'Donasi', 'images/hewan/kucing-5.png', 'Kitten persia abu-abu yang sedang menjalani masa pemulihan dan observasi karantina.', 'Bermain bulu ayam', 'Suka bersembunyi di kotak kardus kecil'],
        ];

        $hewanModels = [];
        foreach ($hewanData as $idx => $h) {
            $hewanModels[] = Hewan::create([
                'kode_hewan' => $h[0],
                'id_jenis' => $h[1],
                'id_ras' => $h[2],
                'nama_hewan' => $h[3],
                'jenis_kelamin' => $h[4],
                'estimasi_umur' => $h[5],
                'tanggal_lahir' => now()->subMonths($h[5])->toDateString(),
                'status_adopsi' => $h[6],
                'rekomendasi_adopsi' => $h[7],
                'sumber_intake' => $h[8],
                'tanggal_intake' => now()->subDays(30 - $idx * 2)->toDateString(),
                'url_foto_hewan' => $h[9],
                'deskripsi' => $h[10],
                'hobi' => $h[11],
                'funfact' => $h[12],
            ]);
        }

        // 8. Riwayat Kesehatan Awal
        RiwayatKesehatan::create([
            'kode_riwayat_kesehatan' => 'RK0001',
            'id_hewan' => $hewanModels[0]->id_hewan,
            'id_pengguna' => $perawat->id_pengguna,
            'tipe' => 'Perawatan',
            'tanggal' => now()->subDays(14)->toDateString(),
            'deskripsi' => 'Pemeriksaan fisik lengkap, kondisi sehat, berat badan ideal.',
        ]);

        RiwayatKesehatan::create([
            'kode_riwayat_kesehatan' => 'RK0002',
            'id_hewan' => $hewanModels[0]->id_hewan,
            'id_pengguna' => $perawat->id_pengguna,
            'tipe' => 'Vaksinasi',
            'id_vaksin' => $vaksinF3->id_vaksin,
            'tanggal' => now()->subDays(10)->toDateString(),
            'deskripsi' => 'Pemberian Vaksin Tricat F3 dosis pertama.',
        ]);

        RiwayatKesehatan::create([
            'kode_riwayat_kesehatan' => 'RK0003',
            'id_hewan' => $hewanModels[3]->id_hewan,
            'id_pengguna' => $perawat->id_pengguna,
            'tipe' => 'Vaksinasi',
            'id_vaksin' => $vaksinDHPPi->id_vaksin,
            'tanggal' => now()->subDays(7)->toDateString(),
            'deskripsi' => 'Pemberian vaksin tahunan DHPPi+L.',
        ]);

        RiwayatKesehatan::create([
            'kode_riwayat_kesehatan' => 'RK0004',
            'id_hewan' => $hewanModels[9]->id_hewan,
            'id_pengguna' => $perawat->id_pengguna,
            'tipe' => 'Perawatan',
            'tanggal' => now()->subDays(2)->toDateString(),
            'deskripsi' => 'Observasi karantina harian dan pemberian vitamin.',
        ]);

        // 9. Penempatan Kandang Aktif
        PenempatanKandang::create([
            'kode_penempatan_kandang' => 'PK0001',
            'id_hewan' => $hewanModels[0]->id_hewan,
            'id_kandang' => $kandangKucingA->id_kandang,
            'tanggal_masuk' => now()->subDays(14)->toDateString(),
            'status' => 'Aktif',
        ]);
        PenempatanKandang::create([
            'kode_penempatan_kandang' => 'PK0002',
            'id_hewan' => $hewanModels[9]->id_hewan,
            'id_kandang' => $kandangKucingB->id_kandang,
            'tanggal_masuk' => now()->subDays(2)->toDateString(),
            'status' => 'Aktif',
        ]);
        PenempatanKandang::create([
            'kode_penempatan_kandang' => 'PK0003',
            'id_hewan' => $hewanModels[3]->id_hewan,
            'id_kandang' => $kandangAnjingA->id_kandang,
            'tanggal_masuk' => now()->subDays(12)->toDateString(),
            'status' => 'Aktif',
        ]);
        PenempatanKandang::create([
            'kode_penempatan_kandang' => 'PK0004',
            'id_hewan' => $hewanModels[8]->id_hewan,
            'id_kandang' => $kandangKelinci->id_kandang,
            'tanggal_masuk' => now()->subDays(9)->toDateString(),
            'status' => 'Aktif',
        ]);

        // 10. Donasi Awal
        Donasi::create([
            'kode_donasi' => 'DN0001',
            'nama_donatur' => 'Rina Kartika',
            'nominal' => 250000,
            'kategori' => 'Pemasukan',
            'keterangan' => 'Semoga membantu kebutuhan pakan kucing dan anjing di shelter.',
            'tanggal' => now()->subDays(5)->toDateString(),
            'metode_pembayaran' => 'QRIS',
            'status_konfirmasi' => 'Dikonfirmasi',
        ]);

        Donasi::create([
            'kode_donasi' => 'DN0002',
            'nama_donatur' => 'Komunitas Pecinta Satwa',
            'nominal' => 500000,
            'kategori' => 'Pemasukan',
            'keterangan' => 'Dukungan pengadaan vaksin dan vitamin rutin.',
            'tanggal' => now()->subDays(2)->toDateString(),
            'metode_pembayaran' => 'Transfer Bank',
            'status_konfirmasi' => 'Dikonfirmasi',
        ]);

        Donasi::create([
            'kode_donasi' => 'DN0003',
            'nama_donatur' => 'Operasional Shelter',
            'nominal' => 175000,
            'kategori' => 'Pengeluaran',
            'keterangan' => 'Pembelian pakan kering dan pasir kucing.',
            'tanggal' => now()->subDay()->toDateString(),
            'metode_pembayaran' => 'Tunai',
            'status_konfirmasi' => 'Dikonfirmasi',
        ]);
    }
}
